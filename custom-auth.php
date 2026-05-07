<?php
/*
Plugin Name: Custom Auth UI
Description: Custom Login & Register UI with Social Login (Google, Facebook, GitHub)
Version: 2.0
Author Name: Ataur Rahman Naim
Author URI: https://naim.vercel.app
*/

if ( ! defined( 'ABSPATH' ) ) exit;

// ── Core auth ──────────────────────────────────────────────
require_once plugin_dir_path( __FILE__ ) . 'includes/enqueue.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/shortcodes.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/auth-login.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/auth-redirect.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/auth-register.php';

// ── Social login ────────────────────────────────────────────
require_once plugin_dir_path( __FILE__ ) . 'includes/social-config.php';  // settings page + option helper
require_once plugin_dir_path( __FILE__ ) . 'includes/social-state.php';   // state & nonce helpers
require_once plugin_dir_path( __FILE__ ) . 'includes/social-user.php';    // login/register + error redirect
require_once plugin_dir_path( __FILE__ ) . 'includes/social-google.php';  // Google OAuth handler
require_once plugin_dir_path( __FILE__ ) . 'includes/social-facebook.php';// Facebook OAuth handler
require_once plugin_dir_path( __FILE__ ) . 'includes/social-github.php';  // GitHub OAuth handler

// ── Flush rewrite rules once on activation ─────────────────
register_activation_hook( __FILE__, function () {
    flush_rewrite_rules();
} );
register_deactivation_hook( __FILE__, function () {
    flush_rewrite_rules();
} );

