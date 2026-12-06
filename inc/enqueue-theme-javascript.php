<?php

// Enqueue Custom System scripts
function custom_theme_scripts()
{
    // Enqueue jQuery (included with WordPress)
    wp_enqueue_script('jquery');

    // Enqueue basictable plugin
    wp_enqueue_script(
        'jquery-basictable',
        get_stylesheet_directory_uri() . '/js/jquery.basictable.min.js',
        array('jquery'),
        wp_get_theme()->get('Version'),
        true
    );

    // Enqueue custom site script
    wp_enqueue_script(
        'custom-theme-script',
        get_stylesheet_directory_uri() . '/js/custom.js',
        array('jquery', 'gsap', 'gsap-scrolltrigger', 'gsap-scrollto', 'gsap-scrollsmoother', 'jquery-basictable'),
        wp_get_theme()->get('Version'),
        true
    );
    // Enqueue custom animations scripts
    wp_enqueue_script(
        'custom-theme-animations',
        get_stylesheet_directory_uri() . '/js/theme.js',
        array('gsap', 'gsap-scrolltrigger', 'gsap-scrollto', 'gsap-scrollsmoother'),
        wp_get_theme()->get('Version'),
        true
    );
}

add_action('wp_enqueue_scripts', 'custom_theme_scripts');
