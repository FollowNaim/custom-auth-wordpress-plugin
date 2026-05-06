<?php

if(!defined('ABSPATH')) exit;

// handling registration logic
function cau_handle_registration(){
    if(isset($_POST['cau_register'])){
            $username = sanitize_text_field($_POST['username']);
            $email = sanitize_text_field($_POST['email']);
            $password = $_POST['password'];

            $user_id = wp_create_user($username, $password, $email);
            if(!is_wp_error( $user_id )){
        wp_redirect(home_url('/login'));
        exit;
    }else{
        echo '<p>Registration Failed</p>';
    }
    };

    
};

add_action('init', 'cau_handle_registration');