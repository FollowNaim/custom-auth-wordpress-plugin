<?php
/**
 * Social Auth — Google OAuth 2.0 Handler
 *
 * Registers two WordPress rewrite endpoints:
 *
 *   /cau-oauth/google          → cau_google_redirect()
 *       Builds the Google authorization URL (with state + nonce) and
 *       sends the browser there.
 *
 *   /cau-oauth/google  (GET ?code=…&state=…)  → cau_google_callback()
 *       Handles the redirect back from Google:
 *         1. Verifies state (CSRF check)
 *         2. Exchanges code for tokens
 *         3. Decodes and verifies the id_token (nonce + iss + aud)
 *         4. Checks email_verified
 *         5. Creates or logs in the WordPress user
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once __DIR__ . '/social-state.php';
require_once __DIR__ . '/social-config.php';
require_once __DIR__ . '/social-user.php';

/* ──────────────────────────────────────────────
   Rewrite rules
   ────────────────────────────────────────────── */
add_action( 'init', 'cau_google_rewrite_rules' );
function cau_google_rewrite_rules() {
    add_rewrite_rule( '^cau-oauth/google/?$', 'index.php?cau_oauth=google', 'top' );
    add_filter( 'query_vars', function ( $vars ) {
        $vars[] = 'cau_oauth';
        return $vars;
    } );
}

add_action( 'template_redirect', 'cau_google_route' );
function cau_google_route() {
    if ( get_query_var( 'cau_oauth' ) !== 'google' ) return;

    if ( isset( $_GET['code'] ) ) {
        cau_google_callback();
    } elseif ( isset( $_GET['error'] ) ) {
        cau_oauth_error_redirect( sanitize_text_field( $_GET['error'] ) );
    } else {
        cau_google_redirect();
    }
    exit;
}

/* ──────────────────────────────────────────────
   Step 1 — Redirect to Google
   ────────────────────────────────────────────── */
function cau_google_redirect() {
    $client_id = cau_social_option( 'google_client_id' );
    if ( empty( $client_id ) ) {
        wp_die( 'Google login is not configured.', 'Configuration Error', 400 );
    }

    $state = cau_generate_state( 'google' );
    $nonce = cau_generate_google_nonce();

    $params = array(
        'client_id'             => $client_id,
        'redirect_uri'          => home_url( '/cau-oauth/google' ),
        'response_type'         => 'code',
        'scope'                 => 'openid email profile',
        'state'                 => $state,
        'nonce'                 => $nonce,
        'access_type'           => 'online',
        'prompt'                => 'select_account',
    );

    wp_redirect( 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query( $params ) );
    exit;
}

/* ──────────────────────────────────────────────
   Step 2 — Handle callback
   ────────────────────────────────────────────── */
function cau_google_callback() {
    // 2a. State verification (CSRF)
    if ( ! isset( $_GET['state'] ) || ! cau_verify_state( 'google', $_GET['state'] ) ) {
        cau_oauth_error_redirect( 'state_mismatch' );
        return;
    }

    // 2b. Exchange authorization code for tokens
    $client_id     = cau_social_option( 'google_client_id' );
    $client_secret = cau_social_option( 'google_client_secret' );
    $code          = sanitize_text_field( $_GET['code'] );

    $token_response = wp_remote_post( 'https://oauth2.googleapis.com/token', array(
        'body' => array(
            'code'          => $code,
            'client_id'     => $client_id,
            'client_secret' => $client_secret,
            'redirect_uri'  => home_url( '/cau-oauth/google' ),
            'grant_type'    => 'authorization_code',
        ),
    ) );

    if ( is_wp_error( $token_response ) ) {
        cau_oauth_error_redirect( 'token_request_failed' );
        return;
    }

    $token_body = json_decode( wp_remote_retrieve_body( $token_response ), true );

    if ( empty( $token_body['id_token'] ) ) {
        cau_oauth_error_redirect( 'no_id_token' );
        return;
    }

    // 2c. Decode the id_token (JWT) — we only need the payload
    $jwt_parts = explode( '.', $token_body['id_token'] );
    if ( count( $jwt_parts ) !== 3 ) {
        cau_oauth_error_redirect( 'malformed_jwt' );
        return;
    }

    // Base64url decode (no padding needed for json_decode)
    $payload = json_decode(
        base64_decode( str_pad(
            strtr( $jwt_parts[1], '-_', '+/' ),
            strlen( $jwt_parts[1] ) % 4,
            '=', STR_PAD_RIGHT
        ) ),
        true
    );

    if ( empty( $payload ) ) {
        cau_oauth_error_redirect( 'jwt_decode_failed' );
        return;
    }

    // 2d. Verify nonce (replay-attack prevention)
    if ( ! cau_verify_google_nonce( $payload['nonce'] ?? '' ) ) {
        cau_oauth_error_redirect( 'nonce_mismatch' );
        return;
    }

    // 2e. Verify issuer and audience
    $valid_issuers = array( 'https://accounts.google.com', 'accounts.google.com' );
    if ( ! in_array( $payload['iss'] ?? '', $valid_issuers, true ) ) {
        cau_oauth_error_redirect( 'invalid_issuer' );
        return;
    }
    if ( ( $payload['aud'] ?? '' ) !== $client_id ) {
        cau_oauth_error_redirect( 'invalid_audience' );
        return;
    }

    // 2f. Token expiry
    if ( ( $payload['exp'] ?? 0 ) < time() ) {
        cau_oauth_error_redirect( 'token_expired' );
        return;
    }

    // 2g. Email verification check
    if ( empty( $payload['email_verified'] ) || $payload['email_verified'] !== true ) {
        cau_oauth_error_redirect( 'email_not_verified' );
        return;
    }

    $email = sanitize_email( $payload['email'] );
    $name  = sanitize_text_field( $payload['name'] ?? '' );

    // 2h. Create or log in the user
    cau_social_login_or_register( $email, $name, 'google' );
}
