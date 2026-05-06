<?php
/*
Plugin Name: Custom Auth UI
Description: Custom Login & Register UI
Version: 1.0
*/

if(!defined('ABSPATH')) exit;


require_once plugin_dir_path( __FILE__ ) . 'includes/enqueue.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/shortcodes.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/auth-login.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/auth-redirect.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/auth-register.php';

