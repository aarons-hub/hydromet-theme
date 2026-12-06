<?php

// Register CPT
function front_page_slider_post_type()
{
    register_post_type('front-page-slide', [
        'labels' => [
            'name' => 'Front page slider',
            'singular_name' => 'Front page slide',
        ],
        'has_archive' => true,
        'public' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'front-page-slides'],
        'menu_icon' => 'dashicons-format-gallery',
        'supports' => ['title', 'editor', 'author', 'thumbnail', 'excerpt', 'page-attributes'],
    ]);
}

add_action('init', 'front_page_slider_post_type');

// ACF Field Group (added here)
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_front_page_slider',
        'title' => 'Front page slider fields',
        'fields' => [
            [
                'key' => 'field_slide_url',
                'label' => 'Slide URL',
                'name' => 'slide_url',
                'type' => 'url',
            ],
            [
                'key' => 'field_size_class',
                'label' => 'Size class',
                'name' => 'size_class',
                'type' => 'select',
                'choices' => [
                    'small' => 'Small',
                    'medium' => 'Medium',
                    'large' => 'Large',
                ],
                'default_value' => 'small',
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'front-page-slide',
                ],
            ],
        ],
        'position' => 'side',
        'active' => true,
    ]);
});

// Shortcode
function front_page_slider_shortcode()
{
    $query = new WP_Query([
        'post_type' => 'front-page-slide',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'menu_order',
        'order' => 'ASC',
    ]);

    if (!$query->have_posts()) {
        return '';
    }

    $slides = [];

    while ($query->have_posts()) {
        $query->the_post();

        $image = get_the_post_thumbnail_url(get_the_ID(), 'full');
        if (!$image)
            continue;

        $slides[] = [
            'image' => $image,
            'url' => get_field('slide_url'),
            'title' => get_the_title(),
            'class' => get_field('size_class') ?: 'small',  // fallback
        ];
    }

    wp_reset_postdata();

    ob_start();
    ?>

    <div class="marquee">
        <div class="marquee__track">

            <?php for ($i = 0; $i < 2; $i++): ?>
                <?php foreach ($slides as $slide): ?>

                    <div class="marquee__item <?php echo esc_attr($slide['class']); ?>">

                        <?php if (!empty($slide['url'])): ?>
                            <a href="<?php echo esc_url($slide['url']); ?>">
                        <?php endif; ?>

                        <div class="img-wrap">
                            <img
                                src="<?php echo esc_url($slide['image']); ?>"
                                alt="<?php echo esc_attr($slide['title']); ?>"
                                loading="lazy"
                            >
                        </div>

                        <?php if (!empty($slide['url'])): ?>
                            </a>
                        <?php endif; ?>

                        <h2><?php echo esc_html($slide['title']); ?></h2>

                    </div>

                <?php endforeach; ?>
            <?php endfor; ?>

        </div>
    </div>

    <?php
    return ob_get_clean();
}

add_shortcode('front_page_slider', 'front_page_slider_shortcode');
