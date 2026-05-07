<?php
/**
 * Social Auth — Configuration & Settings Page
 *
 * Registers the admin settings page and stores the OAuth credentials
 * (Client ID / Secret) for Google, Facebook, and GitHub.
 *
 * All values are stored via the WordPress Options API so they are
 * editable from WP Admin → Settings → Social Login.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ──────────────────────────────────────────────
   1.  HELPER: read a single option safely
   ────────────────────────────────────────────── */
function cau_social_option( $key ) {
    $options = get_option( 'cau_social_options', array() );
    return isset( $options[ $key ] ) ? trim( $options[ $key ] ) : '';
}

/* ──────────────────────────────────────────────
   2.  REGISTER SETTINGS
   ────────────────────────────────────────────── */
add_action( 'admin_init', 'cau_social_register_settings' );
function cau_social_register_settings() {
    register_setting(
        'cau_social_options_group',
        'cau_social_options',
        array(
            'sanitize_callback' => 'cau_social_sanitize_options',
        )
    );
}

function cau_social_sanitize_options( $input ) {
    $clean = array();
    $text_fields = array(
        'google_client_id',
        'google_client_secret',
        'facebook_app_id',
        'facebook_app_secret',
        'github_client_id',
        'github_client_secret',
    );
    foreach ( $text_fields as $field ) {
        $clean[ $field ] = isset( $input[ $field ] )
            ? sanitize_text_field( $input[ $field ] )
            : '';
    }
    return $clean;
}

/* ──────────────────────────────────────────────
   3.  ADMIN MENU
   ────────────────────────────────────────────── */
add_action( 'admin_menu', 'cau_social_admin_menu' );
function cau_social_admin_menu() {
    add_options_page(
        'Social Login Settings',
        'Social Login',
        'manage_options',
        'cau-social-login',
        'cau_social_settings_page'
    );
}

/* ──────────────────────────────────────────────
   4.  SETTINGS PAGE HTML
   ────────────────────────────────────────────── */
function cau_social_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Access denied.' );
    }
    $opts = get_option( 'cau_social_options', array() );
    ?>
    <div class="wrap">
        <h1>Social Login Settings</h1>
        <p>Enter your OAuth credentials below. Leave a provider's fields empty to hide its button.</p>

        <form method="post" action="options.php">
            <?php settings_fields( 'cau_social_options_group' ); ?>

            <h2>Google</h2>
            <table class="form-table">
                <tr><th>Client ID</th>
                    <td><input type="text" name="cau_social_options[google_client_id]"
                               value="<?php echo esc_attr( $opts['google_client_id'] ?? '' ); ?>"
                               class="regular-text"></td></tr>
                <tr><th>Client Secret</th>
                    <td><input type="password" name="cau_social_options[google_client_secret]"
                               value="<?php echo esc_attr( $opts['google_client_secret'] ?? '' ); ?>"
                               class="regular-text"></td></tr>
            </table>

            <h2>Facebook</h2>
            <table class="form-table">
                <tr><th>App ID</th>
                    <td><input type="text" name="cau_social_options[facebook_app_id]"
                               value="<?php echo esc_attr( $opts['facebook_app_id'] ?? '' ); ?>"
                               class="regular-text"></td></tr>
                <tr><th>App Secret</th>
                    <td><input type="password" name="cau_social_options[facebook_app_secret]"
                               value="<?php echo esc_attr( $opts['facebook_app_secret'] ?? '' ); ?>"
                               class="regular-text"></td></tr>
            </table>

            <h2>GitHub</h2>
            <table class="form-table">
                <tr><th>Client ID</th>
                    <td><input type="text" name="cau_social_options[github_client_id]"
                               value="<?php echo esc_attr( $opts['github_client_id'] ?? '' ); ?>"
                               class="regular-text"></td></tr>
                <tr><th>Client Secret</th>
                    <td><input type="password" name="cau_social_options[github_client_secret]"
                               value="<?php echo esc_attr( $opts['github_client_secret'] ?? '' ); ?>"
                               class="regular-text"></td></tr>
            </table>

            <p>
                Callback URLs to register with each provider:<br>
                <code><?php echo esc_url( home_url( '/cau-oauth/google' ) ); ?></code> &nbsp;(Google)<br>
                <code><?php echo esc_url( home_url( '/cau-oauth/facebook' ) ); ?></code> &nbsp;(Facebook)<br>
                <code><?php echo esc_url( home_url( '/cau-oauth/github' ) ); ?></code> &nbsp;(GitHub)
            </p>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
