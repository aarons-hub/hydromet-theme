<?php

add_action('init', function () {
    if (!post_type_exists('homepage-slide')) {
        register_post_type('homepage-slide', array(
            'labels' => array(
                'name' => 'Homepage slides',
                'singular_name' => 'Homepage slide',
                'menu_name' => 'Homepage slides',
                'all_items' => 'All Homepage slides',
                'edit_item' => 'Edit Homepage slide',
                'view_item' => 'View Homepage slide',
                'view_items' => 'View Homepage slides',
                'add_new_item' => 'Add New Homepage slide',
                'add_new' => 'Add New Homepage slide',
                'new_item' => 'New Homepage slide',
                'parent_item_colon' => 'Parent Homepage slide:',
                'search_items' => 'Search Homepage slides',
                'not_found' => 'No homepage slides found',
                'not_found_in_trash' => 'No homepage slides found in Trash',
                'archives' => 'Homepage slide Archives',
                'attributes' => 'Homepage slide Attributes',
                'insert_into_item' => 'Insert into homepage slide',
                'uploaded_to_this_item' => 'Uploaded to this homepage slide',
                'filter_items_list' => 'Filter homepage slides list',
                'filter_by_date' => 'Filter homepage slides by date',
                'items_list_navigation' => 'Homepage slides list navigation',
                'items_list' => 'Homepage slides list',
                'item_published' => 'Homepage slide published.',
                'item_published_privately' => 'Homepage slide published privately.',
                'item_reverted_to_draft' => 'Homepage slide reverted to draft.',
                'item_scheduled' => 'Homepage slide scheduled.',
                'item_updated' => 'Homepage slide updated.',
                'item_link' => 'Homepage slide Link',
                'item_link_description' => 'A link to a homepage slide.',
            ),
            'public' => true,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-format-gallery',
            'supports' => array(
                0 => 'title',
                1 => 'editor',
                2 => 'thumbnail',
                3 => 'custom-fields',
                4 => 'page-attributes',
            ),
            'delete_with_user' => false,
        ));
    }
});

// Shortcode for Hero slides content block
function custom_homepage_slides_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'posts_per_page' => -1,
    ), $atts, 'custom_homepage_slides');

    $query = new WP_Query(array(
        'post_type' => 'homepage-slide',
        'posts_per_page' => (int) $atts['posts_per_page'],
        'post_status' => 'publish',
        'orderby' => 'menu_order',
        'order' => 'ASC',
    ));

    if (!$query->have_posts()) {
        return '';
    }

    ob_start();
    while ($query->have_posts()):
        $query->the_post();
        $post_id = get_the_ID();
        $title = get_the_title();
        $content = apply_filters('the_content', get_the_content());
        $image_url = get_the_post_thumbnail_url($post_id, 'full');
        $image_alt = get_post_meta(get_post_thumbnail_id($post_id), '_wp_attachment_image_alt', true);
        ?>

        <div class="homepage-slide swiper-slide" id="post-<?php echo esc_attr($post_id); ?>">
            <div class="custom-slide">
                <div class="slide-overlay"></div>
                <figure class="wp-block-image">
                    <?php if (!empty($image_url)): ?>
                    <img
                        loading="lazy"
                        src="<?php echo esc_url($image_url); ?>"
                        alt="<?php echo esc_attr($image_alt); ?>"
                        class="hero-image"
                    />
                    <?php endif; ?>
                </figure>
                <div class="slide-content">
                <h6 class="wp-block-heading"><?php echo esc_html($title); ?></h6>
                <div class="wp-content"><?php echo wp_kses_post($content); ?></div>
                </div>
            </div>
        </div>

        <?php
    endwhile;
    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode('custom_homepage_slides', 'custom_homepage_slides_shortcode');
