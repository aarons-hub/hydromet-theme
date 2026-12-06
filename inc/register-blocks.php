<?php

// Register all theme blocks from the build manifest once.
function theme_blocks_register_all_block_types()
{
    if (function_exists('wp_register_block_types_from_metadata_collection')) {
        wp_register_block_types_from_metadata_collection(__DIR__ . '/../build', __DIR__ . '/../build/blocks-manifest.php');
        return;
    }
    if (function_exists('wp_register_block_metadata_collection')) {
        wp_register_block_metadata_collection(__DIR__ . '/../build', __DIR__ . '/../build/blocks-manifest.php');
    }
    $manifest_data = require __DIR__ . '/../build/blocks-manifest.php';
    foreach (array_keys($manifest_data) as $block_type) {
        register_block_type(__DIR__ . "/../build/{$block_type}");
    }
}

add_action('init', 'theme_blocks_register_all_block_types');
