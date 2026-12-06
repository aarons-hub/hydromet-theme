<?php

function enqueue_leaflet()
{
    wp_enqueue_style(
        'leaflet-css',
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
        array(),
        null
    );
    wp_enqueue_script(
        'leaflet-js',
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
        array(),
        null,
        true
    );
    wp_enqueue_style(
        'leaflet-cluster-css',
        'https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css',
        array(),
        null
    );

    wp_enqueue_style(
        'leaflet-cluster-default',
        'https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css',
        array(),
        null
    );

    wp_enqueue_script(
        'leaflet-cluster-js',
        'https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js',
        array('leaflet-js'),
        null,
        true
    );
}

add_action('wp_enqueue_scripts', 'enqueue_leaflet');

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_69a8ce91b45c1',
        'title' => 'Map fields',
        'fields' => array(
            array(
                'key' => 'field_69abb93741c02',
                'label' => 'Coordinates',
                'name' => 'coordinates',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'allow_in_bindings' => 0,
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_69a8cf0e472ec',
                'label' => 'Popup content',
                'name' => 'popup_content',
                'aria-label' => '',
                'type' => 'wysiwyg',
                'instructions' => 'Content shown when marker clicked',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'allow_in_bindings' => 0,
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 1,
                'delay' => 0,
            ),
            array(
                'key' => 'field_69a8cf57f5ec4',
                'label' => 'Address',
                'name' => 'address',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => 'Display address',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'allow_in_bindings' => 0,
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_69a8d9da01d87',
                'label' => 'Website',
                'name' => 'website',
                'aria-label' => '',
                'type' => 'url',
                'instructions' => 'Link in popup',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'allow_in_bindings' => 0,
                'placeholder' => '',
            ),
            array(
                'key' => 'field_69a8d9fd01d88',
                'label' => 'Phone',
                'name' => 'phone',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => 'Contact phone',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'allow_in_bindings' => 0,
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'map-location',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'acf_after_title',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
        'display_title' => '',
    ));

    acf_add_local_field_group(array(
        'key' => 'group_69aa8c04a6a14',
        'title' => 'Map regions',
        'fields' => array(
            array(
                'key' => 'field_69aa8c058af42',
                'label' => 'Region name',
                'name' => 'region_name',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'allow_in_bindings' => 0,
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_69aa8c408af43',
                'label' => 'Polygon coordinates',
                'name' => 'polygon_coordinates',
                'aria-label' => '',
                'type' => 'textarea',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'allow_in_bindings' => 0,
                'rows' => '',
                'placeholder' => '',
                'new_lines' => '',
            ),
            array(
                'key' => 'field_69aa8c6a8af44',
                'label' => 'Popup content',
                'name' => 'popup_content',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'allow_in_bindings' => 0,
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_69aa8c898af45',
                'label' => 'Polygon colour',
                'name' => 'polygon_colour',
                'aria-label' => '',
                'type' => 'color_picker',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '#004080',
                'enable_opacity' => 0,
                'return_format' => 'string',
                'allow_in_bindings' => 0,
                'show_custom_palette' => 0,
                'show_color_wheel' => 1,
                'custom_palette_source' => '',
                'palette_colors' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'map-region',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'acf_after_title',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
        'display_title' => '',
    ));
});

