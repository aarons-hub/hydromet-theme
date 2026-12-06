<?php

function custom_theme_register_filter_location_taxonomy()
{
    register_taxonomy('filter-location', array('item'), array(
        'labels' => array(
            'name' => 'Filter locations',
            'singular_name' => 'Filter location',
            'menu_name' => 'Filter locations',
            'all_items' => 'All Filter locations',
            'edit_item' => 'Edit Filter location',
            'view_item' => 'View Filter location',
            'update_item' => 'Update Filter location',
            'add_new_item' => 'Add New Filter location',
            'new_item_name' => 'New Filter location Name',
            'search_items' => 'Search Filter locations',
            'popular_items' => 'Popular Filter locations',
            'separate_items_with_commas' => 'Separate filter locations with commas',
            'add_or_remove_items' => 'Add or remove filter locations',
            'choose_from_most_used' => 'Choose from the most used filter locations',
            'not_found' => 'No filter locations found',
            'no_terms' => 'No filter locations',
            'items_list_navigation' => 'Filter locations list navigation',
            'items_list' => 'Filter locations list',
            'back_to_items' => '← Go to filter locations',
            'item_link' => 'Filter location Link',
            'item_link_description' => 'A link to a filter location',
        ),
        'public' => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
    ));
}

add_action('init', 'custom_theme_register_filter_location_taxonomy');

function custom_theme_register_header_footer_item_post_type()
{
    register_post_type('item', array(
        'labels' => array(
            'name' => 'Header and footer items',
            'singular_name' => 'Item',
            'menu_name' => 'Header and footer items',
            'all_items' => 'All Header and footer items',
            'edit_item' => 'Edit Item',
            'view_item' => 'View Item',
            'view_items' => 'View Header and footer items',
            'add_new_item' => 'Add Item',
            'add_new' => 'Add Item',
            'new_item' => 'New Item',
            'parent_item_colon' => 'Parent Item:',
            'search_items' => 'Search Header and footer items',
            'not_found' => 'No header and footer items found',
            'not_found_in_trash' => 'No header and footer items found in Trash',
            'archives' => 'Item Archives',
            'attributes' => 'Item Attributes',
            'insert_into_item' => 'Insert into item',
            'uploaded_to_this_item' => 'Uploaded to this item',
            'filter_items_list' => 'Filter header and footer items list',
            'filter_by_date' => 'Filter header and footer items by date',
            'items_list_navigation' => 'Header and footer items list navigation',
            'items_list' => 'Header and footer items list',
            'item_published' => 'Item published.',
            'item_published_privately' => 'Item published privately.',
            'item_reverted_to_draft' => 'Item reverted to draft.',
            'item_scheduled' => 'Item scheduled.',
            'item_updated' => 'Item updated.',
            'item_link' => 'Item Link',
            'item_link_description' => 'A link to a item.',
        ),
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-editor-ul',
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'delete_with_user' => false,
    ));
}

add_action('init', 'custom_theme_register_header_footer_item_post_type');

function custom_theme_seed_filter_location_terms()
{
    if (!is_admin()) {
        return;
    }

    if (get_option('_custom_theme_filter_location_terms_seeded')) {
        return;
    }

    $terms = array(
        'Header Buttons',
        'Footer Quicklinks',
        'Footer Business Information',
        'Footer Column One',
        'Footer Column Two',
        'Footer Column Three',
    );

    foreach ($terms as $term_name) {
        if (term_exists($term_name, 'filter-location')) {
            continue;
        }

        wp_insert_term($term_name, 'filter-location');
    }

    update_option('_custom_theme_filter_location_terms_seeded', '1');
}

add_action('admin_init', 'custom_theme_seed_filter_location_terms');

function custom_theme_seed_header_footer_item($seed_key_value, $title, $content, $term_name)
{
    if (!is_admin()) {
        return;
    }

    $term = term_exists($term_name, 'filter-location');
    if (!$term) {
        $term = wp_insert_term($term_name, 'filter-location');
    }

    if (is_wp_error($term) || empty($term)) {
        return;
    }

    $term_id = isset($term['term_id']) ? (int) $term['term_id'] : (int) $term;
    if ($term_id <= 0) {
        return;
    }

    $existing_items = get_posts(array(
        'post_type' => 'item',
        'post_status' => 'any',
        'posts_per_page' => -1,
    ));

    $seed_meta_key = '_custom_theme_item_seed_key';

    $item_id = 0;
    foreach ($existing_items as $existing_item) {
        $existing_seed_key = (string) get_post_meta((int) $existing_item->ID, $seed_meta_key, true);
        if ($existing_seed_key === $seed_key_value) {
            $item_id = (int) $existing_item->ID;
            break;
        }
    }

    if ($item_id <= 0) {
        foreach ($existing_items as $existing_item) {
            if (strcasecmp(trim($existing_item->post_title), $title) === 0) {
                $item_id = (int) $existing_item->ID;
                update_post_meta($item_id, $seed_meta_key, $seed_key_value);
                break;
            }
        }
    }

    if ($item_id <= 0) {
        $item_id = wp_insert_post(array(
            'post_type' => 'item',
            'post_status' => 'publish',
            'post_title' => $title,
            'post_content' => $content,
        ));
    }

    if (is_wp_error($item_id) || !$item_id) {
        return;
    }

    update_post_meta((int) $item_id, $seed_meta_key, $seed_key_value);

    $existing_terms = wp_get_object_terms((int) $item_id, 'filter-location', array('fields' => 'ids'));
    if (empty($existing_terms) || is_wp_error($existing_terms)) {
        wp_set_object_terms((int) $item_id, array($term_id), 'filter-location', false);
    }
}

function custom_theme_seed_header_footer_items()
{
    if (get_option('_custom_theme_header_footer_items_seeded')) {
        return;
    }

    custom_theme_seed_header_footer_item(
        'header-buttons',
        'Header Buttons',
        '<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Contact</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->',
        'Header Buttons'
    );

    $list_content = '<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Lorem ipsum dolor sit amet,</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>consectetur adipiscing elit.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->';

    custom_theme_seed_header_footer_item(
        'footer-services',
        'Services',
        $list_content,
        'Footer Column Two'
    );

    custom_theme_seed_header_footer_item(
        'footer-quick-links',
        'Quick links',
        $list_content,
        'Footer Column One'
    );

    custom_theme_seed_header_footer_item(
        'footer-our-location',
        'Our location',
        $list_content,
        'Footer Business Information'
    );

    update_option('_custom_theme_header_footer_items_seeded', '1');
}

add_action('admin_init', 'custom_theme_seed_header_footer_items');
