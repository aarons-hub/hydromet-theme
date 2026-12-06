<?php

// Google Analytics
add_action('wp_enqueue_scripts', function () {
    $measurement_id = 'G-VSG959XWRE';

    wp_enqueue_script(
        'google-analytics',
        "https://www.googletagmanager.com/gtag/js?id={$measurement_id}",
        [],
        null,
        false
    );

    wp_add_inline_script('google-analytics', "
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{$measurement_id}');
    ");
});
