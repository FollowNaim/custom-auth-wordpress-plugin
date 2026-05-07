<?php
/**
 * Social Auth — User Management & Error Handling
 *
 * Shared helpers used by all three provider handlers:
 *
 *   cau_social_login_or_register()
 *       Given a verified email + display name + provider name, either:
 *         - Logs in an existing WordPress user with that email, or
 *         - Creates a new subscriber account and logs them in
 *
 *   cau_oauth_error_redirect()
 *       Redirects to the login page with a ?cau_error= query param so
 *       the template can display a human-readable error message.
 *
 * Error codes are intentionally generic so internal OAuth details are
 * not leaked to the browser.  Full details are logged via error_log().
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ──────────────────────────────────────────────
   1.  Login or Register
   ────────────────────────────────────────────── */

/**
 * @param  string $email     Verified email address from the provider
 * @param  string $name      Display name (may be empty)
 * @param  string $provider  'google' | 'facebook' | 'github' — stored as
 *                            user meta so admins can see how the account
 *                            was created
 */
function cau_social_login_or_register( $email, $name, $provider ) {
    if ( empty( $email ) || ! is_email( $email ) ) {
        cau_oauth_error_redirect( 'invalid_email' );
        return;
    }

    $existing_user = get_user_by( 'email', $email );

    if ( $existing_user ) {
        // ── Existing user: just log them in ──
        wp_set_current_user( $existing_user->ID );
        wp_set_auth_cookie( $existing_user->ID, true );
        do_action( 'wp_login', $existing_user->user_login, $existing_user );

        // Update the provider meta in case they switch providers
        update_user_meta( $existing_user->ID, 'cau_social_provider', sanitize_text_field( $provider ) );

        wp_redirect( home_url( '/dashboard' ) );
        exit;
    }

    // ── New user: create account ──

    // Derive a unique username from the email local-part
    $username_base = sanitize_user( strstr( $email, '@', true ), true );
    $username      = $username_base;
    $suffix        = 1;
    while ( username_exists( $username ) ) {
        $username = $username_base . $suffix;
        $suffix++;
    }

    // Generate a strong random password (user can reset it later)
    $password = wp_generate_password( 24, true, true );

    $user_id = wp_create_user( $username, $password, $email );

    if ( is_wp_error( $user_id ) ) {
        error_log( '[cau-social-auth] wp_create_user failed for ' . $provider . ': ' . $user_id->get_error_message() );
        cau_oauth_error_redirect( 'registration_failed' );
        return;
    }

    // Set display name
    if ( ! empty( $name ) ) {
        wp_update_user( array(
            'ID'           => $user_id,
            'display_name' => $name,
        ) );
    }

    // Tag the account with the provider
    update_user_meta( $user_id, 'cau_social_provider', sanitize_text_field( $provider ) );

    // Optionally notify the admin (follows WP's registration setting)
    if ( get_option( 'users_can_register' ) ) {
        wp_new_user_notification( $user_id, null, 'admin' );
    }

    // Log them in
    wp_set_current_user( $user_id );
    wp_set_auth_cookie( $user_id, true );
    $new_user = get_user_by( 'id', $user_id );
    do_action( 'wp_login', $new_user->user_login, $new_user );

    wp_redirect( home_url( '/dashboard' ) );
    exit;
}

/* ──────────────────────────────────────────────
   2.  Error redirect
   ────────────────────────────────────────────── */

/**
 * Map internal error codes to safe, user-facing slugs and redirect to
 * the login page.  Raw OAuth error strings are never shown to the user.
 *
 * @param  string $code  Internal error identifier
 */
function cau_oauth_error_redirect( $code ) {
    // Map verbose internal codes to safe slugs shown in the URL / template
    $safe_codes = array(
        'state_mismatch'        => 'security_error',
        'nonce_mismatch'        => 'security_error',
        'token_request_failed'  => 'provider_error',
        'no_id_token'           => 'provider_error',
        'no_access_token'       => 'provider_error',
        'malformed_jwt'         => 'provider_error',
        'jwt_decode_failed'     => 'provider_error',
        'invalid_issuer'        => 'security_error',
        'invalid_audience'      => 'security_error',
        'token_expired'         => 'security_error',
        'userinfo_failed'       => 'provider_error',
        'appsecret_proof_failed'=> 'provider_error',
        'email_not_verified'    => 'email_not_verified',
        'email_not_available'   => 'email_not_available',
        'email_fetch_failed'    => 'provider_error',
        'invalid_email'         => 'invalid_email',
        'registration_failed'   => 'registration_failed',
        'access_denied'         => 'access_denied',
    );

    $safe = $safe_codes[ $code ] ?? 'unknown_error';

    // Log the real code server-side for debugging
    error_log( '[cau-social-auth] OAuth error: ' . $code . ' (shown as: ' . $safe . ')' );

    wp_redirect( add_query_arg( 'cau_error', urlencode( $safe ), home_url( '/login' ) ) );
    exit;
}

/* ──────────────────────────────────────────────
   3.  Human-readable error messages
   (called from the login template)
   ────────────────────────────────────────────── */

/**
 * Returns a user-facing error message for a given safe error slug.
 *
 * @param  string $slug
 * @return string
 */
function cau_social_error_message( $slug ) {
    $messages = array(
        'security_error'      => 'A security check failed. Please try signing in again.',
        'provider_error'      => 'We couldn\'t connect to the login provider. Please try again later.',
        'email_not_verified'  => 'Your social account\'s email address is not verified. Please verify it and try again.',
        'email_not_available' => 'We need access to your email address to sign you in. Please grant the email permission and try again.',
        'invalid_email'       => 'We received an invalid email address from the provider. Please try a different login method.',
        'registration_failed' => 'We couldn\'t create your account. Please try again or contact support.',
        'access_denied'       => 'You cancelled the login. You can try again whenever you\'re ready.',
        'unknown_error'       => 'An unexpected error occurred. Please try again.',
    );
    return $messages[ $slug ] ?? $messages['unknown_error'];
}
