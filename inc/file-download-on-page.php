<?php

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
                'key' => 'field_link_one',
                'label' => 'Link one',
                'name' => 'link_one',
                'type' => 'file',
                'return_format' => 'array',
            ],
            [
                'key' => 'field_link_two',
                'label' => 'Link two',
                'name' => 'link_two',
                'type' => 'file',
                'return_format' => 'array',
            ],
            [
                'key' => 'field_link_three',
                'label' => 'Link three',
                'name' => 'link_three',
                'type' => 'file',
                'return_format' => 'array',
            ],
            [
                'key' => 'field_link_four',
                'label' => 'Link four',
                'name' => 'link_four',
                'type' => 'file',
                'return_format' => 'array',
            ],
            [
                'key' => 'field_link_five',
                'label' => 'Link five',
                'name' => 'link_five',
                'type' => 'file',
                'return_format' => 'array',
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

// Shortcode: [grouped_scf_file_links]
function grouped_scf_file_links_shortcode($atts)
{
    $atts = shortcode_atts([
        'link' => 'link_one',
    ], $atts, 'grouped_scf_file_links');

    $links = [
        'link_one',
        'link_two',
        'link_three',
        'link_four',
        'link_five',
    ];

    if (!in_array($atts['link'], $links, true)) {
        return '';
    }

    $items = [];

    foreach ($links as $link) {
        $field_value = get_field($link);

        if (!empty($field_value) && is_array($field_value)) {
            $file_url = $field_value['url'] ?? '';
            $file_title = $field_value['title'] ?? '';

            if ($file_url && $file_title) {
                $items[] = [
                    'url' => $file_url,
                    'title' => $file_title,
                ];
            }
        }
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
