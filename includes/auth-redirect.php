<?php

if(!defined('ABSPATH')) exit;

// disabling the default wp-login.php
function cau_redirect_default_login(){
    if (strpos($_SERVER['REQUEST_URI'], 'wp-login.php') !== false && !isset($_GET['action'])){
        wp_redirect(home_url('/login'));
        exit;
    }
    if (strpos($_SERVER['REQUEST_URI'], 'wp-login.php') !== false && isset($_GET['action']) && !in_array($_GET['action'], ['lostpassword', 'rp', 'resetpass', 'logout'])){
        wp_redirect('/login');
        exit;
    }
}

// adding full width to the page
function cau_full_width_page($classes ){
    if(is_page( array('login', 'register') )){
        $classes [] = 'cau-fullwidth-page';
    }
    return $classes ;
}

add_filter('body_class', 'cau_full_width_page');

add_action('init', 'cau_redirect_default_login');