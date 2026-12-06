<?php

// Enqueue GSAP scripts
function gsap_enqueue_scripts()
{
    // Enqueue GSAP core library from CDN
    wp_enqueue_script(
        'gsap',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
        array(),
        '3.12.5',
        true
    );
    // Enqueue GSAP ScrollTrigger plugin
    wp_enqueue_script(
        'gsap-scrolltrigger',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
        array('gsap'),
        '3.12.5',
        true
    );
    // Enqueue GSAP ScrollToPlugin
    wp_enqueue_script(
        'gsap-scrollto',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollToPlugin.min.js',
        array('gsap'),
        '3.12.5',
        true
    );
    // Enqueue GSAP ScrollSmoother plugin
    wp_enqueue_script(
        'gsap-scrollsmoother',
        'https://assets.codepen.io/16327/ScrollSmoother.min.js',
        array('gsap', 'gsap-scrolltrigger'),
        '3.12.5',
        true
    );
}

add_action('wp_enqueue_scripts', 'gsap_enqueue_scripts');
