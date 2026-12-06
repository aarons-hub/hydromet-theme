<?php

// Quicklaunch side nav shortcode
function custom_quicklaunch_shortcode()
{
    global $post;

    // Fallback for REST/block editor: try get_queried_object()
    if (!is_a($post, 'WP_Post')) {
        $post = get_queried_object();
    }
    if (defined('REST_REQUEST') && REST_REQUEST && !is_a($post, 'WP_Post')) {
        // Show a static <ul> structure for the editor if no post context
        return '<ul class="custom-quicklaunch">
            <li><h3><a href="#">Parent page</a></h3></li>
            <li class="page_item"><a href="#">Child page 1</a></li>
            <li class="page_item page_item_has_children"><a href="#">Child page 2</a>
                <ul class="children">
                    <li class="page_item"><a href="#">Sub child page 2.1</a></li>
                </ul>
            </li>
            <li class="page_item"><a href="#">Child page 3</a></li>
        </ul>';
    }
    if (!is_a($post, 'WP_Post')) {
        return '';
    }

    // Show structure as <pre> in block editor (REST request)
    if (defined('REST_REQUEST') && REST_REQUEST) {
        $structure = [];
        $pages = get_pages([
            'child_of' => $post->post_parent ? $post->post_parent : $post->ID,
            'sort_column' => 'menu_order',
        ]);
        if (empty($pages)) {
            // Show a static placeholder structure for the editor
            $placeholder = [
                'Parent page',
                '— Child page 1',
                '— Child page 2',
                '—— Sub child page 2.1',
                '— Child page 3',
            ];
            return '<pre class="quicklaunch-structure">' . esc_html(implode("\n", $placeholder)) . '</pre>';
        }
        foreach ($pages as $page) {
            $structure[] = str_repeat('— ', count(get_ancestors($page->ID, 'page'))) . $page->post_title;
        }
        return '<pre class="quicklaunch-structure">' . esc_html(implode("\n", $structure)) . '</pre>';
    }

    $parent_title = get_the_title($post->post_parent);
    $parent_link = get_permalink($post->post_parent);
    $string = '';

    if (is_page() && $post->post_parent) {
        $childpages = wp_list_pages('sort_column=menu_order&title_li=&child_of=' . $post->post_parent . '&echo=0');
    } else {
        $childpages = wp_list_pages('sort_column=menu_order&title_li=&child_of=' . $post->ID . '&echo=0');
    }

    if ($childpages) {
        $string .= '<ul class="custom-quicklaunch">';
        $string .= '<li><h3><a href="' . esc_url($parent_link) . '">' . esc_html($parent_title) . '</a></h3></li>';
        $string .= $childpages;
        $string .= '</ul>';
    }

    return $string;
}

add_shortcode('custom_quicklaunch', 'custom_quicklaunch_shortcode');
