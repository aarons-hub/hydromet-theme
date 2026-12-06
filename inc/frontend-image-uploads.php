<?php

add_action('admin_menu', function () {
    add_menu_page(
        'Frontend uploaded images',
        'Frontend uploaded images',
        'manage_options',
        'custom-image-library',
        'render_image_library_page',
        'dashicons-format-gallery',
        25
    );
});

// Register media_category taxonomy on attachments.
add_action('init', function () {
    register_taxonomy('media_category', 'attachment', [
        'label' => 'Media Category',
        'public' => false,
        'show_ui' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
    ]);

    if (!term_exists('frontend', 'media_category')) {
        wp_insert_term('frontend', 'media_category');
    }
});

// --- Frontend image upload AJAX handler and helpers ---
add_action('wp_ajax_frontend_upload_image', 'handle_frontend_image_upload');
add_filter('upload_mimes', 'custom_frontend_upload_mimes_filter');

/**
 * Allow only specific image formats for frontend upload.
 * Note: iOS/Safari/Chrome on iPhone will auto-convert HEIC to JPEG before upload.
 * HEIC/HEIF support is for desktop/Mac uploads only.
 */
function custom_frontend_upload_mimes_filter($mimes)
{
    if (!current_user_can('upload_files'))
        return $mimes;
    return array_merge($mimes, custom_frontend_upload_allowed_mimes());
}

function custom_frontend_upload_allowed_mimes()
{
    // Only allow formats that WordPress can handle or that we can convert
    $allowed_mimes = [
        'jpg|jpeg|jpe' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'heic' => 'image/heic',  // For desktop/Mac uploads only
        'heif' => 'image/heif',
    ];
    return apply_filters('custom_frontend_upload_allowed_mimes', $allowed_mimes);
}

function custom_frontend_upload_allowed_extensions()
{
    $extensions = [];
    foreach (array_keys(custom_frontend_upload_allowed_mimes()) as $ext_group) {
        $extensions = array_merge($extensions, explode('|', $ext_group));
    }
    return array_values(array_unique($extensions));
}

/**
 * Detect if an attachment is a true HEIC/HEIF file (not iOS auto-converted JPEG).
 */
function custom_frontend_upload_is_heic_attachment($attachment_id)
{
    $attached_file = get_attached_file($attachment_id);
    $extension = strtolower(pathinfo((string) $attached_file, PATHINFO_EXTENSION));
    $mime_type = (string) get_post_mime_type($attachment_id);
    return in_array($extension, ['heic', 'heif'], true) || in_array($mime_type, ['image/heic', 'image/heif'], true);
}

function custom_frontend_upload_convert_heic_with_magick_cli($source_path, $target_path)
{
    if (!function_exists('exec')) {
        return new WP_Error(
            'heic_cli_unavailable',
            'This server cannot convert HEIC images to JPG automatically. Please upload JPG or PNG instead.'
        );
    }

    $commands = ['magick'];
    if (stripos(PHP_OS_FAMILY, 'Windows') === 0) {
        $commands[] = 'magick.exe';
    }

    foreach ($commands as $command_name) {
        $command = sprintf(
            '%s %s -auto-orient -quality 80 %s 2>&1',
            escapeshellcmd($command_name),
            escapeshellarg($source_path . '[0]'),
            escapeshellarg('jpeg:' . $target_path)
        );

        $output = [];
        $exit_code = 1;
        exec($command, $output, $exit_code);

        if ($exit_code === 0 && file_exists($target_path)) {
            return true;
        }
    }

    return new WP_Error(
        'heic_cli_conversion_failed',
        'This server cannot convert HEIC images to JPG automatically. Please upload JPG or PNG instead.'
    );
}

