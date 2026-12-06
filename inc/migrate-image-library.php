<?php

function custom_theme_create_logo_placeholder_attachment()
{
    if (!is_admin()) {
        return;
    }

    $images = array(
        array('file' => 'site-logo-placeholder.png', 'title' => 'Logo Placeholder'),
        array('file' => 'site-logo-placeholder-rev.png', 'title' => 'Logo Placeholder Rev'),
    );

    $uploads = wp_upload_dir();
    if (!empty($uploads['error'])) {
        return;
    }

    $target_dir = trailingslashit($uploads['path']);
    if (!wp_mkdir_p($target_dir)) {
        return;
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';

    foreach ($images as $image) {
        $existing_attachment = get_posts(array(
            'post_type' => 'attachment',
            'post_status' => 'inherit',
            'posts_per_page' => 1,
            'title' => $image['title'],
            'fields' => 'ids',
        ));

        if (!empty($existing_attachment)) {
            continue;
        }

        $source_file = get_theme_file_path('images/' . $image['file']);
        if (!file_exists($source_file)) {
            continue;
        }

        $target_filename = wp_unique_filename($target_dir, $image['file']);
        $target_file = $target_dir . $target_filename;

        if (!copy($source_file, $target_file)) {
            continue;
        }

        $filetype = wp_check_filetype($target_filename, null);

        $attachment_id = wp_insert_attachment(array(
            'guid' => trailingslashit($uploads['url']) . $target_filename,
            'post_mime_type' => $filetype['type'],
            'post_title' => $image['title'],
            'post_content' => '',
            'post_status' => 'inherit',
        ), $target_file);

        if (is_wp_error($attachment_id) || !$attachment_id) {
            continue;
        }

        $metadata = wp_generate_attachment_metadata($attachment_id, $target_file);
        if (!empty($metadata)) {
            wp_update_attachment_metadata($attachment_id, $metadata);
        }
    }

    update_option('custom_theme_logo_placeholder_created', 1);
}

add_action('after_switch_theme', 'custom_theme_create_logo_placeholder_attachment');
add_action('admin_init', 'custom_theme_create_logo_placeholder_attachment');
