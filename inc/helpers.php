<?php
    function bb_get_heading_tag() {
        static $is_first_heading = true;

        if ($is_first_heading) {
            $is_first_heading = false;
            return 'h1';
        }

        return 'h2';
    }

    function bb_get_animation_class($layout_index = 0) {
        $animation_class = '';

        if($layout_index !== 0) {
            $animation_class = 'fade-element';
        }

        return $animation_class;
    }

    function buildingBlocks_collect_template_asset( $layout, $type = 'css', $base_dir = null ) {
        static $collected_assets = [];

        if ( isset( $collected_assets[ $type ][ $layout ] ) ) {
            return '';
        }

        $base_dir = $base_dir ?: ( $type === 'css' 
            ? THEME_DIR . '/assets/src/template-parts/layouts/' 
            : THEME_DIR . '/assets/js/template-parts/layouts/' );

        $file_path = $base_dir . "{$layout}.{$type}";

        $collected_assets[ $type ][ $layout ] = true;

        return file_get_contents( $file_path );
    }

    function buildingBlocks_include_block( $block_name, $args = [], $data_name = '_group' ) {
        static $printed_blocks = [];

        global $buildingBlocks_collected_blocks;

        if ( ! isset( $buildingBlocks_collected_blocks ) ) {
            $buildingBlocks_collected_blocks = [];
        }

        if ( ! in_array( $block_name, $printed_blocks, true ) ) {
            $block_css_file = THEME_DIR . "/assets/src/template-blocks/{$block_name}.css";
            if ( file_exists( $block_css_file ) ) {
                $buildingBlocks_collected_blocks[$block_name] = file_get_contents( $block_css_file );
            }

            $printed_blocks[] = $block_name;
        }

        if ( ! empty( $args ) && is_array( $args ) ) {
            extract( $args );
        }

        $block_php_file = THEME_DIR . "/template-blocks/{$block_name}.php";
        include $block_php_file;
    }


    function buildingBlocks_get_bb_layout_html_combined( $post_id ) {
        global $wpdb;

        $rows_html = $wpdb->get_col( $wpdb->prepare(
            "SELECT meta_value 
            FROM $wpdb->postmeta 
            WHERE post_id = %d 
            AND meta_key LIKE %s",
            $post_id,
            '_bb_layout_html_%'
        ) );

        if ( empty( $rows_html ) ) {
            return '';
        }

        $combined_html = '';

        foreach ( $rows_html as $row_html ) {
            $maybe_unserialized = @unserialize( $row_html );
            if ( $maybe_unserialized !== false ) {
                if ( is_array( $maybe_unserialized ) ) {
                    $combined_html .= implode( '', $maybe_unserialized );
                } else {
                    $combined_html .= $maybe_unserialized;
                }
            } else {
                $combined_html .= $row_html;
            }
        }

        return $combined_html;
    }

    function get_image_data($image, $size = 'large', $max_width = null) {
        if (is_array($image) && isset($image['ID'])) {
            $id = $image['ID'];
            $src_1x = $image['sizes'][$size] ?? $image['url'];
            $src_2x = $image['sizes'][$size] ?? $image['url'];
            $width = $image['width'];
            $height = $image['height'];
            $alt = $image['alt'] ?: $image['title'];
        } elseif (is_numeric($image)) {
            $id = $image;
            $src_1x = wp_get_attachment_image_url($id, $size);
            $src_2x = wp_get_attachment_image_url($id, 'medium_large');
            $meta = wp_get_attachment_metadata($id);
            $width = $meta['width'] ?? 0;
            $height = $meta['height'] ?? 0;
            $alt = get_post_meta($id, '_wp_attachment_image_alt', true) ?: get_the_title($id);
        } else {
            return [];
        }

        if ($max_width && $width > $max_width) {
            $scale = $max_width / $width;
            $width = $max_width;
            $height = round($height * $scale);
        }

        $webp_1x = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $src_1x);
        $webp_2x = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $src_2x);

        return [
            'id' => $id,
            'src_1x' => $src_1x,
            'src_2x' => $src_2x,
            'webp_1x' => $webp_1x,
            'webp_2x' => $webp_2x,
            'width' => $width,
            'height' => $height,
            'alt' => esc_attr($alt),
        ];
    }

    function buildingBlocks_generate_layout_inline_style_variables( $styles, $layout_id, $unit = 'em' ) {
        $inline = '';
        $bg_class = '';

        $group = $styles ?? array();
        if ( isset($group['']) && is_array($group['']) ) {
            $group = $group[''];
        }

        $m  = $group['layout_hero_margin_fields'] ?? array();
        $p  = $group['layout_hero_padding_fields'] ?? array();
        $bg = $group['layout_hero_background_color'] ?? '';

        $append_unit = function( $value, $default = 0 ) use ( $unit ) {
            if ( $value === '' || $value === null ) return $default . $unit;
            if ( is_numeric($value) ) return ((float)$value) . $unit;
            return $value;
        };

        $inline .= "
            --margin-top: " . $append_unit($m['top'] ?? 0) . ";
            --margin-bottom: " . $append_unit($m['bottom'] ?? 0) . ";
            --margin-left: " . $append_unit($m['left'] ?? 'auto') . ";
            --margin-right: " . $append_unit($m['right'] ?? 'auto') . ";
            
            --padding-top: " . $append_unit($p['top'] ?? 3) . ";
            --padding-right: " . $append_unit($p['right'] ?? 0) . ";
            --padding-bottom: " . $append_unit($p['bottom'] ?? 3) . ";
            --padding-left: " . $append_unit($p['left'] ?? 0) . ";
        ";

        if ( $bg ) {
            if ( strpos( $bg, '--' ) === 0 ) {
                $inline .= "background-color: var({$bg});";
                $slug = str_replace('--', '', $bg);
                $bg_class = 'bg-' . sanitize_title( $slug );
            } else {
                $inline .= "background-color: {$bg};";
                $bg_class = 'bg-color-'.$slug; 
            }
        }

        $m_res = $m['responsive'] ?? [];
        $p_res = $p['responsive'] ?? [];
        $breakpoints = ['sm'=>640,'md'=>1024,'lg'=>1440];

        foreach ( $breakpoints as $bp => $max_width ) {
            $res_inline = '';
            $res_inline .= "--margin-top-{$bp}: " . $append_unit($m_res[$bp]['top'] ?? $m['top'] ?? 0) . ";";
            $res_inline .= "--margin-bottom-{$bp}: " . $append_unit($m_res[$bp]['bottom'] ?? $m['bottom'] ?? 0) . ";";
            $res_inline .= "--margin-left-{$bp}: " . $append_unit($m_res[$bp]['left'] ?? $m['left'] ?? 'auto') . ";";
            $res_inline .= "--margin-right-{$bp}: " . $append_unit($m_res[$bp]['right'] ?? $m['right'] ?? 'auto') . ";";

            $res_inline .= "--padding-top-{$bp}: " . $append_unit($p_res[$bp]['top'] ?? $p['top'] ?? 3) . ";";
            $res_inline .= "--padding-bottom-{$bp}: " . $append_unit($p_res[$bp]['bottom'] ?? $p['bottom'] ?? 3) . ";";
            $res_inline .= "--padding-left-{$bp}: " . $append_unit($p_res[$bp]['left'] ?? $p['left'] ?? 0) . ";";
            $res_inline .= "--padding-right-{$bp}: " . $append_unit($p_res[$bp]['right'] ?? $p['right'] ?? 0) . ";";

            if ( $res_inline ) {
                $inline .= "@media (max-width: {$max_width}px) { {$res_inline} }";
            }
        }

        return [
            'inline' => trim($inline),
            'bg_class' => $bg_class,
            'responsive' => ['margin'=>$m_res,'padding'=>$p_res],
        ];
    }

    function buildingBlocks_generate_columns_layout_variables($row_data, $unit = 'em', $total_columns = 1) {
        $gap        = $row_data['columns_gap'] ?? 0;
        $responsive = $row_data['columns_responsive_group'] ?? [];
        $layout_vars = [];

        if ($gap !== null && $gap !== '') {
            $layout_vars['--col-gap'] = $gap . $unit;
        }

        $layout_vars['--col-count'] = $total_columns;
        $layout_vars['--align-items'] = $row_data['columns_align_items'] ?? 'center';
        $layout_vars['--justify-content'] = $row_data['columns_justify_content'] ?? 'flex-start';

        $breakpoints = ['sm','md','lg'];
        foreach ($breakpoints as $bp) {
            $layout_vars["--col-gap-{$bp}"] = $responsive[$bp]['gap'] ?? $layout_vars['--col-gap'] ?? '';
            $layout_vars["--justify-content-{$bp}"] = $responsive[$bp]['justify_content'] ?? $layout_vars['--justify-content'];
            $layout_vars["--align-items-{$bp}"] = $responsive[$bp]['align_items'] ?? $layout_vars['--align-items'];
        }

        $inline_style = '';
        foreach ($layout_vars as $var => $value) {
            if ($value !== '') {
                $inline_style .= "{$var}: {$value}; ";
            }
        }

        return trim($inline_style);
    }

    function buildingBlocks_generate_column_variables($col_index = 0, $unit = 'em', $container_gap = 2, $col = []) {
        $inline_styles = '';
        $classes = [];
        $align = $col['column_align_self'] ?? 'auto';

        $bg = $col['column_background_color'] ?? '';
        if (!empty($bg)) {
            if (strpos($bg, '--') === 0) {
                $inline_styles .= "--col-bg: var({$bg}); ";
            } else {
                $inline_styles .= "--col-bg: {$bg}; ";
            }
        }

        $widths = [
            'default' => $col['column_width'] ?? '',
            'lg'      => $col['column_width_lg'] ?? '',
            'md'      => $col['column_width_md'] ?? '',
            'sm'      => $col['column_width_sm'] ?? '',
        ];

        $resolved = buildingBlocks_resolve_responsive_values($widths);

        foreach ($resolved as $bp => $value) {
            if (!empty($value)) {
                $width_value = rtrim($value, '%');
                $width_str = "{$width_value}%";

                if ($bp === 'default') {
                    $inline_styles .= "--col-width: {$width_str}; ";
                } else {
                    $inline_styles .= "--col-width-{$bp}: {$width_str}; ";
                }

                if ((float)$width_value === 100.0) {
                    $classes[] = "is-full-width-{$bp}";
                }
            }
        }

        return [
            'styles' => trim($inline_styles),
            'classes' => $classes,
        ];
    }

    function buildingBlocks_resolve_responsive_values($values = []) {
        $breakpoints = ['default', 'lg', 'md', 'sm'];
        $resolved = [];
        $last = null;

        foreach ($breakpoints as $bp) {
            if (isset($values[$bp]) && $values[$bp] !== '' && $values[$bp] !== null) {
                $resolved[$bp] = $values[$bp];
                $last = $values[$bp];
            } else {
                $resolved[$bp] = $last;
            }
        }

        return $resolved;
    }

    function build_color_select_field() {
        $colors = get_field('color_palette', 'theme-builder-theme-settings');
        $color_choices = array();

        if ( ! empty( $colors ) && is_array( $colors ) ) {
            foreach ( $colors as $color ) {
                if ( ! empty( $color['color_name'] ) && ! empty( $color['color_value'] ) ) {
                    $slug = sanitize_title( $color['color_name'] );
                    $key = '--color-' . $slug;
                    $label_text = ucfirst( $color['color_name'] );
                    $color_choices[ $key ] = $label_text;
                }
            }
        }

        if ( empty( $color_choices ) ) {
            $color_choices = array(
                '--black' => 'Black',
                '--white' => 'White',
                '--red'   => 'Red',
                '--green' => 'Green',
                '--blue'  => 'Blue',
            );
        }

        return $color_choices;
    }

    function buildingBlocks_delete_all_layout_meta( $post_id, $existing_layouts = [] ) {
        global $wpdb;

        if ( ! is_numeric( $post_id ) ) return;

        // Fetch all layout-related meta keys
        $meta_keys = $wpdb->get_col( $wpdb->prepare(
            "SELECT meta_key FROM {$wpdb->postmeta} 
            WHERE post_id = %d 
            AND meta_key LIKE %s",
            $post_id,
            '_bb_layout_%'
        ));

        foreach ( $meta_keys as $meta_key ) {
            $delete = true;

            foreach ( $existing_layouts as $layout ) {
                $layout_name = $layout['layout'];
                if ( preg_match("/_bb_layout_(css|js)_{$layout_name}$/", $meta_key) ) {
                    $delete = false;
                    break;
                }
            }

            if ( $delete ) {
                delete_post_meta( $post_id, $meta_key );
            }
        }
    }

    function get_css_as_string( $file_path ) {
        if ( ! file_exists( $file_path ) || ! is_readable( $file_path ) ) {
            return false;
        }

        $css = file_get_contents( $file_path );

        return  $css;
    }

    function bb_generate_custom_responsive_images( $image_data, $sizes ) {
        $attachment_id = $image_data['ID'];
        $aspect_ratio  = $image_data['height'] / $image_data['width'];
        $original_url  = $image_data['url'];

        $output = [
            'original'  => $original_url,
            'generated' => []
        ];

        foreach ( $sizes as $label => $screen ) {
            $width  = intval( $screen['size'] );
            $height = intval( $width * $aspect_ratio );

            $target_paths = bb_get_static_target_paths( $original_url, $width, $height );

            if ( file_exists( $target_paths['jpg'] ) && file_exists( $target_paths['webp'] ) ) {
                $output['generated'][ $label ] = [
                    'jpg'  => bb_convert_to_site_url( $target_paths['jpg'] ),
                    'webp' => bb_convert_to_site_url( $target_paths['webp'] ),
                    'width' => $width,
                    'height' => $height,
                    'skipped' => true,
                ];
                continue;
            }

            $file_path = get_attached_file( $attachment_id );
            $resized_path = bb_resize_image_exact( $file_path, $width, $height );

            if ( $resized_path ) {
                $webp_path = bb_create_webp_copy( $resized_path );

                $copied     = bb_copy_to_static_public( $resized_path, $original_url, $width, $height );
                $copied_webp = bb_copy_to_static_public( $webp_path, $original_url, $width, $height, 'webp' );

                $output['generated'][ $label ] = [
                    'jpg'  => $copied,
                    'webp' => $copied_webp,
                    'width' => $width,
                    'height' => $height,
                    'skipped' => false,
                ];
            }
        }

        return $output;
    }

    function bb_resize_image_exact( $file_path, $width, $height ) {
        $editor = wp_get_image_editor( $file_path );
        if ( is_wp_error( $editor ) ) return false;

        $editor->resize( $width, $height, true );
        $resized = $editor->save();

        return $resized ? $resized['path'] : false;
    }

    function bb_create_webp_copy( $file_path ) {
        $info = pathinfo( $file_path );
        $webp_path = $info['dirname'] . '/' . $info['filename'] . '.webp';

        $image = imagecreatefromstring( file_get_contents( $file_path ) );
        if ( ! $image ) return false;

        imagewebp( $image, $webp_path, 85 );
        imagedestroy( $image );

        return $webp_path;
    }

    function bb_get_static_target_paths( $original_url, $width, $height ) {
        $upload_dir   = wp_upload_dir();
        $relative     = str_replace( $upload_dir['baseurl'], '', $original_url );
        $file_info    = pathinfo( $relative );

        $static_base  = ABSPATH . 'static/public/uploads';
        $target_dir   = $static_base . $file_info['dirname'];

        $filename_base = $file_info['filename'] . "-{$width}x{$height}";

        return [
            'jpg'  => "{$target_dir}/{$filename_base}.jpg",
            'webp' => "{$target_dir}/{$filename_base}.webp",
        ];
    }

    function bb_copy_to_static_public( $file_path, $original_url, $width, $height, $ext_override = null ) {
        $upload_dir   = wp_upload_dir();
        $relative     = str_replace( $upload_dir['baseurl'], '', $original_url );
        $file_info    = pathinfo( $relative );

        $static_base  = ABSPATH . 'static/public/uploads';
        $target_dir   = $static_base . $file_info['dirname'];

        $filename_base = $file_info['filename'] . "-{$width}x{$height}";
        $ext = $ext_override ?: $file_info['extension'];

        wp_mkdir_p( $target_dir );

        $target_path = "{$target_dir}/{$filename_base}.{$ext}";
        copy( $file_path, $target_path );

        return bb_convert_to_site_url( $target_path );
    }

    function bb_convert_to_site_url( $path ) {
        return str_replace( ABSPATH, site_url( '/' ), $path );
    }

    function prepare_image_array($attachment_id, $default_width = 300) {
        $image_src = wp_get_attachment_image_src($attachment_id, 'full');

        $url = $image_src[0] ?? '';
        $width = $image_src[1] ?? $default_width;
        $height = $image_src[2] ?? $default_width;

        return [
            'ID' => $attachment_id,
            'url' => $url,
            'width' => $width,
            'height' => $height,
            'filename' => $url ? wp_basename($url) : 'image.jpg',
            'dirname' => $url ? dirname($url) : ABSPATH,
            'extension' => $url ? pathinfo($url, PATHINFO_EXTENSION) : 'jpg',
            'alt' => get_post_meta($attachment_id, '_wp_attachment_image_alt', true) ?? ''
        ];
    }

