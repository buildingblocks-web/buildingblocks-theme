<?php 
    add_action('save_post', 'buildingBlocks_handle_static_build_debug', 20, 3);

    function buildingBlocks_handle_static_build_debug($post_id, $post, $update) {
        if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) return;
        if ($post->post_status !== 'publish') return;

        $header_footerHTML = buildingBlocks_get_selected_option_html();
        $headerHTML = $header_footerHTML['header'] ?? '';
        $footerHTML = $header_footerHTML['footer'] ?? '';
        $pageHTML = buildingBlocks_get_bb_layout_html_combined($post_id);

        $layoutAssets = buildingBlocks_get_static_page_layout_assets($post_id);

        $pageData = [
            'slug' => $post->post_name,
            'title' => $post->post_title,
            'header' => $headerHTML,
            'content' => $pageHTML,
            'footer' => $footerHTML,
            'meta' => [
                'description' => get_post_meta($post_id, '_yoast_wpseo_metadesc', true),
                'keywords' => get_post_meta($post_id, '_yoast_wpseo_focuskw', true),
            ],
            'headScripts' => '',
            'bodyScripts' => '',
            'cssFiles' => $layoutAssets['cssFiles'],
            'jsFiles' => $layoutAssets['jsFiles'],
        ];

        $json = escapeshellarg(json_encode($pageData));

        $nodePath = '/Users/kyle/.nvm/versions/node/v22.14.0/bin/node';
        $scriptPath = ABSPATH . 'static/build-static.js';
        $quotedScriptPath = escapeshellarg($scriptPath);

        $devURL = 'localhost:8888';
        $currentURL = 'localhost:8888/static';

        putenv("DEV_URL=$devURL");
        putenv("CURRENT_URL=$currentURL");

        $cmd = "$nodePath $quotedScriptPath $json 2>&1";

        exec($cmd, $output, $return_var);


        if ($return_var !== 0) {
            error_log("[BB Static Build] Static build FAILED for: " . $post->post_name);
        } else {
            error_log("[BB Static Build] Static build triggered successfully for: " . $post->post_name);
        }
    }

    function buildingBlocks_get_static_page_layout_assets( $post_id = null ) {
        if ( ! $post_id ) {
            return [ 'cssFiles' => [], 'jsFiles' => [] ];
        }

        $assets = buildingBlocks_get_static_layout_assets_meta( $post_id );
        $header_assets = buildingBlocks_get_option_assets();
        $themeCSS = get_theme_settings_css();
        $fonts = get_css_as_string( get_template_directory() . '/assets/src/fonts.css' );
        $global_styles = get_css_as_string( get_template_directory() . '/assets/src/global-styles.css');
        $globalJS = getGlobalJs();

        $cssFiles = [];
        $cssFiles['theme-css'] = [
            'content' => $themeCSS,
            'inline' => true,
        ];

        $cssFiles['fonts'] = [
            'content' => $fonts,
            'inline' => true,
        ];

        $cssFiles['global-styles'] = [
            'content' => $global_styles,
            'inline' => true,
        ];

        $cssFiles['header-footer-css'] = [
            'content' => "/* Header/Footer */\n" . $header_assets['css'],
            'inline' => true,
        ];

        foreach ( $assets['css'] as $layout => $content ) {
            $cssFiles[ $layout ] = [
                'content' => "/* Layout: {$layout} */\n" . $content,
                'inline'  => true,
            ];
        }

        $jsFiles = [];
        $jsFiles[ 'global-js' ] = [
            'content' => "/* GlobalJS */\n" . $globalJS,
            'inline'  => true,
        ];

        $jsFiles[ 'header-footer-js' ] = [
            'content' => "/* Header Footer JS */\n" . $header_assets['js'],
            'inline'  => true,
        ];


        foreach ( $assets['js'] as $layout => $content ) {
            $jsFiles[ $layout ] = [
                'content' => "/* layout: {$layout} */\n" . $content,
                'inline'  => true,
            ];
        }

        return [
            'cssFiles' => $cssFiles,
            'jsFiles'  => $jsFiles,
        ];
    }

    function buildingBlocks_get_static_layout_assets_meta( $post_id ) {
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
