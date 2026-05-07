<?php
/**
 * Social Auth — State & Nonce Helpers
 *
 * Every OAuth 2.0 flow must include a "state" parameter to prevent
 * CSRF attacks.  These helpers:
 *
 *  - Generate a cryptographically random state token
 *  - Store it in the PHP session (one slot per provider)
 *  - Verify it on the callback before doing anything with the code
 *
 * GitHub additionally requires a nonce stored in the state because its
 * flow does not support a separate nonce field.  Google uses an
 * id_token nonce that is embedded in the JWT — we generate it here and
 * verify it after decoding the token.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ──────────────────────────────────────────────
   Session bootstrap (WordPress does not start
   sessions by default)
   ────────────────────────────────────────────── */
add_action( 'init', 'cau_maybe_start_session', 1 );
function cau_maybe_start_session() {
    if ( ! session_id() && ! headers_sent() ) {
        session_start();
    }
}

/* ──────────────────────────────────────────────
   Generate & store state
   ────────────────────────────────────────────── */

/**
 * Create a random state token, persist it in the session, and return it.
 *
 * @param  string $provider  'google' | 'facebook' | 'github'
 * @return string
 */
function cau_generate_state( $provider ) {
    $state = bin2hex( random_bytes( 16 ) );
    $_SESSION[ 'cau_oauth_state_' . $provider ] = $state;
    return $state;
}

/* ──────────────────────────────────────────────
   Verify state on callback
   ────────────────────────────────────────────── */

/**
 * Compare the returned state against the session value.
 * Clears the session slot whether it passes or not (one-time-use).
 *
 * @param  string $provider      'google' | 'facebook' | 'github'
 * @param  string $returned_state  The value from $_GET['state']
 * @return bool
 */
function cau_verify_state( $provider, $returned_state ) {
    $key           = 'cau_oauth_state_' . $provider;
    $expected      = $_SESSION[ $key ] ?? '';
    unset( $_SESSION[ $key ] );            // destroy regardless of outcome

    if ( empty( $expected ) || empty( $returned_state ) ) {
        return false;
    }
    // hash_equals prevents timing-based attacks
    return hash_equals( $expected, $returned_state );
}

/* ──────────────────────────────────────────────
   Nonce for Google id_token
   ────────────────────────────────────────────── */

/**
 * Create a nonce to embed in the Google authorization URL (&nonce=…).
 * Google will include this value inside the signed id_token so we can
 * verify the token was issued for this exact login attempt.
 *
 * @return string
 */
function cau_generate_google_nonce() {
    $nonce = bin2hex( random_bytes( 16 ) );
    $_SESSION['cau_google_nonce'] = $nonce;
    return $nonce;
}

/**
 * Verify the nonce found inside the decoded Google id_token payload.
 *
 * @param  string $token_nonce  Value of the 'nonce' claim from the JWT
 * @return bool
 */
function cau_verify_google_nonce( $token_nonce ) {
    $expected = $_SESSION['cau_google_nonce'] ?? '';
    unset( $_SESSION['cau_google_nonce'] );
    if ( empty( $expected ) || empty( $token_nonce ) ) {
        return false;
    }
    return hash_equals( $expected, $token_nonce );
}