add_action('init', function () {
    if (!post_type_exists('map-location')) {
        register_post_type('map-location', array(
            'labels' => array(
                'name' => 'Map locations',
                'singular_name' => 'Map location',
                'menu_name' => 'Map locations',
                'all_items' => 'All Map locations',
                'edit_item' => 'Edit Map location',
                'view_item' => 'View Map location',
                'view_items' => 'View Map locations',
                'add_new_item' => 'Add New Map location',
                'add_new' => 'Add New Map location',
                'new_item' => 'New Map location',
                'parent_item_colon' => 'Parent Map location:',
                'search_items' => 'Search Map locations',
                'not_found' => 'No map locations found',
                'not_found_in_trash' => 'No map locations found in Trash',
                'archives' => 'Map location Archives',
                'attributes' => 'Map location Attributes',
                'insert_into_item' => 'Insert into map location',
                'uploaded_to_this_item' => 'Uploaded to this map location',
                'filter_items_list' => 'Filter map locations list',
                'filter_by_date' => 'Filter map locations by date',
                'items_list_navigation' => 'Map locations list navigation',
                'items_list' => 'Map locations list',
                'item_published' => 'Map location published.',
                'item_published_privately' => 'Map location published privately.',
                'item_reverted_to_draft' => 'Map location reverted to draft.',
                'item_scheduled' => 'Map location scheduled.',
                'item_updated' => 'Map location updated.',
                'item_link' => 'Map location Link',
                'item_link_description' => 'A link to a map location.',
            ),
            'description' => 'Displays map locatons on a page.',
            'public' => true,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-location',
            'supports' => array(
                0 => 'title',
                1 => 'editor',
                2 => 'thumbnail',
                3 => 'custom-fields',
            ),
            'delete_with_user' => false,
        ));
    }

    if (!post_type_exists('map-region')) {
        register_post_type('map-region', array(
            'labels' => array(
                'name' => 'Map regions',
                'singular_name' => 'Map region',
                'menu_name' => 'Map regions',
                'all_items' => 'All Map regions',
                'edit_item' => 'Edit Map region',
                'view_item' => 'View Map region',
                'view_items' => 'View Map regions',
                'add_new_item' => 'Add New Map region',
                'add_new' => 'Add New Map region',
                'new_item' => 'New Map region',
                'parent_item_colon' => 'Parent Map region:',
                'search_items' => 'Search Map regions',
                'not_found' => 'No map regions found',
                'not_found_in_trash' => 'No map regions found in Trash',
                'archives' => 'Map region Archives',
                'attributes' => 'Map region Attributes',
                'insert_into_item' => 'Insert into map region',
                'uploaded_to_this_item' => 'Uploaded to this map region',
                'filter_items_list' => 'Filter map regions list',
                'filter_by_date' => 'Filter map regions by date',
                'items_list_navigation' => 'Map regions list navigation',
                'items_list' => 'Map regions list',
                'item_published' => 'Map region published.',
                'item_published_privately' => 'Map region published privately.',
                'item_reverted_to_draft' => 'Map region reverted to draft.',
                'item_scheduled' => 'Map region scheduled.',
                'item_updated' => 'Map region updated.',
                'item_link' => 'Map region Link',
                'item_link_description' => 'A link to a map region.',
            ),
            'public' => true,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-location-alt',
            'supports' => array(
                0 => 'title',
                1 => 'editor',
                2 => 'thumbnail',
                3 => 'custom-fields',
            ),
            'delete_with_user' => false,
        ));
    }
});