function custom_frontend_upload_convert_heic_attachment_to_jpeg($attachment_id)
{
    $source_path = get_attached_file($attachment_id);
    if (!$source_path || !file_exists($source_path)) {
        return new WP_Error('heic_source_missing', 'The uploaded HEIC file could not be found for conversion.');
    }

    $pathinfo = pathinfo($source_path);
    $target_filename = wp_unique_filename($pathinfo['dirname'], $pathinfo['filename'] . '.jpg');
    $target_path = trailingslashit($pathinfo['dirname']) . $target_filename;

    if (class_exists('Imagick')) {
        try {
            $imagick = new Imagick();
            $read_formats = array_map('strtoupper', $imagick->queryFormats('HEI*'));
            $write_formats = array_map('strtoupper', $imagick->queryFormats('JPEG'));

            if (!empty($read_formats) && !empty($write_formats)) {
                $imagick->readImage($source_path);
                if (method_exists($imagick, 'setIteratorIndex')) {
                    $imagick->setIteratorIndex(0);
                }
                if (method_exists($imagick, 'autoOrient')) {
                    $imagick->autoOrient();
                }

                $imagick->setImageFormat('jpeg');
                $imagick->setImageCompressionQuality(80);
                $imagick->writeImage($target_path);
                $imagick->clear();
                $imagick->destroy();
            } else {
                $cli_result = custom_frontend_upload_convert_heic_with_magick_cli($source_path, $target_path);
                if (is_wp_error($cli_result)) {
                    return $cli_result;
                }
            }
        } catch (Throwable $throwable) {
            $cli_result = custom_frontend_upload_convert_heic_with_magick_cli($source_path, $target_path);
            if (is_wp_error($cli_result)) {
                return new WP_Error(
                    'heic_conversion_failed',
                    'The uploaded HEIC image could not be converted to JPG on this server.'
                );
            }
        }
    } else {
        $cli_result = custom_frontend_upload_convert_heic_with_magick_cli($source_path, $target_path);
        if (is_wp_error($cli_result)) {
            return $cli_result;
        }
    }

    update_attached_file($attachment_id, $target_path);

    wp_update_post([
        'ID' => $attachment_id,
        'post_mime_type' => 'image/jpeg',
    ]);

    // Temporarily filter image sizes to only allow 800px wide and original
    add_filter('intermediate_image_sizes_advanced', function ($sizes) {
        return [
            'custom-800' => [
                'width' => 800,
                'height' => 9999,
                'crop' => false,
            ]
        ];
    }, 99);

    add_filter('image_size_names_choose', function ($sizes) {
        return array_merge(['custom-800' => '800px Wide'], $sizes);
    }, 99);

    add_image_size('custom-800', 800, 9999, false);

    $metadata = wp_generate_attachment_metadata($attachment_id, $target_path);
    if (is_wp_error($metadata)) {
        @wp_delete_file($target_path);
        return $metadata;
    }

    wp_update_attachment_metadata($attachment_id, $metadata);
    wp_delete_file($source_path);

    // Remove the temporary filters to avoid affecting other uploads
    remove_filter('intermediate_image_sizes_advanced', '__return_false', 99);
    remove_filter('image_size_names_choose', '__return_false', 99);

    return $target_path;
}

