<?php

add_action('init', function () {
    register_post_type('header-message', array(
        'labels' => array(
            'name' => 'Header messages',
            'singular_name' => 'Header message',
            'menu_name' => 'Header messages',
            'all_items' => 'All Header messages',
            'edit_item' => 'Edit Header message',
            'view_item' => 'View Header message',
            'add_new_item' => 'Add Header message',
            'add_new' => 'Add New',
        ),
        'public' => true,
        'show_in_rest' => true,  // keeps Gutenberg working
        'menu_icon' => 'dashicons-info-outline',
        'supports' => array('title', 'editor', 'thumbnail'),
    ));
});

// Add meta box
add_action('add_meta_boxes', function () {
    add_meta_box(
        'header_message_settings',
        'Header Message Settings',
        function ($post) {
            $value = get_post_meta($post->ID, '_show_in_header', true);

            wp_nonce_field('header_message_nonce_action', 'header_message_nonce');
            ?>
    <label>
        <input type="radio" name="show_in_header" value="Show" <?php checked($value, 'Show'); ?>>
        Show
    </label><br>
    <label>
        <input type="radio" name="show_in_header" value="Hide" <?php checked($value === 'Hide' || empty($value), true); ?>>
        Hide
    </label>
    <?php
        },
        'header-message',
        'side'
    );
});

add_action('save_post', function ($post_id) {
    // Bail on autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check nonce
    if (!isset($_POST['header_message_nonce']) ||
            !wp_verify_nonce($_POST['header_message_nonce'], 'header_message_nonce_action')) {
        return;
    }

    // Check post type
    if (get_post_type($post_id) !== 'header-message') {
        return;
    }

    // Check capability
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['show_in_header'])) {
        update_post_meta(
            $post_id,
            '_show_in_header',
            sanitize_text_field($_POST['show_in_header'])
        );
    }
});

function header_messages_shortcode()
{
    ob_start();

    $args = array(
        'post_type' => 'header-message',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_query' => array(
            array(
                'key' => '_show_in_header',
                'value' => 'Show',
            ),
        ),
    );

    $query = new WP_Query($args);

    $has_output = false;
    if ($query->have_posts()) {
        echo '<div class="header-messages" id="header-messages-container">';
        echo '<button type="button" class="header-messages-close" id="header-messages-close">&times;</button>';
        while ($query->have_posts()) {
            $query->the_post();
            echo '<div class="header-message-item">';
            the_content();
            echo '</div>';
            $has_output = true;
        }
        echo '</div>';
        echo '<script>
        (function() {
            var container = document.getElementById("header-messages-container");
            var closeBtn = document.getElementById("header-messages-close");
            if (sessionStorage.getItem("headerMessagesClosed")) {
                if (container) container.style.display = "none";
            }
            if (closeBtn) {
                closeBtn.addEventListener("click", function() {
                    if (container) container.style.display = "none";
                    sessionStorage.setItem("headerMessagesClosed", "1");
                });
            }
        })();
        </script>';
    }

    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode('header_messages', 'header_messages_shortcode');

// The core Shortcode block runs wpautop() over its content, which wraps the
// inline close <button> in stray <p> tags. Render this shortcode's block raw.
add_filter('pre_render_block', function ($pre_render, $parsed_block) {
    if (
        ($parsed_block['blockName'] ?? '') === 'core/shortcode' &&
        (str_contains($parsed_block['innerHTML'], '[header_messages]') ||
            str_contains($parsed_block['innerHTML'], 'header-messages-container'))
    ) {
        return do_shortcode($parsed_block['innerHTML']);
    }
    return $pre_render;
}, 10, 2);
