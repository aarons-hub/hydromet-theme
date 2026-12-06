<?php

// Register CPT: Front Page Logos
function front_page_logos_post_type()
{
    register_post_type('front-page-logos', [
        'labels' => [
            'name' => __('Front page Logos'),
            'singular_name' => __('Front page Logo'),
        ],
        'public' => true,
        'has_archive' => false,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'front-page-logos'],
        'menu_icon' => 'dashicons-format-gallery',
        'supports' => ['title', 'page-attributes'],
    ]);
}

add_action('init', 'front_page_logos_post_type');

// ACF Field Group: Front Page Logos
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_front_page_logos',
        'title' => 'Front page logos',
        'fields' => [
            [
                'key' => 'field_company_logo',
                'label' => 'Company logo',
                'name' => 'company_logo',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ],
            [
                'key' => 'field_company_url',
                'label' => 'Company url',
                'name' => 'company_url',
                'type' => 'url',
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'front-page-logos',
                ],
            ],
        ],
        'position' => 'acf_after_title',
        'hide_on_screen' => ['the_content', 'excerpt', 'slug'],
        'active' => true,
        'show_in_rest' => 0,
    ]);
});

// Shortcode: [front_page_logos count="30"]
function front_page_logos_shortcode($atts)
{
    $atts = shortcode_atts([
        'count' => 30,
    ], $atts);

    $query = new WP_Query([
        'post_type' => 'front-page-logos',
        'posts_per_page' => intval($atts['count']),
        'post_status' => 'publish',
        'orderby' => 'menu_order',
        'order' => 'ASC',
    ]);

    if (!$query->have_posts()) {
        return '';
    }

    ob_start();
    ?>

    <div class="swiper front-page-logos">
        <div class="swiper-wrapper">

            <?php while ($query->have_posts()):
                $query->the_post(); ?>

                <?php
                $company_logo = get_field('company_logo');
                $company_url = get_field('company_url');

                // Handle ACF image return format
                $logo_url = '';

                if ($company_logo) {
                    if (is_array($company_logo) && !empty($company_logo['url'])) {
                        // ACF array format
                        $logo_url = $company_logo['url'];
                    } elseif (is_numeric($company_logo)) {
                        // Image ID format
                        $logo_url = wp_get_attachment_image_url($company_logo, 'full');
                    } elseif (is_string($company_logo)) {
                        // URL format
                        $logo_url = $company_logo;
                    }
                }

                // Fallback alt text
                $alt = get_the_title() ?: 'Company logo';
                ?>

                <?php if ($logo_url): ?>
                    <div class="swiper-slide">

                        <?php if (!empty($company_url)): ?>
                            <a href="<?php echo esc_url($company_url); ?>" target="_blank" rel="noopener noreferrer">
                        <?php endif; ?>

                            <img
                                src="<?php echo esc_url($logo_url); ?>"
                                alt="<?php echo esc_attr($alt); ?>"
                                loading="lazy"
                                decoding="async"
                            >

                        <?php if (!empty($company_url)): ?>
                            </a>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>

            <?php endwhile; ?>

        </div>

        <?php if ($query->post_count > 1): ?>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        <?php endif; ?>

    </div>

    <?php
    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode('front_page_logos', 'front_page_logos_shortcode');
