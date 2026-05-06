<?php

if(!defined('ABSPATH')) exit;

// enqueing the stylesheet
function cau_enq_scripts(){
    wp_enqueue_style('cau_style', plugin_dir_url(__FILE__) . 'assets/style.css');
};

add_action('wp_enqueue_scripts', 'cau_enq_scripts');