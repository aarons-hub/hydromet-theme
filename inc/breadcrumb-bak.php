<?php

// Breadcrumb shortcode
function custom_breadcrumb_shortcode()
{
    $items = array();
    // Home link
    $items[] = '<li class="home"><a href="' . home_url() . '">Home</a></li>';

    $post = get_queried_object();
    if ($post) {
        $ancestors = get_post_ancestors($post);
        $ancestors = array_reverse($ancestors);
        foreach ($ancestors as $ancestor) {
            $ancestor_title = get_the_title($ancestor);
            $ancestor_link = get_permalink($ancestor);
            $items[] = '<li><a href="' . $ancestor_link . '">' . $ancestor_title . '</a></li>';
        }
        $current_title = get_the_title($post);
        $items[] = '<li>' . $current_title . '</li>';
    }

    $breadcrumb = '<ul class="custom-breadcrumb">';
    $count = count($items);
    foreach ($items as $i => $item) {
        $breadcrumb .= $item;
        if ($i < $count - 1) {
            $breadcrumb .= '<span class="bc-separator"><svg width="7" height="11" viewBox="0 0 7 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.353516 0.353516L5.35351 5.35352L0.353514 10.3535" stroke="#FFFFFF"/></svg></span>';
        }
    }
    $breadcrumb .= '</ul>';
    return $breadcrumb;
}

add_shortcode('custom_breadcrumb', 'custom_breadcrumb_shortcode');
