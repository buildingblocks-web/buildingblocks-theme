
<?php 
    add_action( 'acf/save_post', 'buildingBlocks_handle_acf_save_post', 20 );

    function buildingBlocks_generate_layout_content( $id ) {
        $layouts_data = [];
        global $buildingBlocks_collected_blocks;

        $page_layouts = get_field('page_layouts', $id) ?: [];

        foreach ( $page_layouts as $row_index => $row ) {
            $layout = $row['acf_fc_layout'];
            $buildingBlocks_collected_blocks = [];
            $row_data = $row;

            ob_start();
            include THEME_DIR . "/template-parts/layouts/{$layout}.php";
            $html = ob_get_clean();

            $layout_css_file = THEME_DIR . "/assets/src/template-parts/layouts/{$layout}.css";
            $layout_css = file_exists( $layout_css_file ) ? file_get_contents( $layout_css_file ) : '';

            $js_file = THEME_DIR . "/assets/js/template-parts/layouts/{$layout}.js";
            $js = file_exists( $js_file ) ? file_get_contents( $js_file ) : '';

            $layouts_data[] = [
                'layout'     => $layout,
                'index'      => $row_index,
                'html'       => $html,
                'layout_css' => $layout_css,
                'block_css'  => $buildingBlocks_collected_blocks,
                'js'         => $js,
            ];
        }

        return $layouts_data;
    }


    function buildingBlocks_save_static_page( $post_id ) {
        if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) return;
        if ( wp_is_post_revision( $post_id ) ) return;

        $template = get_page_template_slug( $post_id );
        if ( $template !== 'page-builder.php' ) return;

        $layouts = buildingBlocks_generate_layout_content( $post_id );
        if ( empty( $layouts ) ) return;

        buildingBlocks_delete_all_layout_meta($post_id, $layouts);

        $layout_css_map = [];
        $block_css_map  = [];

        foreach ( $layouts as $data ) {
            $layout = $data['layout'];

            if ( ! isset( $layout_css_map[ $layout ] ) && ! empty( $data['layout_css'] ) ) {
                $layout_css_map[ $layout ] = $data['layout_css'];
            }

            if ( ! empty( $data['block_css'] ) && is_array( $data['block_css'] ) ) {
                foreach ( $data['block_css'] as $block_name => $css ) {
                    if ( ! isset( $block_css_map[ $block_name ] ) ) {
                        $block_css_map[ $block_name ] = $css;
                    }
                }
            }

            update_post_meta( $post_id, "_bb_layout_html_{$data['index']}", wp_kses_post( $data['html'] ) );
            update_post_meta( $post_id, "_bb_layout_js_{$layout}", $data['js'] );
        }

        foreach ( $layout_css_map as $layout => $css ) {
            update_post_meta( $post_id, "_bb_layout_css_{$layout}", $css );
        }

        foreach ( $block_css_map as $block => $css ) {
            update_post_meta( $post_id, "_bb_layout_css_{$block}", $css );
        }
    }

    function buildingBlocks_save_static_options( $option_page_id ) {
        $template_map = [
            'header'     => 'template-parts/header.php',
            'header-alt' => 'template-parts/header-alt.php',
            'footer'     => 'template-parts/footer.php',
            'footer-alt' => 'template-parts/footer-alt.php',
        ];

        $matched_template = '';
        foreach ( $template_map as $key => $template_path ) {
            if ( str_contains( $option_page_id, $key ) ) {
                $matched_template = $template_path;
                break;
            }
        }
        if ( ! $matched_template ) return;

        global $buildingBlocks_collected_css;
        $buildingBlocks_collected_css = '';
        $selected_header_slug = $option_page_id;
        $selected_footer_slug = $option_page_id;

        ob_start();
        include THEME_DIR . "/{$matched_template}";
        $html = ob_get_clean();

        update_option("_bb_option_html_{$option_page_id}", $html);

        $template_css_file = THEME_DIR . "/assets/src/" . preg_replace('/\.php$/', '.css', $matched_template);
        $template_css = file_get_contents( $template_css_file );
        $all_css = $template_css . $buildingBlocks_collected_css;

        $template_js_file = THEME_DIR . "/assets/js/" . preg_replace('/\.php$/', '.js', $matched_template);
        if ( file_exists( $template_js_file ) ) {
            $all_js = file_get_contents( $template_js_file );
            update_option( "_bb_option_js_{$option_page_id}", $all_js );
        }

        update_option( "_bb_option_css_{$option_page_id}", $all_css );
    }


    function buildingBlocks_handle_acf_save_post( $post_id ) {
        if ( is_numeric( $post_id ) ) {
            buildingBlocks_save_static_page( $post_id );
        } else {
            buildingBlocks_save_static_options( $post_id );
        }
    }

    function buildingBlocks_get_option_assets() {
        $header_type = get_field( 'selected_header', 'option' );
        $footer_type = get_field( 'selected_footer', 'option' );

        $css = '';
        $js  = '';

        if ( $header_type ) {
            $header_css = get_option( "_bb_option_css_{$header_type}" );
            $header_js  = get_option( "_bb_option_js_{$header_type}" );

            if ( ! empty( $header_css ) ) {
                $css .= "\n/* {$header_type} */\n" . $header_css;
            }
            if ( ! empty( $header_js ) ) {
                $js .= "\n/* {$header_type} */\n" . $header_js;
            }
        }

        if ( $footer_type ) {
            $footer_css = get_option( "_bb_option_css_{$footer_type}" );
            $footer_js  = get_option( "_bb_option_js_{$footer_type}" );

            if ( ! empty( $footer_css ) ) {
                $css .= "\n/* {$footer_type} */\n" . $footer_css;
            }
            if ( ! empty( $footer_js ) ) {
                $js .= "\n/* {$footer_type} */\n" . $footer_js;
            }
        }

        return [
            'css' => $css,
            'js'  => $js,
        ];
    }

    function buildingBlocks_get_page_layout_assets( $post_id = null ) {
        if ( ! $post_id ) {
            return [ 'css' => '', 'js' => '' ];
        }

        $assets = buildingBlocks_get_layout_assets_meta( $post_id );
        $css = '';
        $js  = '';

        foreach ( $assets['css'] as $layout => $content ) {
            $css .= "\n/* layout: {$layout} */\n" . $content;
        }

        foreach ( $assets['js'] as $layout => $content ) {
            $js .= "\n/* layout: {$layout} */\n" . $content;
        }

        return [
            'css' => $css,
            'js'  => $js,
        ];
    }

    function buildingBlocks_get_layout_assets_meta( $post_id ) {
        global $wpdb;

        $like_pattern = $wpdb->esc_like( '_bb_layout_' ) . '%';
        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key LIKE %s",
                $post_id,
                $like_pattern
            )
        );

        $assets = [
            'css' => [],
            'js'  => [],
        ];

        foreach ( $results as $row ) {
            if ( str_starts_with( $row->meta_key, '_bb_layout_css_' ) ) {
                $layout = str_replace( '_bb_layout_css_', '', $row->meta_key );
                $assets['css'][ $layout ] = $row->meta_value;
            } elseif ( str_starts_with( $row->meta_key, '_bb_layout_js_' ) ) {
                $layout = str_replace( '_bb_layout_js_', '', $row->meta_key );
                $assets['js'][ $layout ] = $row->meta_value;
            }
        }

        return $assets;
    }

    function buildingBlocks_get_layout_html( $post_id = null ) {
        if ( ! $post_id ) {
            $post_id = get_the_ID();
        }
        if ( ! $post_id ) return '';

        $html = '';

        $all_meta = get_post_meta( $post_id );
        foreach ( $all_meta as $key => $value ) {
            if ( strpos( $key, '_bb_layout_html_' ) === 0 ) {
                $html .= "\n<!-- layout: {$key} -->\n" . wp_kses_post( $value[0] );
            }
        }

        return $html;
    }

    function buildingBlocks_get_option_html( $option_slug ) {
        if ( ! $option_slug ) return '';

        $option_key = "_bb_option_html_{$option_slug}";
        $html = get_option( $option_key, '' );

        return wp_kses_post( $html );
    }

    function buildingBlocks_get_selected_option_html() {
        $header_slug = get_field('selected_header', 'option');
        $footer_slug = get_field('selected_footer', 'option');

        return [
            'header' => buildingBlocks_get_option_html( $header_slug ),
            'footer' => buildingBlocks_get_option_html( $footer_slug ),
        ];
    }






