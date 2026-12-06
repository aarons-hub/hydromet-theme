<?php
// Ensure post thumbnails are enabled for the theme
add_theme_support('post-thumbnails');

// Enable excerpts for pages
add_post_type_support('page', 'excerpt');

// Add editor styles support
add_theme_support('editor-styles');
add_editor_style('css/editor-style.css');

// Enable SVG uploads
function allow_svg_uploads($mimes)
{
    if (current_user_can('manage_options')) {
        $mimes['svg'] = 'image/svg+xml';
    }
    return $mimes;
}

add_filter('upload_mimes', 'allow_svg_uploads');

// Disable the block directory in the block editor
function disable_block_directory($settings)
{
    $settings['canInsertBlockDirectoryItems'] = false;
    return $settings;
}

add_filter('block_editor_settings_all', 'disable_block_directory');

require_once get_theme_file_path('/inc/google_analytics.php');
require_once get_theme_file_path('/inc/editing-restrictions.php');
require_once get_theme_file_path('/inc/register-blocks.php');
require_once get_theme_file_path('/inc/class-tgm-plugin-activation.php');
require_once get_theme_file_path('/inc/required-plugins.php');
require_once get_theme_file_path('/inc/enqueue-theme-fonts.php');
require_once get_theme_file_path('/inc/enqueue-theme-css.php');
require_once get_theme_file_path('/inc/enqueue-gsap-scripts.php');
require_once get_theme_file_path('/inc/enqueue-swiper.php');
require_once get_theme_file_path('/inc/enqueue-theme-javascript.php');
require_once get_theme_file_path('/inc/quicklaunch.php');
require_once get_theme_file_path('/inc/mega-menu.php');
require_once get_theme_file_path('/inc/header-footer-items.php');
require_once get_theme_file_path('/inc/leaflet-map.php');
require_once get_theme_file_path('/inc/front-page-slider.php');
require_once get_theme_file_path('/inc/front-page-logos.php');
require_once get_theme_file_path('/inc/landing-page-tiles.php');
require_once get_theme_file_path('/inc/file-download-on-page.php');
require_once get_theme_file_path('/inc/header-messages.php');

?>