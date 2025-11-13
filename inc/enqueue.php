<?php    
    add_action('wp_enqueue_scripts', 'buildingBlock_enqueue_styles');
    add_action('admin_enqueue_scripts', 'bb_admin_assets');
    add_action( 'wp_enqueue_scripts', 'buildingBlocks_enqueue_inline_assets', 20 );
    add_action( 'admin_enqueue_scripts', 'buildingBlocks_enqueue_inline_assets_admin', 20 );
    add_action( 'wp_enqueue_scripts', 'buildingBlocks_enqueue_theme_settings_css', 15 );
    add_action( 'admin_enqueue_scripts', 'buildingBlocks_enqueue_theme_settings_css_admin', 15 );

    function buildingBlock_enqueue_styles() {
        wp_enqueue_style('buildingblocks-style', get_stylesheet_uri());
        wp_enqueue_style(
            'buildingBlock-fonts',
            get_template_directory_uri() . '/assets/src/fonts.css',
            [],
            null
        );
        wp_enqueue_style(
            'bb-global',
            get_template_directory_uri() . '/assets/src/global-styles.css',
            [],
            null
        );
    }

    function bb_admin_assets() {
        wp_enqueue_style('buildingBlock-fonts', get_template_directory_uri() . '/assets/src/fonts.css', [], null);
        wp_enqueue_style('bb-global', get_template_directory_uri() . '/assets/src/global-styles.css', [], null);
        wp_enqueue_style('my-admin-css', get_stylesheet_directory_uri() . '/assets/src/admin-styles.css', [], '1.0');

        wp_enqueue_script('bb-admin-js', get_stylesheet_directory_uri() . '/assets/js/bb-preview.js', [], '1.0', true);
        wp_enqueue_script('bb-color-select-js', get_stylesheet_directory_uri() . '/assets/js/color-select.js', [], '1.0', true);
    }


    function get_theme_settings_css() {
        $colors = get_field('color_palette', 'theme-builder-theme-settings');
        $sizes = get_field('font_sizes', 'theme-builder-theme-settings');
        $spacing = get_field('spacing_scale', 'theme-builder-theme-settings');
        $typography = get_field('typography_styles', 'theme-builder-theme-settings');

        $css = ":root {\n";

        if( $colors ) {
            foreach( $colors as $c ) {
                $name = sanitize_title($c['color_name']);
                $css .= "  --color-{$name}: {$c['color_value']};\n";
            }
        }

        if( $sizes ) {
            foreach( $sizes as $key => $val ) {
                if($val !== '' && is_numeric($val)) $css .= "  --font-size-{$key}: {$val}em;\n";
            }
        }

        if( $spacing ) {
            foreach( $spacing as $key => $val ) {
                if($val !== '' && is_numeric($val)) $css .= "  --space-{$key}: {$val}em;\n";
            }
        }

        $css .= "}\n\n";

        if( $typography ) {
            foreach( $typography as $style ) {
                $tag = $style['tag'];
                $font_family = $style['font_family'];
                $font_weight = $style['font_weight'];
                $size_key = $style['font_size'];
                $line_height = isset($style['line_height']) && is_numeric($style['line_height']) ? $style['line_height'] : 1.5;

                $font_size = isset($sizes[$size_key]) && is_numeric($sizes[$size_key]) ? $sizes[$size_key] . 'em' : '1em';

                $css .= "{$tag} {\n";
                $css .= "  font-family: '{$font_family}', 'Anton', 'Impact', 'Arial Narrow', sans-serif;\n";
                $css .= "  font-weight: {$font_weight};\n";
                $css .= "  font-size: {$font_size};\n";
                $css .= "  line-height: {$line_height};\n";
                $css .= "}\n\n";
            }
        }

        return $css;
    }

    function buildingBlocks_enqueue_inline_assets() {

        if ( is_admin() ) return;

        $page_assets   = buildingBlocks_get_page_layout_assets( get_the_ID() );
        $option_assets = buildingBlocks_get_option_assets();

        $all_css = trim( $option_assets['css'] . "\n" . $page_assets['css'] );
        $all_js  = trim( $option_assets['js']  . "\n" . $page_assets['js'] );

        if ( $all_css === '' && $all_js === '' ) return;

        $css_handle = 'buildingblocks-inline-css';
        wp_register_style( $css_handle, false );
        wp_enqueue_style( $css_handle );

        if ( $all_css !== '' ) {
            wp_add_inline_style( $css_handle, $all_css );
        }

        $js_handle = 'buildingblocks-inline-js';
        wp_register_script( $js_handle, false, [], false, true );
        wp_enqueue_script( $js_handle );

        if ( $all_js !== '' ) {
            wp_add_inline_script( $js_handle, $all_js );
        }

        $globalJS_handle = 'buildingblocks-inline-global-js';
        wp_register_script( $globalJS_handle, false, [], false, true );
        wp_enqueue_script( $globalJS_handle );

        $global_js = getGlobalJs();

        if ( $global_js !== '' ) {
            wp_add_inline_script( $globalJS_handle, $global_js );
        }
    }

    function buildingBlocks_enqueue_inline_assets_admin( $hook ) {
        $screen = get_current_screen();
        if ( ! $screen ) return;

        $post_id = 0;
        if ( isset( $_GET['post'] ) ) {
            $post_id = (int) $_GET['post'];
        }

        $page_assets   = $post_id ? buildingBlocks_get_page_layout_assets( $post_id ) : [ 'css' => '', 'js' => '' ];
        $option_assets = buildingBlocks_get_option_assets();                

        $all_css = trim( $option_assets['css'] . "\n" . $page_assets['css'] );
        $all_js  = trim( $option_assets['js']  . "\n" . $page_assets['js'] );

        if ( $all_css === '' && $all_js === '' ) return;

        $css_handle = 'admin-buildingblocks-inline-css';
        if ( ! wp_style_is( $css_handle, 'registered' ) ) {
            wp_register_style( $css_handle, false );
            wp_enqueue_style( $css_handle );
        } elseif ( ! wp_style_is( $css_handle, 'enqueued' ) ) {
            wp_enqueue_style( $css_handle );
        }

        if ( $all_css !== '' ) {
            wp_add_inline_style( $css_handle, $all_css );
        }

        $js_handle = 'admin-buildingblocks-inline-js';
        if ( ! wp_script_is( $js_handle, 'registered' ) ) {
            wp_register_script( $js_handle, false );
            wp_enqueue_script( $js_handle );
        } elseif ( ! wp_script_is( $js_handle, 'enqueued' ) ) {
            wp_enqueue_script( $js_handle );
        }

        if ( $all_js !== '' ) {
            wp_add_inline_script( $js_handle, $all_js );
        }
    }

    function buildingBlocks_enqueue_theme_settings_css() {
        $css = get_theme_settings_css();
        if ( empty( $css ) ) return;

        $handle = 'buildingblocks-theme-settings';
        wp_register_style( $handle, false );
        wp_enqueue_style( $handle );
        wp_add_inline_style( $handle, $css );
    }

    function buildingBlocks_enqueue_theme_settings_css_admin() {
        $css = get_theme_settings_css();
        if ( empty( $css ) ) return;

        if ( preg_match('/(:root\s*{.*?})/s', $css, $matches) ) {
            $variables = $matches[1];
            $rules = str_replace($variables, '', $css);
        } else {
            $variables = '';
            $rules = $css;
        }

        $scoped_rules = ".buildingblocks-preview {\n{$rules}\n}";

        $final_css = $variables . "\n" . $scoped_rules;

        $handle = 'buildingblocks-theme-settings-admin';
        wp_register_style( $handle, false );
        wp_enqueue_style( $handle );
        wp_add_inline_style( $handle, $final_css );
    }

    function getGlobalJs() {
        $globalJS = '';

        $initJS  = file_get_contents( THEME_DIR . "/assets/js/layout-init.js" );
        $csAnimations = file_get_contents( THEME_DIR . "/assets/js/css-animations.js" );
        
        $globalJS .= $initJS;
        $globalJS .=$csAnimations;

        return $globalJS;
    }




