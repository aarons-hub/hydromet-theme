<?php

function landing_page_tiles_shortcode()
{
    $post_id = get_the_ID();

    // Get the direct child pages of the current page
    $children = get_children(array(
        'post_parent' => $post_id,
        'post_status' => 'publish',
        'post_type' => 'page',
    ));

    // Sort child pages based on menu_order
    uasort($children, function ($a, $b) {
        return $a->menu_order - $b->menu_order;
    });

    // Start the unordered list
    $list = '<ul class="landing-page-tiles">';

    // Loop through the children and generate list items
    foreach ($children as $child) {
        // Get the child page details
        $child_title = get_the_title($child);
        $child_link = get_permalink($child);
        $child_excerpt = get_the_excerpt($child);
        $child_content = wp_strip_all_tags($child->post_content);
        $child_featured_image = get_the_post_thumbnail_url($child);

        // Trim the excerpt to a certain number of words
        $excerpt_length = 10;
        $child_excerpt = wp_trim_words($child_excerpt, $excerpt_length);

        // Trim the content to a certain number of words
        $content_length = 10;
        $child_content = wp_trim_words($child_content, $content_length);

        // Count the number of child pages for the current page
        $child_pages = get_children([
            'post_parent' => $child->ID,
            'post_status' => 'publish',
            'post_type' => 'page',
            'fields' => 'ids'
        ]);

        $child_count = count($child_pages);

        // Build the list item HTML
        $list_item = '<li>';

        // Add featured image if available with hyperlink
        if ($child_featured_image) {
            $list_item .= '<a href="' . esc_url($child_link) . '">
            <img src="' . esc_url($child_featured_image) . '" alt="' . esc_attr($child_title) . '"></a>';
        }
        // Add page title and link
        $list_item .= '<h3><a href="' . esc_url($child_link) . '">' . esc_html($child_title) . '</a></h3>';

        // Add excerpt if available, otherwise use trimmed content
        if ($child_excerpt) {
            $list_item .= '<p>' . esc_html($child_excerpt) . '</p>';
        } else {
            $list_item .= '<p>' . esc_html($child_content) . '</p>';
        }

        // Display the number of child pages if there are any
        if ($child_count > 0) {
            $list_item .= '<div class="child-page-counter">' . esc_html($child_count) . '</div>';
        }
        // Close the list item
        $list_item .= '</li>';
        // Append the list item to the unordered list
        $list .= $list_item;
    }
    // Close the unordered list
    $list .= '</ul>';

    return $list;
}

add_shortcode('landing_page_tiles', 'landing_page_tiles_shortcode');
