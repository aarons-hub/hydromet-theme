<?php

function custom_theme_register_section_logo_post_type()
{
    register_post_type('section-logo', array(
        'labels' => array(
            'name' => 'Section logos',
            'singular_name' => 'Section logo',
            'menu_name' => 'Section logos',
            'all_items' => 'All Section logos',
            'edit_item' => 'Edit Section logo',
            'view_item' => 'View Section logo',
            'view_items' => 'View Section logos',
            'add_new_item' => 'Add Section logo',
            'add_new' => 'Add Section logo',
            'new_item' => 'New Section logo',
            'parent_item_colon' => 'Parent Section logo:',
            'search_items' => 'Search Section logos',
            'not_found' => 'No section logos found',
            'not_found_in_trash' => 'No section logos found in Trash',
            'archives' => 'Section logo Archives',
            'attributes' => 'Section logo Attributes',
            'insert_into_item' => 'Insert into section logo',
            'uploaded_to_this_item' => 'Uploaded to this section logo',
            'filter_items_list' => 'Filter section logos list',
            'filter_by_date' => 'Filter section logos by date',
            'items_list_navigation' => 'Section logos list navigation',
            'items_list' => 'Section logos list',
            'item_published' => 'Section logo published.',
            'item_published_privately' => 'Section logo published privately.',
            'item_reverted_to_draft' => 'Section logo reverted to draft.',
            'item_scheduled' => 'Section logo scheduled.',
            'item_updated' => 'Section logo updated.',
            'item_link' => 'Section logo Link',
            'item_link_description' => 'A link to a section logo.',
        ),
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-format-gallery',
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'delete_with_user' => false,
    ));
}

add_action('init', 'custom_theme_register_section_logo_post_type');

