<?php

/**
 * Page downloads.
 *
 * Uses a Secure Custom Fields repeater ("downloads"). Pages saved with the
 * older five fixed fields (link_one … link_five) still work: their files are
 * loaded into the repeater on the fly, and the old meta is removed the next
 * time the page is saved.
 */

// Legacy single-file fields, in display order.
const HYDROMET_LEGACY_DOWNLOAD_FIELDS = [
    'link_one',
    'link_two',
    'link_three',
    'link_four',
    'link_five',
];

// ACF Field Group: Downloads
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_downloads',
        'title' => 'Downloads',
        'fields' => [
            [
                'key' => 'field_downloads',
                'label' => 'Downloads',
                'name' => 'downloads',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => 'Add download',
                'min' => 0,
                'max' => 0,
                'sub_fields' => [
                    [
                        'key' => 'field_downloads_file',
                        'label' => 'File',
                        'name' => 'file',
                        'type' => 'file',
                        'return_format' => 'array',
                        'required' => 1,
                    ],
                    [
                        'key' => 'field_downloads_label',
                        'label' => 'Link text',
                        'name' => 'label',
                        'type' => 'text',
                        'instructions' => 'Optional. Defaults to the file title.',
                    ],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-with-left-nav',
                ],
            ],
            [
                [
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-landing',
                ],
            ],
        ],
        'position' => 'normal',
        'active' => true,
        'show_in_rest' => 1,
    ]);
});

/**
 * Attachment IDs saved by the legacy link_one … link_five fields.
 */
function hydromet_legacy_download_ids($post_id)
{
    if (!is_numeric($post_id)) {
        return [];
    }

    $ids = [];

    foreach (HYDROMET_LEGACY_DOWNLOAD_FIELDS as $name) {
        $id = (int) get_post_meta((int) $post_id, $name, true);

        if ($id > 0 && get_post($id)) {
            $ids[] = $id;
        }
    }

    return $ids;
}

/**
 * Backward compatibility: if the repeater is empty but the page has legacy
 * files, return them as repeater rows. This covers both the front end and the
 * editor, so editors see the old files in the new repeater.
 */
add_filter('acf/load_value/key=field_downloads', function ($value, $post_id) {
    if (!empty($value)) {
        return $value;
    }

    $rows = [];

    foreach (hydromet_legacy_download_ids($post_id) as $id) {
        $rows[] = [
            'field_downloads_file' => $id,
            'field_downloads_label' => '',
        ];
    }

    return $rows ?: $value;
}, 20, 2);

/**
 * Once a page is saved with the repeater, drop the legacy meta so deleted
 * rows don't come back from the old fields.
 */
add_action('acf/save_post', function ($post_id) {
    if (!is_numeric($post_id) || !isset($_POST['acf']['field_downloads'])) {
        return;
    }

    foreach (HYDROMET_LEGACY_DOWNLOAD_FIELDS as $name) {
        delete_post_meta((int) $post_id, $name);
        delete_post_meta((int) $post_id, '_' . $name);
    }
}, 20);

// Shortcode: [grouped_scf_file_links]
function grouped_scf_file_links_shortcode($atts)
{
    // "link" is no longer used but still accepted, so existing shortcodes
    // like [grouped_scf_file_links link="link_one"] keep working.
    shortcode_atts([
        'link' => '',
    ], $atts, 'grouped_scf_file_links');

    if (!function_exists('get_field')) {
        return '';
    }

    $rows = get_field('downloads');

    if (empty($rows) || !is_array($rows)) {
        return '';
    }

    $items = [];

    foreach ($rows as $row) {
        $file = $row['file'] ?? null;

        if (empty($file) || !is_array($file) || empty($file['url'])) {
            continue;
        }

        $title = trim((string) ($row['label'] ?? '')) ?: ($file['title'] ?? '');

        if ($title === '') {
            continue;
        }

        $items[] = [
            'url' => $file['url'],
            'title' => $title,
        ];
    }

    if (empty($items)) {
        return '';
    }

    ob_start();
    ?>

    <h3 class="downloads">Downloads</h3>

    <ul class="downloads-list">
        <?php foreach ($items as $item): ?>
            <li>
                <a href="<?php echo esc_url($item['url']); ?>" target="_blank" rel="noopener noreferrer">
                    <?php echo esc_html($item['title']); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <?php

    return ob_get_clean();
}

add_shortcode('grouped_scf_file_links', 'grouped_scf_file_links_shortcode');
