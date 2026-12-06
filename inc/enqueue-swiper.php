<?php

// Load Swiper scripts and styles
function enqueue_swiper()
{
    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css',
        array(),
        null
    );
    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js',
        array(),
        null,
        true
    );
}

add_action('wp_enqueue_scripts', 'enqueue_swiper');