// Leaflet map shortcode with ACF integration for locations and regions
// Custom shortcode for ACF Leaflet map
function custom_theme_get_leaflet_map_data($atts = array())
{
    $atts = shortcode_atts([
        'height' => '500px',
        'zoom' => '12',
        'fit_bounds' => 'true'
    ], $atts);

    $map_data = array(
        'height' => $atts['height'],
        'initialZoom' => (int) $atts['zoom'],
        'fitBounds' => strtolower((string) $atts['fit_bounds']) === 'true',
        'markerIconUrl' => esc_url(get_stylesheet_directory_uri() . '/images/map-marker.png'),
        'locations' => array(),
        'regions' => array(),
    );

    $locations = new WP_Query([
        'post_type' => 'map-location',
        'posts_per_page' => -1
    ]);

    if ($locations->have_posts()) {
        while ($locations->have_posts()) {
            $locations->the_post();

            $coords_raw = trim((string) get_field('coordinates'));
            $latlng = array_map('trim', explode(',', $coords_raw));

            if (count($latlng) < 2 || !is_numeric($latlng[0]) || !is_numeric($latlng[1])) {
                continue;
            }

            $lat = (float) $latlng[0];
            $lng = (float) $latlng[1];
            $popup = wp_kses_post(get_field('popup_content'));
            $address = sanitize_text_field(get_field('address'));
            $phone = sanitize_text_field(get_field('phone'));
            $website = esc_url(get_field('website'));

            $popup_details = '';

            if (!empty($address)) {
                $popup_details .= '<p><strong>Address:</strong> ' . esc_html($address) . '</p>';
            }

            if (!empty($phone)) {
                $phone_href = preg_replace('/[^0-9+]/', '', $phone);
                $popup_details .= '<p><strong>Phone:</strong> <a href="tel:' . esc_attr($phone_href) . '">' . esc_html($phone) . '</a></p>';
            }

            if (!empty($website)) {
                $website_host = wp_parse_url($website, PHP_URL_HOST);
                $website_label = !empty($website_host) ? preg_replace('/^www\./', '', $website_host) : $website;
                $popup_details .= '<p><strong>Website:</strong> <a href="' . esc_url($website) . '" target="_blank" rel="noopener">' . esc_html($website_label) . '</a></p>';
            }

            $directions_url = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($lat . ',' . $lng);
            $popup_html = $popup . $popup_details . '<p><a href="' . esc_url($directions_url) . '" target="_blank" rel="noopener" class="directions-btn">Get directions</a></p>';

            $map_data['locations'][] = array(
                'lat' => $lat,
                'lng' => $lng,
                'popupHtml' => $popup_html,
            );
        }

        wp_reset_postdata();
    }

    $regions = new WP_Query([
        'post_type' => 'map-region',
        'posts_per_page' => -1,
    ]);

    if ($regions->have_posts()) {
        while ($regions->have_posts()) {
            $regions->the_post();

            $coords_raw = (string) get_field('polygon_coordinates');
            $lines = preg_split('/\r\n|\r|\n/', trim($coords_raw));
            $polygon_points = array();

            foreach ((array) $lines as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }

                $latlng = array_map('trim', explode(',', $line));
                if (count($latlng) < 2 || !is_numeric($latlng[0]) || !is_numeric($latlng[1])) {
                    continue;
                }

                $polygon_points[] = array((float) $latlng[0], (float) $latlng[1]);
            }

            if (count($polygon_points) < 3) {
                continue;
            }

            $polygon_color = sanitize_hex_color(get_field('polygon_colour'));
            if (empty($polygon_color)) {
                $polygon_color = sanitize_hex_color(get_field('polygon_color'));
            }
            if (empty($polygon_color)) {
                $polygon_color = '#3388ff';
            }

            $region_name = sanitize_text_field(get_field('region_name'));
            $region_popup_content = wp_kses_post(get_field('popup_content'));

            $region_popup_html = '';
            if (!empty($region_name)) {
                $region_popup_html .= '<p><strong>' . esc_html($region_name) . '</strong></p>';
            }
            if (!empty($region_popup_content)) {
                $region_popup_html .= $region_popup_content;
            }

            $map_data['regions'][] = array(
                'points' => $polygon_points,
                'color' => $polygon_color,
                'popupHtml' => $region_popup_html,
            );
        }

        wp_reset_postdata();
    }

    return $map_data;
}

function custom_theme_render_leaflet_map($atts = array())
{
    custom_theme_enqueue_leaflet_map_block_assets();

    $map_data = custom_theme_get_leaflet_map_data($atts);

    ob_start();
?>
<div class="custom-leaflet-map" style="height: <?php echo esc_attr($map_data['height']); ?>"></div>
<script type="application/json" class="custom-leaflet-map-data"><?php echo wp_json_encode($map_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
<?php
    return ob_get_clean();
}

function custom_theme_enqueue_leaflet_map_block_assets()
{
    if (!class_exists('WP_Block_Type_Registry')) {
        return;
    }

    $block_type = WP_Block_Type_Registry::get_instance()->get_registered('theme-blocks/leaflet-map');
    if (!$block_type) {
        return;
    }

    $handle_groups = array(
        'style_handles',
        'script_handles',
        'view_style_handles',
        'view_script_handles',
    );

    foreach ($handle_groups as $handle_group) {
        if (empty($block_type->{$handle_group}) || !is_array($block_type->{$handle_group})) {
            continue;
        }

        foreach ($block_type->{$handle_group} as $handle) {
            if (strpos($handle_group, 'style') !== false) {
                wp_enqueue_style($handle);
                continue;
            }

            wp_enqueue_script($handle);
        }
    }
}

function custom_leaflet_map_shortcode($atts)
{
    return custom_theme_render_leaflet_map($atts);
}

add_shortcode('custom_leaflet_map', 'custom_leaflet_map_shortcode');
