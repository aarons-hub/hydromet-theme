<?php

add_action('after_setup_theme', function () {
    remove_theme_support('core-block-patterns');
});

add_filter('block_editor_settings_all', function ($editor_settings) {
    $editor_settings['enableOpenverseMediaCategory'] = false;
    return $editor_settings;
});

add_action('init', function () {
    remove_action('enqueue_blockEditor_assets', 'wp_enqueue_editor_block_directory_assets');
});

function remove_site_editor_access()
{
    if (current_user_can('editor')) {
        remove_menu_page('site-editor.php');
    }
}

add_action('admin_menu', 'remove_site_editor_access', 999);
