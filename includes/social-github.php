<?php
/**
 * Social Auth — GitHub OAuth 2.0 Handler
 *
 * Registers two WordPress rewrite endpoints:
 *
 *   /cau-oauth/github          → cau_github_redirect()
 *       Redirects the browser to GitHub's authorization URL.
 *
 *   /cau-oauth/github  (GET ?code=…&state=…)  → cau_github_callback()
 *       Handles the redirect back from GitHub:
 *         1. Verifies state (CSRF)
 *         2. Exchanges code for access token
 *         3. Fetches authenticated user info
 *         4. Fetches the user's verified primary email
 *         5. Creates or logs in the WordPress user
 *
 * GitHub DOES NOT return an OpenID id_token, so there is no JWT nonce
 * to verify.  The state parameter alone is sufficient for CSRF protection.
 *
 * Important: GitHub only returns a user's email via the /user/emails
 * endpoint when the "user:email" scope is requested.  The primary
 * email is used only if it is marked as "verified".
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once __DIR__ . '/social-state.php';
require_once __DIR__ . '/social-config.php';
require_once __DIR__ . '/social-user.php';

/* ──────────────────────────────────────────────
   Rewrite rules
   ────────────────────────────────────────────── */
add_action( 'init', 'cau_github_rewrite_rules' );
function cau_github_rewrite_rules() {
    add_rewrite_rule( '^cau-oauth/github/?$', 'index.php?cau_oauth=github', 'top' );
    add_filter( 'query_vars', function ( $vars ) {
        if ( ! in_array( 'cau_oauth', $vars, true ) ) {
            $vars[] = 'cau_oauth';
        }
        return $vars;
    } );
}

add_action( 'template_redirect', 'cau_github_route' );
function cau_github_route() {
    if ( get_query_var( 'cau_oauth' ) !== 'github' ) return;

    if ( isset( $_GET['code'] ) ) {
        cau_github_callback();
    } elseif ( isset( $_GET['error'] ) ) {
        cau_oauth_error_redirect( sanitize_text_field( $_GET['error'] ) );
    } else {
        cau_github_redirect();
    }
    exit;
}

/* ──────────────────────────────────────────────
   Step 1 — Redirect to GitHub
   ────────────────────────────────────────────── */
function cau_github_redirect() {
    $client_id = cau_social_option( 'github_client_id' );
    if ( empty( $client_id ) ) {
        wp_die( 'GitHub login is not configured.', 'Configuration Error', 400 );
    }

    $state = cau_generate_state( 'github' );

    $params = array(
        'client_id'    => $client_id,
        'redirect_uri' => home_url( '/cau-oauth/github' ),
        'scope'        => 'read:user user:email',
        'state'        => $state,
    );

    wp_redirect( 'https://github.com/login/oauth/authorize?' . http_build_query( $params ) );
    exit;
}

/* ──────────────────────────────────────────────
   Step 2 — Handle callback
   ────────────────────────────────────────────── */
function cau_github_callback() {
    // 2a. State verification (CSRF)
    if ( ! isset( $_GET['state'] ) || ! cau_verify_state( 'github', $_GET['state'] ) ) {
        cau_oauth_error_redirect( 'state_mismatch' );
        return;
    }

    $client_id     = cau_social_option( 'github_client_id' );
    $client_secret = cau_social_option( 'github_client_secret' );
    $code          = sanitize_text_field( $_GET['code'] );

    // 2b. Exchange code for access token
    $token_response = wp_remote_post( 'https://github.com/login/oauth/access_token', array(
        'headers' => array( 'Accept' => 'application/json' ),
        'body'    => array(
            'client_id'     => $client_id,
            'client_secret' => $client_secret,
            'code'          => $code,
            'redirect_uri'  => home_url( '/cau-oauth/github' ),
        ),
    ) );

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
    $auth_header  = array( 'Authorization' => 'Bearer ' . $access_token );

    // 2c. Fetch user profile
    $user_response = wp_remote_get( 'https://api.github.com/user', array(
        'headers' => array_merge( $auth_header, array( 'User-Agent' => 'WordPress/' . get_bloginfo( 'version' ) ) ),
    ) );

    if ( is_wp_error( $user_response ) ) {
        cau_oauth_error_redirect( 'userinfo_failed' );
        return;
    }

    $gh_user = json_decode( wp_remote_retrieve_body( $user_response ), true );

    // 2d. Fetch verified primary email
    //     GitHub users can hide their email from the /user endpoint;
    //     /user/emails always returns the real list when user:email scope is granted.
    $emails_response = wp_remote_get( 'https://api.github.com/user/emails', array(
        'headers' => array_merge( $auth_header, array( 'User-Agent' => 'WordPress/' . get_bloginfo( 'version' ) ) ),
    ) );

    if ( is_wp_error( $emails_response ) ) {
        cau_oauth_error_redirect( 'email_fetch_failed' );
        return;
    }

    $emails = json_decode( wp_remote_retrieve_body( $emails_response ), true );

    // Find the primary, verified email
    $primary_email = '';
    foreach ( (array) $emails as $entry ) {
        if ( ! empty( $entry['primary'] ) && ! empty( $entry['verified'] ) ) {
            $primary_email = $entry['email'];
            break;
        }
    }

    // 2e. Email verification check
    if ( empty( $primary_email ) ) {
        cau_oauth_error_redirect( 'email_not_verified' );
        return;
    }

    $email = sanitize_email( $primary_email );
    $name  = sanitize_text_field( $gh_user['name'] ?? $gh_user['login'] ?? '' );

    cau_social_login_or_register( $email, $name, 'github' );
}
