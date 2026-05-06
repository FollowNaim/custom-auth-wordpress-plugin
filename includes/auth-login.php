<?php

if(!defined('ABSPATH')) exit;

// handling login logic
function cau_handle_login(){
    if (isset($_POST['cau_login'])){

    $creds = array(
        'user_login' => sanitize_text_field( $_POST['username'] ),
        'user_password' => sanitize_text_field( $_POST['password'] ),
        'remember' => true
    );
    $user = wp_signon($creds, false);
    if(!is_wp_error( $user )){
        wp_redirect(home_url('/dashboard'));
        exit;
    }
    else{
        echo '<p>Invalid Login</p>';
    }
    };
};


add_action('init', 'cau_handle_login');