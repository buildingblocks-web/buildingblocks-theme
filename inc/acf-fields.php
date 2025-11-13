<?php 
    add_action( 'acf/init', 'register_reusable_blocks_group' );
    add_filter('acf/load_field', 'buildingBlocks_set_default_acf_values');
    add_filter('acf/load_field/key=field_preview', 'bb_populate_page_layout_preview');
    add_filter('acf/load_field/key=field_layout_hero_background_color', 'bb_populate_background_color_choices');
    add_filter('acf/update_value/type=wysiwyg', 'my_acf_single_line_save', 10, 3);
    add_action('acf/init', 'register_theme_settings_acf_fields');
    add_action( 'acf/init', 'register_custom_layout_styles' );


    function build_text_style_fields( $prefix = '' ) {
        $fields = array(
            array(
                'key'   => 'field_' . $prefix . 'accordion_start',
                'label' => 'Custom Styles',
                'name'  => '',
                'type'  => 'accordion',
                'open'  => 0,
            ),
            array(
                'key'   => 'field_' . $prefix . 'font_color',
                'label' => 'Font Color',
                'name'  => 'font_color',
                'type'  => 'color_picker',
                'wrapper' => array( 'width' => 25 ),
            ),
            array(
                'key'   => 'field_' . $prefix . 'font_size',
                'label' => 'Font Size (px)',
                'name'  => 'font_size',
                'type'  => 'number',
                'wrapper' => array( 'width' => 25 ),
            ),
             array(
                'key'   => 'field_' . $prefix . 'background_color',
                'label' => 'Background Color',
                'name'  => 'background_color',
                'type'  => 'color_picker',
                'wrapper' => array( 'width' => 25 ),
            ),
            array(
                'key'   => 'field_' . $prefix . 'alignment',
                'label' => 'Alignment',
                'name'  => 'alignment',
                'type'  => 'select',
                'choices' => array(
                    ''       => '— Select —',
                    'left'   => 'Left',
                    'center' => 'Center',
                    'right'  => 'Right',
                ),
                'wrapper' => array( 'width' => 25 ),
            ),
            array(
                'key'   => 'field_' . $prefix . 'padding',
                'label' => 'Padding',
                'name'  => 'padding',
                'type'  => 'select',
                'choices' => array(
                    'none'   => 'None',
                    'small'  => 'Small',
                    'medium' => 'Medium',
                    'large'  => 'Large',
                ),
                'wrapper' => array( 'width' => 25 ),
            ),
            array(
                'key'   => 'field_' . $prefix . 'responsive_toggle',
                'label' => 'Enable Responsive Styles?',
                'name'  => 'enable_responsive',
                'type'  => 'true_false',
                'ui'    => 1,
                'default_value' => 0,
            ),
            array(
                'key'   => 'field_' . $prefix . 'accordion_end',
                'label' => '',
                'name'  => '',
                'type'  => 'accordion',
                'endpoint' => 1,
            ),
        );

        $sizes = array(
            'large'  => 'Large Screen',
            'medium' => 'Medium Screen',
            'small'  => 'Small Screen',
        );

        foreach ( $sizes as $size_key => $size_label ) {
            $fields = array_merge(
                $fields,
                array(
                    array(
                        'key'   => 'field_' . $prefix . $size_key . '_accordion_start',
                        'label' => $size_label . ' Styles',
                        'name'  => '',
                        'type'  => 'accordion',
                        'open'  => 0,
                        'conditional_logic' => array(
                            array(
                                array(
                                    'field'    => 'field_' . $prefix . 'responsive_toggle',
                                    'operator' => '==',
                                    'value'    => 1,
                                ),
                            ),
                        ),
                    ),
                    array(
                        'key'   => 'field_' . $prefix . $size_key . '_font_color',
                        'label' => 'Font Color',
                        'name'  => $size_key . '_font_color',
                        'type'  => 'color_picker',
                        'wrapper' => array( 'width' => 25 ),
                        'conditional_logic' => array(
                            array(
                                array(
                                    'field'    => 'field_' . $prefix . 'responsive_toggle',
                                    'operator' => '==',
                                    'value'    => 1,
                                ),
                            ),
                        ),
                    ),
                    array(
                        'key'   => 'field_' . $prefix . $size_key . '_font_size',
                        'label' => 'Font Size (px)',
                        'name'  => $size_key . '_font_size',
                        'type'  => 'number',
                        'wrapper' => array( 'width' => 25 ),
                        'conditional_logic' => array(
                            array(
                                array(
                                    'field'    => 'field_' . $prefix . 'responsive_toggle',
                                    'operator' => '==',
                                    'value'    => 1,
                                ),
                            ),
                        ),
                    ),
                    array(
                        'key'   => 'field_' . $prefix . $size_key . '_alignment',
                        'label' => 'Alignment',
                        'name'  => $size_key . '_alignment',
                        'type'  => 'select',
                        'choices' => array(
                            'left'   => 'Left',
                            'center' => 'Center',
                            'right'  => 'Right',
                        ),
                        'wrapper' => array( 'width' => 25 ),
                        'conditional_logic' => array(
                            array(
                                array(
                                    'field'    => 'field_' . $prefix . 'responsive_toggle',
                                    'operator' => '==',
                                    'value'    => 1,
                                ),
                            ),
                        ),
                    ),
                    array(
                        'key'   => 'field_' . $prefix . $size_key . '_padding',
                        'label' => 'Padding',
                        'name'  => $size_key . '_padding',
                        'type'  => 'select',
                        'choices' => array(
                            'none'   => 'None',
                            'small'  => 'Small',
                            'medium' => 'Medium',
                            'large'  => 'Large',
                        ),
                        'wrapper' => array( 'width' => 25 ),
                        'conditional_logic' => array(
                            array(
                                array(
                                    'field'    => 'field_' . $prefix . 'responsive_toggle',
                                    'operator' => '==',
                                    'value'    => 1,
                                ),
                            ),
                        ),
                    ),
                    array(
                        'key'   => 'field_' . $prefix . $size_key . '_accordion_end',
                        'label' => '',
                        'name'  => '',
                        'type'  => 'accordion',
                        'endpoint' => 1,
                        'conditional_logic' => array(
                            array(
                                array(
                                    'field'    => 'field_' . $prefix . 'responsive_toggle',
                                    'operator' => '==',
                                    'value'    => 1,
                                ),
                            ),
                        ),
                    ),
                )
            );
        }

        return $fields;
    }

    function register_custom_layout_styles() {
        if( ! function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

        // Columns Layout Styles
        acf_add_local_field_group(array(
            'key' => 'group_columns_layout_styles',
            'title' => 'Columns Layout Styles',
            'fields' => build_columns_layout_style_fields('columns_'),
            'location' => array(), // standalone, assign manually if needed
            'menu_order' => 0,
            'position' => 'acf_after_title',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
            'active' => true,
            'description' => '',
        ));

        acf_add_local_field_group(array(
            'key' => 'group_column_styles',
            'title' => 'Column Styles',
            'fields' => build_column_style_fields('column_'),
            'location' => array(),
            'menu_order' => 0,
            'position' => 'acf_after_title',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
            'active' => true,
            'description' => '',
        ));
    }

    function build_layout_style_fields( $prefix = 'layout_' ) {
        $color_choices = build_color_select_field();

        return array(
            // Background Color
            array(
                'key'           => 'field_' . $prefix . 'background_color',
                'label'         => 'Background Color',
                'name'          => $prefix . 'background_color',
                'type'          => 'radio',
                'choices'       => $color_choices,
                'default_value' => '',
                'wrapper'       => array(
                    'width' => 25,
                    'class' => 'bb-background-color-field',
                ),
            ),

            array(
                'key'   => 'field_' . $prefix . 'margin_accordion',
                'label' => 'Margins',
                'name'  => $prefix . 'margin_accordion',
                'type'  => 'accordion',
                'placement' => 'top',
                'open' => 0,
            ),
            array(
                'key'   => 'field_' . $prefix . 'margin_fields',
                'label' => 'Margin',
                'name'  => $prefix . 'margin_fields',
                'type'  => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_' . $prefix . 'margin_top',
                        'label' => 'Top',
                        'name' => 'top',
                        'type' => 'number',
                        'wrapper' => array( 'width' => 25 ),
                        'prepend' => 'em',
                    ),
                    array(
                        'key' => 'field_' . $prefix . 'margin_right',
                        'label' => 'Right',
                        'name' => 'right',
                        'type' => 'number',
                        'wrapper' => array( 'width' => 25 ),
                        'prepend' => 'em',
                    ),
                    array(
                        'key' => 'field_' . $prefix . 'margin_bottom',
                        'label' => 'Bottom',
                        'name' => 'bottom',
                        'type' => 'number',
                        'wrapper' => array( 'width' => 25 ),
                        'prepend' => 'em',
                    ),
                    array(
                        'key' => 'field_' . $prefix . 'margin_left',
                        'label' => 'Left',
                        'name' => 'left',
                        'type' => 'number',
                        'wrapper' => array( 'width' => 25 ),
                        'prepend' => 'em',
                    ),

                    // Responsive Margins Accordion
                    array(
                        'key' => 'field_' . $prefix . 'margin_responsive_accordion',
                        'label' => 'Responsive Margins',
                        'name' => $prefix . 'margin_responsive_accordion',
                        'type' => 'accordion',
                        'placement' => 'top',
                        'open' => 0,
                    ),
                    array(
                        'key' => 'field_' . $prefix . 'margin_responsive',
                        'label' => 'Margins per Breakpoint',
                        'name' => 'responsive',
                        'type' => 'group',
                        'layout' => 'block',
                        'sub_fields' => array(
                            // Small Screens
                            array(
                                'key' => 'field_' . $prefix . 'margin_sm',
                                'label' => 'Small Screens',
                                'name' => 'sm',
                                'type' => 'group',
                                'layout' => 'block',
                                'sub_fields' => array(
                                    array('key' => 'field_' . $prefix . 'margin_sm_top','label'=>'Top','name'=>'top','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key' => 'field_' . $prefix . 'margin_sm_right','label'=>'Right','name'=>'right','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key' => 'field_' . $prefix . 'margin_sm_bottom','label'=>'Bottom','name'=>'bottom','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key' => 'field_' . $prefix . 'margin_sm_left','label'=>'Left','name'=>'left','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                ),
                            ),
                            // Medium Screens
                            array(
                                'key' => 'field_' . $prefix . 'margin_md',
                                'label' => 'Medium Screens',
                                'name' => 'md',
                                'type' => 'group',
                                'layout' => 'block',
                                'sub_fields' => array(
                                    array('key' => 'field_' . $prefix . 'margin_md_top','label'=>'Top','name'=>'top','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key' => 'field_' . $prefix . 'margin_md_right','label'=>'Right','name'=>'right','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key' => 'field_' . $prefix . 'margin_md_bottom','label'=>'Bottom','name'=>'bottom','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key' => 'field_' . $prefix . 'margin_md_left','label'=>'Left','name'=>'left','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                ),
                            ),
                            // Large Screens
                            array(
                                'key' => 'field_' . $prefix . 'margin_lg',
                                'label' => 'Large Screens',
                                'name' => 'lg',
                                'type' => 'group',
                                'layout' => 'block',
                                'sub_fields' => array(
                                    array('key' => 'field_' . $prefix . 'margin_lg_top','label'=>'Top','name'=>'top','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key' => 'field_' . $prefix . 'margin_lg_right','label'=>'Right','name'=>'right','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key' => 'field_' . $prefix . 'margin_lg_bottom','label'=>'Bottom','name'=>'bottom','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key' => 'field_' . $prefix . 'margin_lg_left','label'=>'Left','name'=>'left','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                ),
                            ),
                        ),
                    ),
                ),
            ),

            // Padding Accordion
            array(
                'key'   => 'field_' . $prefix . 'padding_accordion',
                'label' => 'Padding',
                'name'  => $prefix . 'padding_accordion',
                'type'  => 'accordion',
                'placement' => 'top',
                'open' => 0,
            ),
            array(
                'key'   => 'field_' . $prefix . 'padding_fields',
                'label' => 'Padding',
                'name'  => $prefix . 'padding_fields',
                'type'  => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    // Basic padding fields
                    array('key'=>'field_' . $prefix . 'padding_top','label'=>'Top','name'=>'top','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                    array('key'=>'field_' . $prefix . 'padding_right','label'=>'Right','name'=>'right','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                    array('key'=>'field_' . $prefix . 'padding_bottom','label'=>'Bottom','name'=>'bottom','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                    array('key'=>'field_' . $prefix . 'padding_left','label'=>'Left','name'=>'left','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),

                    // Responsive Padding Accordion
                    array(
                        'key' => 'field_' . $prefix . 'padding_responsive_accordion',
                        'label' => 'Responsive Padding',
                        'name' => $prefix . 'padding_responsive_accordion',
                        'type' => 'accordion',
                        'placement' => 'top',
                        'open' => 0,
                    ),
                    array(
                        'key' => 'field_' . $prefix . 'padding_responsive',
                        'label' => 'Padding per Breakpoint',
                        'name' => 'responsive',
                        'type' => 'group',
                        'layout' => 'block',
                        'sub_fields' => array(
                            // Small Screens
                            array(
                                'key' => 'field_' . $prefix . 'padding_sm',
                                'label' => 'Small Screens',
                                'name' => 'sm',
                                'type' => 'group',
                                'layout' => 'block',
                                'sub_fields' => array(
                                    array('key'=>'field_' . $prefix . 'padding_sm_top','label'=>'Top','name'=>'top','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key'=>'field_' . $prefix . 'padding_sm_right','label'=>'Right','name'=>'right','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key'=>'field_' . $prefix . 'padding_sm_bottom','label'=>'Bottom','name'=>'bottom','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key'=>'field_' . $prefix . 'padding_sm_left','label'=>'Left','name'=>'left','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                ),
                            ),
                            // Medium Screens
                            array(
                                'key' => 'field_' . $prefix . 'padding_md',
                                'label' => 'Medium Screens',
                                'name' => 'md',
                                'type' => 'group',
                                'layout' => 'block',
                                'sub_fields' => array(
                                    array('key'=>'field_' . $prefix . 'padding_md_top','label'=>'Top','name'=>'top','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key'=>'field_' . $prefix . 'padding_md_right','label'=>'Right','name'=>'right','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key'=>'field_' . $prefix . 'padding_md_bottom','label'=>'Bottom','name'=>'bottom','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key'=>'field_' . $prefix . 'padding_md_left','label'=>'Left','name'=>'left','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                ),
                            ),
                            // Large Screens
                            array(
                                'key' => 'field_' . $prefix . 'padding_lg',
                                'label' => 'Large Screens',
                                'name' => 'lg',
                                'type' => 'group',
                                'layout' => 'block',
                                'sub_fields' => array(
                                    array('key'=>'field_' . $prefix . 'padding_lg_top','label'=>'Top','name'=>'top','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key'=>'field_' . $prefix . 'padding_lg_right','label'=>'Right','name'=>'right','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key'=>'field_' . $prefix . 'padding_lg_bottom','label'=>'Bottom','name'=>'bottom','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                    array('key'=>'field_' . $prefix . 'padding_lg_left','label'=>'Left','name'=>'left','type'=>'number','wrapper'=>array('width'=>25),'prepend'=>'em'),
                                ),
                            ),
                        ),
                    ),
                ),
            ),
        );
    }

    function build_columns_layout_style_fields( $prefix = 'columns_' ) {
        $base_fields = array(
            array(
                'key' => 'field_' . $prefix . 'gap',
                'label' => 'Gap Between Columns',
                'name' => $prefix . 'gap',
                'type' => 'number',
                'default_value' => 1,
                'append' => 'em',
                'wrapper' => array( 'width' => 25 ),
            ),
            array(
                'key' => 'field_' . $prefix . 'align_items',
                'label' => 'Vertical Alignment',
                'name' => $prefix . 'align_items',
                'type' => 'select',
                'choices' => array(
                    'flex-start' => 'Top',
                    'center' => 'Center',
                    'flex-end' => 'Bottom',
                    'stretch' => 'Stretch',
                ),
                'default_value' => 'stretch',
                'wrapper' => array( 'width' => 25 ),
            ),
            array(
                'key' => 'field_' . $prefix . 'justify_content',
                'label' => 'Horizontal Alignment',
                'name' => $prefix . 'justify_content',
                'type' => 'select',
                'choices' => array(
                    'flex-start' => 'Align Left',
                    'center' => 'Center',
                    'flex-end' => 'Align Right',
                    'space-between' => 'Space Between',
                    'space-around' => 'Space Around',
                    'space-evenly' => 'Space Evenly',
                ),
                'default_value' => 'flex-start',
                'wrapper' => array( 'width' => 50 ),
            ),
        );

        // Responsive sub-fields
        $responsive_fields = array(
            // Small
            array(
                'key' => 'field_' . $prefix . 'sm',
                'label' => 'Small Screens',
                'name' => 'sm',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_' . $prefix . 'sm_gap',
                        'label' => 'Gap',
                        'name' => 'gap',
                        'type' => 'number',
                        'append' => 'em',
                        'wrapper' => array('width' => 25),
                    ),
                    array(
                        'key' => 'field_' . $prefix . 'sm_align_items',
                        'label' => 'Vertical Align',
                        'name' => 'align_items',
                        'type' => 'select',
                        'choices' => array(
                            'flex-start' => 'Top',
                            'center' => 'Center',
                            'flex-end' => 'Bottom',
                            'stretch' => 'Stretch',
                        ),
                        'wrapper' => array('width' => 25),
                    ),
                    array(
                        'key' => 'field_' . $prefix . 'sm_justify_content',
                        'label' => 'Horizontal Align',
                        'name' => 'justify_content',
                        'type' => 'select',
                        'choices' => array(
                            'flex-start' => 'Align Left',
                            'center' => 'Center',
                            'flex-end' => 'Align Right',
                            'space-between' => 'Space Between',
                            'space-around' => 'Space Around',
                            'space-evenly' => 'Space Evenly',
                        ),
                        'wrapper' => array('width' => 25),
                    ),
                ),
            ),
            // Medium
            array(
                'key' => 'field_' . $prefix . 'md',
                'label' => 'Medium Screens',
                'name' => 'md',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    array('key'=>'field_' . $prefix . 'md_gap','label'=>'Gap','name'=>'gap','type'=>'number','append'=>'em','wrapper'=>array('width'=>25)),
                    array('key'=>'field_' . $prefix . 'md_align_items','label'=>'Vertical Align','name'=>'align_items','type'=>'select','choices'=>array('flex-start'=>'Top','center'=>'Center','flex-end'=>'Bottom','stretch'=>'Stretch'),'wrapper'=>array('width'=>25)),
                    array('key'=>'field_' . $prefix . 'md_justify_content','label'=>'Horizontal Align','name'=>'justify_content','type'=>'select','choices'=>array('flex-start'=>'Align Left','center'=>'Center','flex-end'=>'Align Right','space-between'=>'Space Between','space-around'=>'Space Around','space-evenly'=>'Space Evenly'),'wrapper'=>array('width'=>25)),
                ),
            ),
            // Large
            array(
                'key' => 'field_' . $prefix . 'lg',
                'label' => 'Large Screens',
                'name' => 'lg',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    array('key'=>'field_' . $prefix . 'lg_gap','label'=>'Gap','name'=>'gap','type'=>'number','append'=>'em','wrapper'=>array('width'=>25)),
                    array('key'=>'field_' . $prefix . 'lg_align_items','label'=>'Vertical Align','name'=>'align_items','type'=>'select','choices'=>array('flex-start'=>'Top','center'=>'Center','flex-end'=>'Bottom','stretch'=>'Stretch'),'wrapper'=>array('width'=>25)),
                    array('key'=>'field_' . $prefix . 'lg_justify_content','label'=>'Horizontal Align','name'=>'justify_content','type'=>'select','choices'=>array('flex-start'=>'Align Left','center'=>'Center','flex-end'=>'Align Right','space-between'=>'Space Between','space-around'=>'Space Around','space-evenly'=>'Space Evenly'),'wrapper'=>array('width'=>25)),
                ),
            ),
        );


        return array_merge(
            $base_fields,
            build_accordion_group( $prefix . 'responsive', 'Responsive Settings', $responsive_fields, 'Responsive Settings' )
        );
    }


    function build_column_style_fields( $prefix = 'column_' ) {
        return array(

            // Base Width
            array(
                'key' => 'field_' . $prefix . 'width',
                'label' => 'Column Width (%)',
                'name' => $prefix . 'width',
                'type' => 'number',
                'default_value' => 50,
                'append' => '%',
                'min' => 1,
                'max' => 100,
                'step' => 1,
                'wrapper' => array( 'width' => 33 ),
            ),

            // Alignment
            array(
                'key' => 'field_' . $prefix . 'align_self',
                'label' => 'Vertical Alignment',
                'name' => $prefix . 'align_self',
                'type' => 'select',
                'choices' => array(
                    'auto' => 'Inherit',
                    'flex-start' => 'Top',
                    'center' => 'Center',
                    'flex-end' => 'Bottom',
                    'stretch' => 'Stretch',
                ),
                'default_value' => 'auto',
                'wrapper' => array( 'width' => 33 ),
            ),

            // Background color
            array(
                'key' => 'field_' . $prefix . 'background_color',
                'label' => 'Background Color',
                'name' => $prefix . 'background_color',
                'type' => 'color_picker',
                'default_value' => '',
                'wrapper' => array( 'width' => 33 ),
            ),

            // ---- Responsive Width Accordion ----
            array(
                'key' => 'field_' . $prefix . 'responsive_widths_accordion',
                'label' => 'Responsive Widths',
                'name' => '',
                'type' => 'accordion',
                'open' => 0,
                'multi_expand' => 0,
                'wrapper' => array( 'width' => 100 ),
            ),

            // Small
            array(
                'key' => 'field_' . $prefix . 'width_sm',
                'label' => 'Small Screen Width (%)',
                'name' => $prefix . 'width_sm',
                'type' => 'number',
                'append' => '%',
                'min' => 1,
                'max' => 100,
                'step' => 1,
                'wrapper' => array( 'width' => 25 ),
            ),

            // Medium
            array(
                'key' => 'field_' . $prefix . 'width_md',
                'label' => 'Medium Screen Width (%)',
                'name' => $prefix . 'width_md',
                'type' => 'number',
                'append' => '%',
                'min' => 1,
                'max' => 100,
                'step' => 1,
                'wrapper' => array( 'width' => 25 ),
            ),

            // Large
            array(
                'key' => 'field_' . $prefix . 'width_lg',
                'label' => 'Large Screen Width (%)',
                'name' => $prefix . 'width_lg',
                'type' => 'number',
                'append' => '%',
                'min' => 1,
                'max' => 100,
                'step' => 1,
                'wrapper' => array( 'width' => 25 ),
            ),

            // Accordion end
            array(
                'key' => 'field_' . $prefix . 'responsive_widths_end',
                'label' => '',
                'name' => '',
                'type' => 'accordion',
                'endpoint' => 1,
            ),
        );
    }

    function build_text_style_group( $prefix = '', $label = 'Text Styles' ) {
        return array(
            'key' => 'field_' . $prefix . 'style_group',
            'label' => $label,
            'name' => 'style',
            'type' => 'group',
            'layout' => 'block',
            'sub_fields' => build_text_style_fields( $prefix, $label ),
        );
    }

    function build_accordion_group( $key_prefix, $label, $sub_fields, $accordion_label ) {
        return array(
            array(
                'key' => $key_prefix . '_group',
                'label' => $label,
                'name' => $key_prefix . '_group',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array_merge(
                    array(
                        array(
                            'key' => $key_prefix . '_accordion',
                            'label' => $accordion_label,
                            'type' => 'accordion',
                            'open' => 0,
                            'multi_expand' => 0,
                        )
                    ),
                    $sub_fields,
                    array(
                        array(
                            'key' => $key_prefix . '_endpoint',
                            'label' => '',
                            'type' => 'accordion',
                            'endpoint' => 1,
                        )
                    )
                )
            )
        );
    }


    function register_reusable_blocks_group() {
        if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

        $title_styles    = build_text_style_fields( 'title_' );
        $subtitle_styles = build_text_style_fields( 'subtitle_' );
        $link_styles     = build_text_style_fields( 'link_' );
        $hero_styles     = build_layout_style_fields( 'layout_hero_' );

        $title_fields = array_merge(
            array(
                array(
                    'key' => 'field_title_content',
                    'label' => 'Title',
                    'name' => 'single_line_title',
                    'type' => 'wysiwyg',
                    'default_value' => 'Example Title',
                    'tabs' => 'visual',
                    'toolbar' => 'very_simple',
                    'media_upload' => 0,
                    'delay' => 0,
                    'wrapper' => array(
                        'width' => 100,
                        'class' => 'acf-title-editor single-line-editor',
                    ),
                ),
            ),
            $title_styles
        );

        $subtitle_fields = array_merge(
            array(
                array(
                    'key' => 'field_subtitle_content',
                    'label' => 'Subtitle',
                    'name' => 'content',
                    'type' => 'text',
                    'default_value' => 'Example Subtitle',
                ),
            ),
            $subtitle_styles
        );

        $image_fields = array(
            array(
                'key' => 'field_image_group_image',
                'label' => 'Image',
                'name' => 'image',
                'type' => 'image',
                'return_format' => 'array',
            ),
            array(
                'key' => 'field_image_group_max_width',
                'label' => 'Max Width',
                'name' => 'max_width',
                'type' => 'number',
            ),
            array(
                'key' => 'field_image_group_large',
                'label' => 'Large Screen',
                'name' => 'large_screen',
                'type' => 'group',
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_large_size',
                        'label' => 'Size',
                        'name' => 'size',
                        'type' => 'number',
                        'wrapper' => array('width' => 50),
                    ),
                    array(
                        'key' => 'field_large_breakpoint',
                        'label' => 'Breakpoint Size',
                        'name' => 'breakpoint_size',
                        'type' => 'number',
                        'wrapper' => array('width' => 50),
                    ),
                ),
            ),
            array(
                'key' => 'field_image_group_medium',
                'label' => 'Medium Screen',
                'name' => 'medium_screen',
                'type' => 'group',
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_medium_size',
                        'label' => 'Size',
                        'name' => 'size',
                        'type' => 'number',
                        'wrapper' => array('width' => 50),
                    ),
                    array(
                        'key' => 'field_medium_breakpoint',
                        'label' => 'Breakpoint Size',
                        'name' => 'breakpoint_size',
                        'type' => 'number',
                        'wrapper' => array('width' => 50),
                    ),
                ),
            ),
            array(
                'key' => 'field_image_group_small',
                'label' => 'Small Screen',
                'name' => 'small_screen',
                'type' => 'group',
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_small_size',
                        'label' => 'Size',
                        'name' => 'size',
                        'type' => 'number',
                        'wrapper' => array('width' => 50),
                    ),
                    array(
                        'key' => 'field_small_breakpoint',
                        'label' => 'Breakpoint Size',
                        'name' => 'breakpoint_size',
                        'type' => 'number',
                        'wrapper' => array('width' => 50),
                    ),
                ),
            ),
            array(
                'key' => 'field_image_group_link',
                'label' => 'Image Link',
                'name' => 'link',
                'type' => 'link',
                'return_format' => 'array',
            ),
        );

        $content_fields = array(
            array(
                'key' => 'field_block_content',
                'label' => 'Content',
                'name' => 'content',
                'type' => 'wysiwyg',
                'default_value' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.',
            ),
        );

        // === Links repeater field ===
        $links_field = array(
            'key' => 'field_links',
            'label' => 'Links',
            'name' => 'links',
            'type' => 'repeater',
            'button_label' => 'Add Link',
            'layout' => 'row',
            'sub_fields' => array_merge(
                array(
                    array(
                        'key' => 'field_link_text',
                        'label' => 'Link Text',
                        'name' => 'link_text',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_link_page',
                        'label' => 'Link Page',
                        'name' => 'link_page',
                        'type' => 'page_link',
                        'post_type' => array('page'),
                        'allow_null' => 0,
                        'multiple' => 0,
                    ),
                ),
                $link_styles ?? array() // make sure this is always an array
            ),
        );

        // === Combine all into accordion-ready fields ===
        $fields = array(
            // Preview
            array(
                'key' => 'field_preview',
                'label' => 'Preview',
                'name' => 'preview_placeholder',
                'type' => 'message',
                'message' => '',
                'wrapper' => array( 'class' => 'buildingblocks-preview' ),
            ),

            ...build_accordion_group('layout_styles', 'Styles', $hero_styles, 'Background Color'),
            ...build_accordion_group('title', 'Title', $title_fields, 'Title'),
            ...build_accordion_group('cta_title', 'CTA Title', $title_fields, 'Title'),
            ...build_accordion_group('subtitle', 'Subtitle', $subtitle_fields, 'Subtitle'),
            ...build_accordion_group('image', 'Image', $image_fields, 'Image'),
            ...build_accordion_group('content', 'Content', $content_fields, 'Content'),
            ...build_accordion_group('cta_content', 'CTA Content', $content_fields, 'Content'),
            ...build_accordion_group('links', 'Links / CTAs', array($links_field), 'Links/CTAs'), // pass repeater as array
        );

        acf_add_local_field_group( array(
            'key' => 'group_blocks_reusable_with_accordions',
            'title' => 'Blocks With Accordions',
            'fields' => $fields,
            'location' => array(),
        ));
    }

    function build_contact_fields( $prefix = '' ) {
        return array(
            array(
                'key'   => 'field_' . $prefix . 'contact_group',
                'label' => 'Contact Info',
                'name'  => $prefix . 'contact',
                'type'  => 'group',
                'layout'=> 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_' . $prefix . 'phone',
                        'label' => 'Phone Number',
                        'name' => 'phone',
                        'type' => 'text',
                        'wrapper' => array('width' => 25),
                    ),
                    array(
                        'key' => 'field_' . $prefix . 'email',
                        'label' => 'Email Address',
                        'name' => 'email',
                        'type' => 'email',
                        'wrapper' => array('width' => 25),
                    ),
                    array(
                        'key' => 'field_' . $prefix . 'address',
                        'label' => 'Address',
                        'name' => 'address',
                        'type' => 'textarea',
                        'rows' => 2,
                        'wrapper' => array('width' => 50),
                    ),
                    array(
                        'key' => 'field_' . $prefix . 'contact_styles_group',
                        'label' => '',
                        'name'  => 'styles',
                        'type'  => 'group',
                        'layout'=> 'block',
                        'wrapper' => array('width' => 100),
                        'sub_fields' => build_text_style_fields( $prefix . 'contact_', 'Styles' ),
                    ),
                ),
            ),
        );
    }

    function buildingBlocks_set_default_acf_values($field) {
        if (strpos($field['name'], 'custom_logo') !== false) {
            $logo_id = get_theme_mod('custom_logo');
            if ($logo_id && empty($field['value'])) {
                $field['default_value'] = $logo_id;
            }
        }

        return $field;
    }

    function bb_populate_page_layout_preview($field) {
        $post_id = get_the_ID();
        if (!$post_id) return $field;

        $meta_key = '_buildingBlocks_static_html';
        $html_content = get_post_meta($post_id, $meta_key, true);

        $field['message'] = !empty($html_content)
            ? '<div class="bb-layout-preview">' . $html_content . '</div>'
            : '<p>No preview available yet.</p>';

        return $field;
    }

    function my_acf_single_line_toolbar($toolbars) {
        $toolbars['very_simple'] = [];
        $toolbars['very_simple'][1] = ['bold', 'italic'];
        return $toolbars;
    }

    function my_acf_single_line_settings($settings, $field) {
        if ($field['name'] !== 'single_line_title') return $settings;

        $settings['forced_root_block'] = false;
        $settings['force_br_newlines']  = false;
        $settings['force_p_newlines']   = false;

        $settings['content_style'] = "
            body {
                font-family: Inter, system-ui, sans-serif;
                font-size: 16px;
                font-weight: 400;
            }
            strong, b { font-weight: 700 !important; }
            em, i { font-style: italic !important; }
        ";

        return $settings;
    }

    function my_acf_single_line_save($value, $post_id, $field) {
        if ($field['name'] !== 'single_line_title') return $value;

        return wp_kses($value, [
            'strong' => [],
            'em'     => []
        ]);
    }

    function register_theme_settings_acf_fields() {
        if( !function_exists('acf_add_local_field_group') ) return;

        acf_add_local_field_group(array(
            'key' => 'group_theme_settings',
            'title' => 'Global Theme Settings',
            'fields' => array(

                array(
                    'key' => 'field_color_palette',
                    'label' => 'Color Palette',
                    'name' => 'color_palette',
                    'type' => 'repeater',
                    'button_label' => 'Add Color',
                    'layout' => 'table',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_color_name',
                            'label' => 'Color Name',
                            'name' => 'color_name',
                            'type' => 'text',
                        ),
                        array(
                            'key' => 'field_color_value',
                            'label' => 'Color Value',
                            'name' => 'color_value',
                            'type' => 'color_picker',
                        ),
                    ),
                ),

                array(
                    'key' => 'field_typography_tab',
                    'label' => 'Typography',
                    'type' => 'tab',
                ),

                array(
                    'key' => 'field_typography_styles',
                    'label' => 'Typography Styles',
                    'name' => 'typography_styles',
                    'type' => 'repeater',
                    'button_label' => 'Add Text Style',
                    'layout' => 'block',
                    'collapsed' => 'field_typo_tag',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_typo_tag',
                            'label' => 'Element',
                            'name' => 'tag',
                            'type' => 'select',
                            'choices' => array(
                                'p' => 'Paragraph (p)',
                                'h1' => 'Heading 1 (h1)',
                                'h2' => 'Heading 2 (h2)',
                                'h3' => 'Heading 3 (h3)',
                                'h4' => 'Heading 4 (h4)',
                                'h5' => 'Heading 5 (h5)',
                                'h6' => 'Heading 6 (h6)',
                            ),
                        ),
                        array(
                            'key' => 'field_typo_font_family',
                            'label' => 'Font Family',
                            'name' => 'font_family',
                            'type' => 'select',
                            'choices' => array(
                                'Anton' => 'Anton',
                                'Anton SC' => 'Anton SC',
                                'Work Sans' => 'Work Sans',
                            ),
                            'default_value' => 'Work Sans',
                        ),
                        array(
                            'key' => 'field_typo_font_size',
                            'label' => 'Font Size',
                            'name' => 'font_size',
                            'type' => 'select',
                            'choices' => array(
                                'xs' => 'XS',
                                's'  => 'S',
                                'm'  => 'M',
                                'l'  => 'L',
                                'xl' => 'XL',
                                'xxl'=> 'XXL',
                                'xxxl'=> 'XXXL',
                            ),
                            'default_value' => 'm',
                        ),
                        array(
                            'key' => 'field_typo_font_weight',
                            'label' => 'Font Weight',
                            'name' => 'font_weight',
                            'type' => 'select',
                            'choices' => array(
                                '300' => 'Light',
                                '400' => 'Regular',
                                '500' => 'Medium',
                                '600' => 'Semi-Bold',
                                '700' => 'Bold',
                            ),
                            'default_value' => '400',
                        ),
                        array(
                            'key' => 'field_typo_line_height',
                            'label' => 'Line Height (unitless)',
                            'name' => 'line_height',
                            'type' => 'number',
                            'step' => '0.01',
                            'default_value' => 1.5,
                        ),
                    ),
                ),

                array(
                    'key' => 'field_font_sizes',
                    'label' => 'Font Sizes (em)',
                    'name' => 'font_sizes',
                    'type' => 'group',
                    'sub_fields' => array(
                        array('key' => 'field_font_xs', 'label' => 'XS', 'name' => 'xs', 'type' => 'number', 'step' => '0.01'),
                        array('key' => 'field_font_s',  'label' => 'S',  'name' => 's',  'type' => 'number', 'step' => '0.01'),
                        array('key' => 'field_font_m',  'label' => 'M',  'name' => 'm',  'type' => 'number', 'step' => '0.01'),
                        array('key' => 'field_font_l',  'label' => 'L',  'name' => 'l',  'type' => 'number', 'step' => '0.01'),
                        array('key' => 'field_font_xl', 'label' => 'XL', 'name' => 'xl', 'type' => 'number', 'step' => '0.01'),
                        array('key' => 'field_font_xxl','label' => 'XXL','name' => 'xxl','type' => 'number', 'step' => '0.01'),
                        array('key' => 'field_font_xxxl','label' => 'XXXL','name' => 'xxxl','type' => 'number', 'step' => '0.01'),
                    ),
                ),

                array(
                    'key' => 'field_spacing_scale',
                    'label' => 'Spacing Scale (em)',
                    'name' => 'spacing_scale',
                    'type' => 'group',
                    'sub_fields' => array(
                        array('key' => 'field_space_xs', 'label' => 'XS', 'name' => 'xs', 'type' => 'number', 'step' => '0.01'),
                        array('key' => 'field_space_s',  'label' => 'S',  'name' => 's',  'type' => 'number', 'step' => '0.01'),
                        array('key' => 'field_space_m',  'label' => 'M',  'name' => 'm',  'type' => 'number', 'step' => '0.01'),
                        array('key' => 'field_space_l',  'label' => 'L',  'name' => 'l',  'type' => 'number', 'step' => '0.01'),
                        array('key' => 'field_space_xl', 'label' => 'XL', 'name' => 'xl', 'type' => 'number', 'step' => '0.01'),
                    ),
                ),

            ),
            'location' => array(
                array(
                    array(
                        'param' => 'options_page',
                        'operator' => '==',
                        'value' => 'theme-builder-theme-settings',
                    ),
                ),
            ),
        ));
    }

    function bb_populate_background_color_choices($field) {
        $field['choices'] = build_color_select_field();
        return $field;
    }