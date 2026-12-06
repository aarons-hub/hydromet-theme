<?php

add_action('tgmpa_register', 'custom_register_required_plugins');

function custom_register_required_plugins()
{
    /*
     * Array of plugin arrays. Required keys are name and slug.
     * If the source is NOT from the .org repo, then local source is also required.
     */
    $plugins = array(
        array(
            'name' => 'All-in-One WP Migration',
            'slug' => 'all-in-one-wp-migration',
            'required' => false,
        ),
        array(
            'name' => 'Ninja Forms',
            'slug' => 'ninja-forms',
            'required' => false,
        ),
        array(
            'name' => 'Secure Custom Fields',
            'slug' => 'secure-custom-fields',
            'required' => false,
        ),
        array(
            'name' => 'WP Mail SMTP',
            'slug' => 'wp-mail-smtp',
            'required' => false,
        ),
        // array(
        //     'name' => 'Advanced Media Offloader',
        //     'slug' => 'advanced-media-offloader',
        //     'required' => false,
        // ),
        /*array(
          'name'     => 'which template file',
          'slug'     => 'which-template-file', // The slug has to match the extracted folder from the zip.
          'source'   => get_template_directory_uri() . '/bundled-plugins/plugin-file-name.zip',
          'required' => true,
        ),*/
    );

    /*
     * Array of configuration settings.
     */
    $config = array(
        'id' => 'tgmpa',  // Unique ID for hashing notices for multiple instances of TGMPA.
        'default_path' => '',  // Default absolute path to bundled plugins.
        'menu' => 'tgmpa-install-plugins',  // Menu slug.
        'parent_slug' => 'themes.php',  // Parent menu slug.
        'capability' => 'edit_theme_options',  // Capability needed to view plugin install page, should be a capability associated with the parent menu used.
        'has_notices' => true,  // Show admin notices or not.
        'dismissable' => true,  // If false, a user cannot dismiss the nag message.
        'dismiss_msg' => '',  // If 'dismissable' is false, this message will be output at top of nag.
        'is_automatic' => false,  // Automatically activate plugins after installation or not.
        'message' => '',  // Message to output right before the plugins table.

        /*
         * 'strings'      => array(
         *   'page_title'                      => __( 'Install Required Plugins', 'theme-slug' ),
         *   'menu_title'                      => __( 'Install Plugins', 'theme-slug' ),
         *   // <snip>...</snip>
         *   'nag_type'                        => 'updated', // Determines admin notice type - can only be 'updated', 'update-nag' or 'error'.
         * )
         */
    );
    tgmpa($plugins, $config);
}
