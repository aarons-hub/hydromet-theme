<?php

/**
 * Title: Header logo
 * Slug: custom-theme/header-logo
 * Inserter: no
 */
?>
<!-- wp:image {"lightbox":{"enabled":false},"sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_theme_file_uri('images/hydromet-logo.svg')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"/></a></figure>
<!-- /wp:image -->
