<?php

function custom_theme_register_front_page_tile_post_type()
{
    register_post_type('front-page-tile', array(
        'labels' => array(
            'name' => 'Front page tiles',
            'singular_name' => 'Front page tile',
            'menu_name' => 'Front page tiles',
            'all_items' => 'All Front page tiles',
            'edit_item' => 'Edit Front page tile',
            'view_item' => 'View Front page tile',
            'view_items' => 'View Front page tiles',
            'add_new_item' => 'Add Front page tile',
            'add_new' => 'Add Front page tile',
            'new_item' => 'New Front page tile',
            'parent_item_colon' => 'Parent Front page tile:',
            'search_items' => 'Search Front page tiles',
            'not_found' => 'No front page tiles found',
            'not_found_in_trash' => 'No front page tiles found in Trash',
            'archives' => 'Front page tile Archives',
            'attributes' => 'Front page tile Attributes',
            'insert_into_item' => 'Insert into front page tile',
            'uploaded_to_this_item' => 'Uploaded to this front page tile',
            'filter_items_list' => 'Filter front page tiles list',
            'filter_by_date' => 'Filter front page tiles by date',
            'items_list_navigation' => 'Front page tiles list navigation',
            'items_list' => 'Front page tiles list',
            'item_published' => 'Front page tile published.',
            'item_published_privately' => 'Front page tile published privately.',
            'item_reverted_to_draft' => 'Front page tile reverted to draft.',
            'item_scheduled' => 'Front page tile scheduled.',
            'item_updated' => 'Front page tile updated.',
            'item_link' => 'Front page tile Link',
            'item_link_description' => 'A link to a front page tile.',
        ),
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-screenoptions',
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
        'delete_with_user' => false,
    ));
}

add_action('init', 'custom_theme_register_front_page_tile_post_type');

function custom_theme_find_front_page_tile_attachment_id_by_filename($filename)
{
    // Primary: exact match on the stable seed meta key stored when the attachment was created.
    $by_meta = get_posts(array(
        'post_type' => 'attachment',
        'post_status' => 'inherit',
        'posts_per_page' => 1,
        'fields' => 'ids',
        'meta_query' => array(
            array(
                'key' => '_custom_theme_seed_tile_placeholder',
                'value' => '1',
                'compare' => '=',
            ),
        ),
    ));

    if (!empty($by_meta)) {
        return (int) $by_meta[0];
    }

    // Fallback: title lookup handles attachments seeded before this change.
    $by_title = get_posts(array(
        'post_type' => 'attachment',
        'post_status' => 'inherit',
        'posts_per_page' => 1,
        'fields' => 'ids',
        'title' => 'Front Page Tile Placeholder Image',
    ));

    if (!empty($by_title)) {
        $found_id = (int) $by_title[0];
        update_post_meta($found_id, '_custom_theme_seed_tile_placeholder', '1');

        return $found_id;
    }

    return 0;
}

function custom_theme_ensure_front_page_tile_placeholder_image()
{
    if (!is_admin()) {
        return 0;
    }

    $existing_attachment_id = custom_theme_find_front_page_tile_attachment_id_by_filename('placeholder-img.png');
    if ($existing_attachment_id > 0) {
        return $existing_attachment_id;
    }

    $source_file = get_theme_file_path('images/placeholder-img.png');
    if (!file_exists($source_file)) {
        return 0;
    }

    $uploads = wp_upload_dir();
    if (!empty($uploads['error'])) {
        return 0;
    }

    $target_dir = trailingslashit($uploads['path']);
    if (!wp_mkdir_p($target_dir)) {
        return 0;
    }

    $target_filename = wp_unique_filename($target_dir, 'placeholder-img.png');
    $target_file = $target_dir . $target_filename;

    if (!copy($source_file, $target_file)) {
        return 0;
    }

    $filetype = wp_check_filetype($target_filename, null);

    $attachment_id = wp_insert_attachment(array(
        'guid' => trailingslashit($uploads['url']) . $target_filename,
        'post_mime_type' => $filetype['type'],
        'post_title' => 'Front Page Tile Placeholder Image',
        'post_content' => '',
        'post_status' => 'inherit',
    ), $target_file);

    if (is_wp_error($attachment_id) || !$attachment_id) {
        return 0;
    }

    update_post_meta((int) $attachment_id, '_custom_theme_seed_tile_placeholder', '1');

    require_once ABSPATH . 'wp-admin/includes/image.php';

    $metadata = wp_generate_attachment_metadata($attachment_id, $target_file);
    if (!empty($metadata)) {
        wp_update_attachment_metadata($attachment_id, $metadata);
    }

    return (int) $attachment_id;
}

function custom_theme_seed_front_page_tiles()
{
    if (!is_admin()) {
        return;
    }

    if (get_option('_custom_theme_front_page_tiles_seeded')) {
        return;
    }

    $seed_meta_key = '_custom_theme_front_page_tile_seed_key';
    $attachment_id = custom_theme_ensure_front_page_tile_placeholder_image();
    $seed_excerpt = 'Excerpt placeholder text. Lorem ipsum dolor sit amet, consectetur adipiscing elit.';
    $seed_content_text = 'Content placeholder text. Lorem ipsum dolor sit amet, consectetur adipiscing elit.';
    $seed_content = '<!-- wp:paragraph --><p>' . esc_html($seed_content_text) . '</p><!-- /wp:paragraph -->';

    $seed_items = array(
        array('key' => 'front-page-tile-01', 'title' => 'Front page tile 01'),
        array('key' => 'front-page-tile-02', 'title' => 'Front page tile 02'),
        array('key' => 'front-page-tile-03', 'title' => 'Front page tile 03'),
    );

    $existing_posts = get_posts(array(
        'post_type' => 'front-page-tile',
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

    foreach ($seed_items as $seed_item) {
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
                'post_type' => 'front-page-tile',
                'post_status' => 'publish',
                'post_title' => $seed_item['title'],
                'post_content' => $seed_content,
                'post_excerpt' => $seed_excerpt,
            ));
        }

        if (is_wp_error($post_id) || !$post_id) {
            continue;
        }

        update_post_meta((int) $post_id, $seed_meta_key, $seed_item['key']);

        if ($attachment_id > 0 && !has_post_thumbnail((int) $post_id)) {
            set_post_thumbnail((int) $post_id, $attachment_id);
        }
    }

    update_option('_custom_theme_front_page_tiles_seeded', '1');
}

add_action('admin_init', 'custom_theme_seed_front_page_tiles');
add_action('after_switch_theme', 'custom_theme_seed_front_page_tiles');

function custom_theme_register_front_page_tile_acf_fields()
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    acf_add_local_field_group(array(
        'key' => 'group_69bc92c34b51d',
        'title' => 'Front page tiles links',
        'fields' => array(
            array(
                'key' => 'field_69bc92e343870',
                'label' => 'Internal page link',
                'name' => 'internal_page_link',
                'type' => 'page_link',
                'post_type' => array('page'),
                'allow_null' => 1,
                'multiple' => 0,
                'required' => 0,
            ),
            array(
                'key' => 'field_69bc991750708',
                'label' => 'External link',
                'name' => 'external_link',
                'type' => 'link',
                'return_format' => 'url',
                'required' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'front-page-tile',
                ),
            ),
        ),
        'position' => 'side',
        'show_in_rest' => 1,
        'active' => true,
    ));
}

add_action('acf/include_fields', 'custom_theme_register_front_page_tile_acf_fields');