function handle_frontend_image_upload()
{
    check_ajax_referer('frontend_upload_nonce', 'nonce');
    if (!current_user_can('upload_files')) {
        wp_send_json_error(['message' => 'You do not have permission to upload files.'], 403);
    }
    if (empty($_FILES['image_file']['name'])) {
        wp_send_json_error(['message' => 'No file received.'], 400);
    }
    $allowed_mimes = custom_frontend_upload_allowed_mimes();
    $allowed_exts = custom_frontend_upload_allowed_extensions();

    // Validate file type
    $checked_filetype = wp_check_filetype_and_ext(
        $_FILES['image_file']['tmp_name'],
        $_FILES['image_file']['name'],
        $allowed_mimes
    );
    if (empty($checked_filetype['type']) || empty($checked_filetype['ext'])) {
        $fallback_filetype = wp_check_filetype($_FILES['image_file']['name'], $allowed_mimes);
        if (!empty($fallback_filetype['type']) && !empty($fallback_filetype['ext'])) {
            $checked_filetype = $fallback_filetype;
        }
    }
    if (empty($checked_filetype['type']) || empty($checked_filetype['ext'])) {
        wp_send_json_error([
            'message' => 'Invalid file format. Allowed formats: ' . implode(', ', $allowed_exts) . '.',
        ], 400);
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    // Upload file using WordPress media handler
    $attachment_id = media_handle_upload('image_file', 0, [], [
        'test_form' => false,
        'test_type' => false,
        'mimes' => $allowed_mimes,
    ]);
    if (is_wp_error($attachment_id)) {
        wp_send_json_error(['message' => $attachment_id->get_error_message()], 400);
    }

    // If the uploaded file is a true HEIC/HEIF (not iOS auto-converted), convert to JPEG
    if (custom_frontend_upload_is_heic_attachment($attachment_id)) {
        $conversion_result = custom_frontend_upload_convert_heic_attachment_to_jpeg($attachment_id);
        if (is_wp_error($conversion_result)) {
            wp_delete_attachment($attachment_id, true);
            wp_send_json_error([
                'message' => $conversion_result->get_error_message() . ' Note: iOS/Safari/Chrome on iPhone will auto-convert HEIC to JPEG before upload. If you see this error, you likely uploaded from a desktop or Mac.',
            ], 400);
        }
    }

    wp_set_object_terms($attachment_id, 'frontend', 'media_category');
    wp_send_json_success([
        'id' => $attachment_id,
        'url' => wp_get_attachment_url($attachment_id),
        'thumb_url' => wp_get_attachment_image_url($attachment_id, 'thumbnail'),
    ]);
}

// Shortcode: [frontend_image_upload]
add_shortcode('frontend_image_upload', 'render_frontend_upload_shortcode');

function render_frontend_upload_shortcode()
{
    if (!is_user_logged_in()) {
        return '<p class="upload-notice">You must be logged in to upload images.</p>';
    }

    if (!current_user_can('upload_files')) {
        return '<p class="upload-notice">You do not have permission to upload images.</p>';
    }

    $nonce = wp_create_nonce('frontend_upload_nonce');
    $ajax_url = admin_url('admin-ajax.php');
    $allowed_mimes = array_values(array_unique(custom_frontend_upload_allowed_mimes()));
    $allowed_exts = custom_frontend_upload_allowed_extensions();
    $file_input_id = wp_unique_id('frontend-upload-input-');

    $upload_script_path = dirname(__DIR__) . '/js/frontend-image-upload.js';
    $upload_script_version = file_exists($upload_script_path) ? filemtime($upload_script_path) : null;
    $upload_script_uri = str_replace(
        wp_normalize_path(WP_CONTENT_DIR),
        content_url(),
        wp_normalize_path($upload_script_path)
    );

    wp_enqueue_script(
        'custom-frontend-image-upload',
        $upload_script_uri,
        [],
        $upload_script_version,
        true
    );

    wp_register_style('custom-frontend-image-upload', false, [], $upload_script_version);
    wp_enqueue_style('custom-frontend-image-upload');
    wp_add_inline_style(
        'custom-frontend-image-upload',
        '.frontend-upload-wrap{max-width:600px;}'
            . '.frontend-upload-drop-zone{border:2px dashed #ccc;padding:40px;text-align:center;cursor:pointer;border-radius:6px;margin-bottom:12px;}'
            . '.frontend-upload-text-desktop{display:block;margin:0;}'
            . '.frontend-upload-text-touch{display:none;margin:0;}'
            . '.frontend-upload-link{color:#0073aa;cursor:pointer;text-decoration:underline;}'
            . '.frontend-upload-input{display:none;}'
            . '.frontend-upload-preview{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:12px;}'
            . '.frontend-upload-status{margin-bottom:8px;min-height:1.4em;}'
            . '.frontend-upload-submit{padding:8px 20px;}'
            . '@media (hover: none) and (pointer: coarse){.frontend-upload-text-desktop{display:none;}.frontend-upload-text-touch{display:block;}}'
    );

    ob_start();
    ?>
    <div class="frontend-upload-wrap">
        <form
            class="js-frontend-upload-form"
            enctype="multipart/form-data"
            data-nonce="<?php echo esc_attr($nonce); ?>"
            data-ajax-url="<?php echo esc_url($ajax_url); ?>"
            data-allowed-mimes="<?php echo esc_attr(implode(',', $allowed_mimes)); ?>"
            data-allowed-exts="<?php echo esc_attr(implode(',', $allowed_exts)); ?>"
        >
            <div class="js-fu-drop-zone frontend-upload-drop-zone">
                <p class="frontend-upload-text-desktop">
                    Drag &amp; drop images here, or
                    <label for="<?php echo esc_attr($file_input_id); ?>" class="frontend-upload-link">browse</label>
                </p>
                <p class="frontend-upload-text-touch">
                    Tap to <label for="<?php echo esc_attr($file_input_id); ?>" class="frontend-upload-link">select images</label>
                </p>
                <input id="<?php echo esc_attr($file_input_id); ?>" class="js-fu-file-input frontend-upload-input" type="file" accept="image/*" multiple>
            </div>

            <div class="js-fu-preview frontend-upload-preview"></div>
            <div class="js-fu-status frontend-upload-status" aria-live="polite"></div>

            <button type="submit" class="js-fu-submit frontend-upload-submit">Upload Images</button>
        </form>
    </div>

    <?php

    return ob_get_clean();
}

// Admin image library page.
function render_image_library_page()
{
    $args = [
        'post_type' => 'attachment',
        'post_mime_type' => 'image',
        'posts_per_page' => -1,
        'tax_query' => [
            [
                'taxonomy' => 'media_category',
                'field' => 'slug',
                'terms' => 'frontend',
            ]
        ],
    ];

    $images = get_posts($args);

    echo '<div class="wrap"><h1>Custom Image Library</h1>';
    echo '<div style="display:flex;flex-wrap:wrap;gap:10px;">';

    foreach ($images as $image) {
        $thumb = wp_get_attachment_image_url($image->ID, 'thumbnail');
        if (!$thumb) {
            continue;
        }

        echo '<div style="width:120px;">';
        echo '<img src="' . esc_url($thumb) . '" style="width:100%;height:auto;" />';
        echo '</div>';
    }

    echo '</div></div>';
}
