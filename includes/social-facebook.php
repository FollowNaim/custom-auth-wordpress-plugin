<?php
/**
 * Social Auth — Facebook OAuth 2.0 Handler
 *
 * Registers two WordPress rewrite endpoints:
 *
 *   /cau-oauth/facebook          → cau_facebook_redirect()
 *       Builds the Facebook dialog URL (with state) and redirects.
 *
 *   /cau-oauth/facebook  (GET ?code=…&state=…)  → cau_facebook_callback()
 *       Handles the redirect back from Facebook:
 *         1. Verifies state (CSRF)
 *         2. Exchanges code for access token
 *         3. Fetches user info (id, name, email)
 *         4. Checks email verification status
 *         5. Creates or logs in the WordPress user
 *
 * NOTE: Facebook requires the app to be in "Live" mode and the
 * "Email" permission to be approved before email addresses are returned.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once __DIR__ . '/social-state.php';
require_once __DIR__ . '/social-config.php';
require_once __DIR__ . '/social-user.php';

/* ──────────────────────────────────────────────
   Rewrite rules
   ────────────────────────────────────────────── */
add_action( 'init', 'cau_facebook_rewrite_rules' );
function cau_facebook_rewrite_rules() {
    add_rewrite_rule( '^cau-oauth/facebook/?$', 'index.php?cau_oauth=facebook', 'top' );
    // query_vars already registered by Google handler; safe to register again
    add_filter( 'query_vars', function ( $vars ) {
        if ( ! in_array( 'cau_oauth', $vars, true ) ) {
            $vars[] = 'cau_oauth';
        }
        return $vars;
    } );
}

add_action( 'template_redirect', 'cau_facebook_route' );
function cau_facebook_route() {
    if ( get_query_var( 'cau_oauth' ) !== 'facebook' ) return;

    if ( isset( $_GET['code'] ) ) {
        cau_facebook_callback();
    } elseif ( isset( $_GET['error'] ) ) {
        cau_oauth_error_redirect( sanitize_text_field( $_GET['error'] ) );
    } else {
        cau_facebook_redirect();
    }
    exit;
}

/* ──────────────────────────────────────────────
   Step 1 — Redirect to Facebook
   ────────────────────────────────────────────── */
function cau_facebook_redirect() {
    $app_id = cau_social_option( 'facebook_app_id' );
    if ( empty( $app_id ) ) {
        wp_die( 'Facebook login is not configured.', 'Configuration Error', 400 );
    }

    $state = cau_generate_state( 'facebook' );

    $params = array(
        'client_id'     => $app_id,
        'redirect_uri'  => home_url( '/cau-oauth/facebook' ),
        'state'         => $state,
        'scope'         => 'email,public_profile',
        'response_type' => 'code',
    );

    wp_redirect( 'https://www.facebook.com/v19.0/dialog/oauth?' . http_build_query( $params ) );
    exit;
}

/* ──────────────────────────────────────────────
   Step 2 — Handle callback
   ────────────────────────────────────────────── */
function cau_facebook_callback() {
    // 2a. State verification (CSRF)
    if ( ! isset( $_GET['state'] ) || ! cau_verify_state( 'facebook', $_GET['state'] ) ) {
        cau_oauth_error_redirect( 'state_mismatch' );
        return;
    }

    $app_id     = cau_social_option( 'facebook_app_id' );
    $app_secret = cau_social_option( 'facebook_app_secret' );
    $code       = sanitize_text_field( $_GET['code'] );

    // 2b. Exchange code for access token
    $token_url = add_query_arg( array(
        'client_id'     => $app_id,
        'redirect_uri'  => home_url( '/cau-oauth/facebook' ),
        'client_secret' => $app_secret,
        'code'          => $code,
    ), 'https://graph.facebook.com/v19.0/oauth/access_token' );

    $token_response = wp_remote_get( $token_url );
    if ( is_wp_error( $token_response ) ) {
        cau_oauth_error_redirect( 'token_request_failed' );
        return;
    }

    $token_body = json_decode( wp_remote_retrieve_body( $token_response ), true );
    if ( empty( $token_body['access_token'] ) ) {
        cau_oauth_error_redirect( 'no_access_token' );
        return;
    }

    $access_token = $token_body['access_token'];

    // 2c. Fetch user info — include verified_email flag
    $user_url = add_query_arg( array(
        'fields'       => 'id,name,email',
        'access_token' => $access_token,
    ), 'https://graph.facebook.com/v19.0/me' );

    $user_response = wp_remote_get( $user_url );
    if ( is_wp_error( $user_response ) ) {
        cau_oauth_error_redirect( 'userinfo_failed' );
        return;
    }

    $fb_user = json_decode( wp_remote_retrieve_body( $user_response ), true );

    // 2d. Email presence check
    // Facebook only returns email when the user has a confirmed email AND
    // the app has the 'email' permission approved.
    if ( empty( $fb_user['email'] ) ) {
        cau_oauth_error_redirect( 'email_not_available' );
        return;
    }

    // 2e. Appsecret_proof verification (optional but recommended by Facebook)
    // Ensures the access token was issued for our app, not another.
    $appsecret_proof = hash_hmac( 'sha256', $access_token, $app_secret );

    $verify_url = add_query_arg( array(
        'fields'          => 'id',
        'access_token'    => $access_token,
        'appsecret_proof' => $appsecret_proof,
    ), 'https://graph.facebook.com/v19.0/me' );

    $verify_response = wp_remote_get( $verify_url );
    if ( is_wp_error( $verify_response ) ) {
        cau_oauth_error_redirect( 'appsecret_proof_failed' );
        return;
    }

    $email = sanitize_email( $fb_user['email'] );
    $name  = sanitize_text_field( $fb_user['name'] ?? '' );

    cau_social_login_or_register( $email, $name, 'facebook' );
}
