<?php

function front_page_slider_shortcode()
{
    $args = array(
        'post_type' => 'front-page-slide',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'menu_order',
        'order' => 'ASC',
    );

    $query = new WP_Query($args);

    if (!$query->have_posts()) {
        return '';
    }

    ob_start();
    ?>

    <div class="swiper front-page-swiper">
        <div class="swiper-wrapper">

            <?php
            while ($query->have_posts()):
                $query->the_post();

                $image = get_the_post_thumbnail_url(get_the_ID(), 'full');
                if (!$image)
                    continue;

                $url = get_field('slide_url');
                $size_class = get_field('size_class');
                ?>

                <div class="swiper-slide<?php echo $size_class ? ' ' . esc_attr($size_class) : ''; ?>">

                    <?php if ($url): ?>
                        <a href="<?php echo esc_url($url); ?>">
                    <?php endif; ?>

                        <img src="<?php echo esc_url($image); ?>"
                             alt="<?php echo esc_attr(get_the_title()); ?>"
                             loading="lazy">

                    <?php if ($url): ?>
                        </a>
                    <?php endif; ?>

                </div>

            <?php endwhile; ?>

        </div>
    </div>

    <?php

    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode('front_page_slider', 'front_page_slider_shortcode');
