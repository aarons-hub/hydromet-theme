<?php

/**
 * PHP file to use when rendering the block type on the server to show on the front end.
 *
 * The following variables are exposed to the file:
 *     $attributes (array): The block attributes.
 *     $content (string): The block default content.
 *     $block (WP_Block): The block instance.
 *
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */
?>
<div <?php echo get_block_wrapper_attributes(array('class' => 'wp-block-theme-blocks-custom-pages-loop')); ?>>
    <?php
    $per_page = $attributes['perPage'] ?? 20;
    $order = $attributes['order'] ?? 'asc';
    $order_by = $attributes['orderBy'] ?? 'menu_order';
    $parent_id = !empty($attributes['parentId']) ? $attributes['parentId'] : get_the_ID();

    $pages = new WP_Query(array(
        'post_type' => 'page',
        'posts_per_page' => $per_page,
        'orderby' => $order_by,
        'order' => $order,
        'post_parent' => $parent_id,
    ));

    if ($pages->have_posts()):
        echo '<ul class="custom-pages-loop">';
        while ($pages->have_posts()):
            $pages->the_post();
            $thumbnail = get_the_post_thumbnail(get_the_ID(), 'full', array('class' => 'custom-pages-loop-thumbnail'));
            $excerpt = trim(get_the_excerpt());
            echo '<li class="loop-item">';
            echo '<a href="' . esc_url(get_permalink()) . '">';
            echo $thumbnail;
            echo '<div class="custom-pages-loop-content">';
            echo '<div class="custom-pages-loop-title">' . esc_html(get_the_title()) . '</div>';
            if (!empty($excerpt)) {
                echo '<div class="custom-pages-loop-excerpt">' . esc_html($excerpt) . '</div>';
            }
            echo '</div>';
            echo '<div class="learn-more">Learn more</div>';
            echo '</a>';
            echo '</li>';
        endwhile;
        echo '</ul>';

        wp_reset_postdata();
    endif;
    ?>
</div>



