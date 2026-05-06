<?php

if(!defined('ABSPATH')) exit;

//creating shortcode to use
function cau_login_form(){
    ob_start();

    include plugin_dir_path(dirname( __FILE__ )) . 'templates/login.php';

    return ob_get_clean();
};

add_shortcode( 'custom_login', 'cau_login_form' );

// creating shortcode for the registration
function cau_register_form(){
    ob_start();

    include plugin_dir_path(dirname(__FILE__)) . 'templates/register.php';

    return ob_get_clean();
};

add_shortcode('custom_register', 'cau_register_form');