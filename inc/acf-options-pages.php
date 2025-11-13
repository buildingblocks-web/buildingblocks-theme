 <?php
    add_filter('acf/load_field/key=field_options-page-flex-content_preview', 'bb_populate_options_preview_field');
    add_action('acf/init', 'theme_builder_global_settings_fields');
    add_action( 'acf/init', 'register_theme_builder_options_pages' );

    options_page_builder_register();

    function options_page_builder_register( $slug = 'options-page-flex-content', $title = 'Options Page Flex Content' ) {
        if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

        acf_add_local_field_group( array(
            'key'    => 'group_' . $slug . '_builder',
            'title'  => $title,
            'fields' => array(
                array(
                    'key'   => 'field_' . $slug . '_preview',
                    'label' => 'Preview',
                    'name'  => 'preview_placeholder',
                    'type'  => 'message',
                    'message' => '',
                    'wrapper' => array(
                        'class' => 'buildingblocks-preview',
                    ),
                ),

                array(
                    'key' => 'field_' . $slug . '_builder_flex',
                    'label' => 'Blocks',
                    'name'  => $slug . '_blocks',
                    'type'  => 'flexible_content',
                    'button_label' => 'Add Block',

                    'layouts' => array(
                        'layout_custom_logo' => array(
                            'key' => 'layout_' . $slug . '_custom_logo',
                            'name' => 'custom_logo',
                            'label' => 'Custom Logo',
                            'display' => 'block',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_' . $slug . '_custom_logo',
                                    'label' => 'Custom Logo',
                                    'name'  => 'custom_logo',
                                    'type'  => 'image',
                                    'return_format' => 'array',
                                    'preview_size' => 'medium',
                                    'default_value' => '',
                                    'wrapper' => array('width' => 100),
                                ),
                                array(
                                    'key' => 'field_' . $slug . '_logo_width',
                                    'label' => 'Logo Width (px)',
                                    'name' => 'logo_width',
                                    'type' => 'number',
                                    'instructions' => 'Optional. Leave blank to use original image width.',
                                    'wrapper' => array('width' => 50),
                                    'min' => 0,
                                ),
                                array(
                                    'key' => 'field_' . $slug . '_logo_height',
                                    'label' => 'Logo Height (px)',
                                    'name' => 'logo_height',
                                    'type' => 'number',
                                    'instructions' => 'Optional. Leave blank to use original image height.',
                                    'wrapper' => array('width' => 50),
                                    'min' => 0,
                                ),
                            ),
                        ),

                        'layout_menu' => array(
                            'key' => 'layout_' . $slug . '_menu',
                            'name' => 'menu_block',
                            'label' => 'Navigation Menu',
                            'display' => 'block',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_' . $slug . '_menu_select',
                                    'label' => 'Select Menu',
                                    'name' => 'menu',
                                    'type' => 'select',
                                    'choices' => get_all_wp_menus_choices(),
                                    'ui' => 1,
                                    'placeholder' => 'Select a menu',
                                ),
                            ),
                        ),

                        'layout_ctas' => array(
                            'key' => 'layout_' . $slug . '_ctas',
                            'name' => 'cta_buttons',
                            'label' => 'CTA Buttons',
                            'display' => 'block',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_' . $slug . 'cta_repeater',
                                    'label' => 'CTA Buttons',
                                    'name' => 'cta_button',
                                    'type' => 'repeater',
                                    'layout' => 'block',
                                    'button_label' => 'Add CTA',
                                    'collapsed' => 'field_' . $slug . 'cta_text',
                                    'sub_fields' => array(
                                        array(
                                            'key'           => 'field_' . $slug . 'cta_text',
                                            'label'         => 'Button Text',
                                            'name'          => 'text',
                                            'type'          => 'text',
                                            'default_value' => 'Example CTA',
                                            'wrapper'       => array('width' => 50),
                                        ),
                                        array(
                                            'key'           => 'field_' . $slug . 'cta_page',
                                            'label'         => 'Button Link',
                                            'name'          => 'url',
                                            'type'          => 'page_link',
                                            'post_type'     => array('page'),
                                            'allow_null'    => 0,
                                            'multiple'      => 0,
                                            'allow_archives'=> 0,
                                            'return_format' => 'url',
                                            'wrapper'       => array('width' => 50),
                                        ),
                                        array(
                                            'key'     => 'field_' . $slug . 'cta_styles_group',
                                            'label'   => '',
                                            'name'    => 'styles',
                                            'type'    => 'group',
                                            'layout'  => 'block',
                                            'wrapper' => array('width' => 100),
                                            'sub_fields' => build_text_style_fields( $slug . 'cta_', 'Button Styles' ),
                                        ),
                                    ),
                                ),
                            ),
                        ),

                        'layout_contact' => array(
                            'key' => 'layout_' . $slug . '_contact',
                            'name' => 'contact_fields',
                            'label' => 'Contact Info',
                            'display' => 'block',
                            'sub_fields' => build_contact_fields( $slug . '_' ),
                        ),
                    ),
                ),
            ),

            'location' => array(
                array(
                    array(
                        'param' => 'options_page',
                        'operator' => '==',
                        'value' => $slug,
                    ),
                ),
            ),
        ));
    }

    function get_all_wp_menus_choices() {
        $menus = wp_get_nav_menus();
        $choices = array();

        if ( ! empty( $menus ) ) {
            foreach ( $menus as $menu ) {
                $choices[ $menu->term_id ] = $menu->name;
            }
        } else {
            $choices['0'] = 'No menus found';
        }

        return $choices;
    }

    function theme_builder_global_settings_fields() {
        if( ! function_exists('acf_add_local_field_group') ) {
            return;
        }

        acf_add_local_field_group(array(
            'key' => 'group_theme_builder_global_settings',
            'title' => 'Theme Builder Settings',
            'fields' => array(
                array(
                    'key' => 'field_selected_header',
                    'label' => 'Select Header',
                    'name' => 'selected_header',
                    'type' => 'select',
                    'choices' => array(
                        'theme-builder-header-default' => 'Header Default',
                        'theme-builder-header-alt'     => 'Header Alt',
                    ),
                    'default_value' => 'theme-builder-header-default',
                    'ui' => 1,
                ),
                array(
                    'key' => 'field_selected_footer',
                    'label' => 'Select Footer',
                    'name' => 'selected_footer',
                    'type' => 'select',
                    'choices' => array(
                        'theme-builder-footer-default' => 'Footer Default',
                    ),
                    'default_value' => 'theme-builder-footer-default',
                    'ui' => 1,
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'options_page',
                        'operator' => '==',
                        'value' => 'theme-builder',
                    ),
                ),
            ),
        ));
    }

    function register_theme_builder_options_pages() {

        if ( ! function_exists( 'acf_add_options_page' ) ) {
            return;
        }

        acf_add_options_page( array(
            'page_title' => 'Theme Builder',
            'menu_title' => 'Theme Builder',
            'menu_slug'  => 'theme-builder',
            'redirect'   => false,
            'position'   => 60,
            'icon_url'   => 'dashicons-layout',
        ) );

        acf_add_options_sub_page(array(
            'page_title'  => 'Theme Settings',
            'menu_title'  => 'Theme Settings',
            'parent_slug' => 'theme-builder',
            'menu_slug'   => 'theme-builder-theme-settings',
            'post_id'     => 'theme-builder-theme-settings',
        ));

        acf_add_options_sub_page( array(
            'page_title'  => 'Header Default',
            'menu_title'  => 'Header Default',
            'parent_slug' => 'theme-builder',
            'menu_slug'   => 'theme-builder-header-default',
            'post_id'   => 'theme-builder-header-default',
        ) );

        acf_add_options_sub_page( array(
            'page_title'  => 'Header Alt',
            'menu_title'  => 'Header Alt',
            'parent_slug' => 'theme-builder',
            'menu_slug'   => 'theme-builder-header-alt',
            'post_id'       => 'theme-builder-header-alt'
        ) );

        acf_add_options_sub_page( array(
            'page_title'  => 'Footer Default',
            'menu_title'  => 'Footer Default',
            'parent_slug' => 'theme-builder',
            'menu_slug'   => 'theme-builder-footer-default',
            'post_id'     => 'theme-builder-footer-default'
        ) );
    }

    function bb_populate_options_preview_field($field) {
        if (!function_exists('get_current_screen')) return $field;

        $screen = get_current_screen();
        if (!$screen || empty($screen->id)) {
            $option_page_id = 'options';
        } else {
            $parts = explode('_page_', $screen->id);
            $option_page_id = $parts[1] ?? 'options';
        }

        $html_content = buildingBlocks_get_option_html( $option_page_id );
        $field['message'] = $field['message'] = '<div id="bb-preview-container">' . $html_content . '</div>' ? : '<p>No preview available yet.</p>';

        return $field;
    }