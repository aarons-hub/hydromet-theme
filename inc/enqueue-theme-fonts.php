<?php

// Enqueue theme fonts
function theme_fonts()
{
    wp_enqueue_style(
        'custom-theme-font-inter',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'custom-theme-font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css',
        array(),
        null
    );

    // wp_enqueue_style(
    //     'custom-theme-font-sorts-mill-goudy',
    //     'https://fonts.googleapis.com/css2?family=Sorts+Mill+Goudy:ital@0;1&display=swap',
    //     array(),
    //     null
    // );

    // wp_enqueue_style(
    //     'custom-theme-font-poppins',
    //     'https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap',
    //     array(),
    //     null
    // );

    // wp_enqueue_style(
    //     'custom-theme-font-eb-garamond',
    //     'https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&display=swap',
    //     array(),
    //     null
    // );
}

add_action('wp_enqueue_scripts', 'theme_fonts');

add_action('enqueue_block_editor_assets', 'theme_fonts');