function custom_theme_seed_logoipsum_images()
{
    if (!is_admin()) {
        return;
    }

    if (get_option('_custom_theme_logoipsum_images_seeded')) {
        return;
    }

    $images = array(
        array('file' => 'logoipsum-01.png', 'title' => 'Logoipsum 01'),
        array('file' => 'logoipsum-02.png', 'title' => 'Logoipsum 02'),
        array('file' => 'logoipsum-03.png', 'title' => 'Logoipsum 03'),
        array('file' => 'logoipsum-04.png', 'title' => 'Logoipsum 04'),
    );

    $uploads = wp_upload_dir();
    if (!empty($uploads['error'])) {
        return;
    }

    $target_dir = trailingslashit($uploads['path']);
    wp_mkdir_p($target_dir);

    require_once ABSPATH . 'wp-admin/includes/image.php';

    foreach ($images as $image) {
        $existing = get_posts(array(
            'post_type' => 'attachment',
            'post_status' => 'inherit',
            'posts_per_page' => 1,
            'title' => $image['title'],
            'fields' => 'ids',
        ));

        if (!empty($existing)) {
            // Backfill seed meta if it was not set when this attachment was first created.
            $existing_id = (int) $existing[0];
            if (!get_post_meta($existing_id, '_custom_theme_seed_image_file', true)) {
                update_post_meta($existing_id, '_custom_theme_seed_image_file', $image['file']);
            }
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

        update_post_meta((int) $attachment_id, '_custom_theme_seed_image_file', $image['file']);
    }

    update_option('_custom_theme_logoipsum_images_seeded', '1');
}

add_action('after_switch_theme', 'custom_theme_seed_logoipsum_images');
add_action('admin_init', 'custom_theme_seed_logoipsum_images');

function custom_theme_find_attachment_id_by_filename($filename)
{
    // Primary: exact match on the stable seed meta key stored when the attachment was uploaded.
    $by_meta = get_posts(array(
        'post_type' => 'attachment',
        'post_status' => 'inherit',
        'posts_per_page' => 1,
        'fields' => 'ids',
        'meta_query' => array(
            array(
                'key' => '_custom_theme_seed_image_file',
                'value' => $filename,
                'compare' => '=',
            ),
        ),
    ));

    if (!empty($by_meta)) {
        return (int) $by_meta[0];
    }

    // Fallback: LIKE on _wp_attached_file handles attachments uploaded before this change.
    $attachments = get_posts(array(
        'post_type' => 'attachment',
        'post_status' => 'inherit',
        'posts_per_page' => 1,
        'fields' => 'ids',
        'meta_query' => array(
            array(
                'key' => '_wp_attached_file',
                'value' => $filename,
                'compare' => 'LIKE',
            ),
        ),
    ));

    if (empty($attachments)) {
        return 0;
    }

    $found_id = (int) $attachments[0];
    update_post_meta($found_id, '_custom_theme_seed_image_file', $filename);

    return $found_id;
}

function custom_theme_seed_section_logo_posts()
{
    if (!is_admin()) {
        return;
    }

    if (get_option('_custom_theme_section_logo_posts_seeded')) {
        return;
    }

    $seed_meta_key = '_custom_theme_section_logo_seed_key';
    $seed_map = array(
        array('key' => 'section-logo-01', 'title' => 'logo-01', 'image' => 'logoipsum-01.png'),
        array('key' => 'section-logo-02', 'title' => 'logo-02', 'image' => 'logoipsum-02.png'),
        array('key' => 'section-logo-03', 'title' => 'logo-03', 'image' => 'logoipsum-03.png'),
        array('key' => 'section-logo-04', 'title' => 'logo-04', 'image' => 'logoipsum-04.png'),
    );

    $existing_posts = get_posts(array(
        'post_type' => 'section-logo',
        'post_status' => 'any',
        'posts_per_page' => -1,
    ));

    $existing_by_title = array();
    $existing_by_seed_key = array();
    foreach ($existing_posts as $existing_post) {
        $title_key = strtolower(trim($existing_post->post_title));
        if (!isset($existing_by_title[$title_key])) {
            $existing_by_title[$title_key] = (int) $existing_post->ID;
        }
        $existing_seed_key = (string) get_post_meta((int) $existing_post->ID, $seed_meta_key, true);
        if ($existing_seed_key !== '' && !isset($existing_by_seed_key[$existing_seed_key])) {
            $existing_by_seed_key[$existing_seed_key] = (int) $existing_post->ID;
        }
    }

    foreach ($seed_map as $seed_item) {
        $post_id = isset($existing_by_seed_key[$seed_item['key']]) ? $existing_by_seed_key[$seed_item['key']] : 0;

        if ($post_id <= 0) {
            $title_key = strtolower($seed_item['title']);
            $post_id = isset($existing_by_title[$title_key]) ? $existing_by_title[$title_key] : 0;
            if ($post_id > 0) {
                update_post_meta((int) $post_id, $seed_meta_key, $seed_item['key']);
                $existing_by_seed_key[$seed_item['key']] = (int) $post_id;
            }
        }

        if ($post_id <= 0) {
            $post_id = wp_insert_post(array(
                'post_type' => 'section-logo',
                'post_status' => 'publish',
                'post_title' => $seed_item['title'],
                'post_content' => '',
            ));
        }

        if (is_wp_error($post_id) || !$post_id) {
            continue;
        }

        update_post_meta((int) $post_id, $seed_meta_key, $seed_item['key']);

        $attachment_id = custom_theme_find_attachment_id_by_filename($seed_item['image']);
        if ($attachment_id > 0 && !has_post_thumbnail((int) $post_id)) {
            set_post_thumbnail((int) $post_id, $attachment_id);
        }
    }

    update_option('_custom_theme_section_logo_posts_seeded', '1');
}

add_action('admin_init', 'custom_theme_seed_section_logo_posts');
add_action('after_switch_theme', 'custom_theme_seed_section_logo_posts');

function custom_theme_section_logos_shortcode()
{
    $posts = get_posts(array(
        'post_type' => 'section-logo',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'menu_order title',
        'order' => 'ASC',
    ));

    if (empty($posts)) {
        return '';
    }

    $items = '';
    foreach ($posts as $post) {
        $thumbnail_id = get_post_thumbnail_id($post->ID);
        if (!$thumbnail_id) {
            continue;
        }
        $img = wp_get_attachment_image($thumbnail_id, 'post-thumbnail', false, array(
            'loading' => 'lazy',
            'class' => 'attachment-post-thumbnail',
            'alt' => esc_attr($post->post_title),
        ));
        $items .= '<li class="wp-block-post swiper-slide"><figure class="wp-block-post-featured-image">' . $img . '</figure></li>';
    }

    if (empty($items)) {
        return '';
    }

    return '<ul class="wp-block-post-template swiper-wrapper">' . $items . '</ul>';
}

add_shortcode('section_logos', 'custom_theme_section_logos_shortcode');
