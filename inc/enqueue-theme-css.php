<?php

// Enqueue theme styles
function custom_theme_styles()
{
    // Enqueue the parent theme's stylesheet
    wp_enqueue_style(
        'twentytwentyfive-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->get('Version')
    );
    // Enqueue the custom theme's stylesheet
    wp_enqueue_style(
        'custom-theme-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('twentytwentyfive-style'),
        wp_get_theme()->get('Version')
    );
}

add_action('wp_enqueue_scripts', 'custom_theme_styles');
