   <?php 

    add_filter( 'classic_editor_enabled_editors_for_post_type', 'buildinbBlocks_force_classic_editor' );
    add_filter('use_block_editor_for_post', '__return_false', 10);
    add_filter('use_block_editor_for_post_type', '__return_false', 10);
    add_filter('upload_mimes', 'allow_svg_uploads');
    add_filter('wp_generate_attachment_metadata', 'bb_generate_webp_on_upload', 10, 2);
    add_filter('wp_generate_attachment_metadata', 'bb_copy_uploads_to_static', 20, 2);
    add_filter( 'wp_kses_allowed_html', 'bb_allow_extra_html_tags', 10, 2 );

    add_action('after_setup_theme', 'buildingBlocks_supports');
    add_action( 'add_meta_boxes', 'buildingBlocks_setup_builder_admin', 1 );

    function buildingBlocks_supports() {
        add_theme_support('post-thumbnails');
        add_theme_support('title-tag');

        add_theme_support('custom-logo', array(
            'height'      => 100,
            'width'       => 400, 
            'flex-height' => true, 
            'flex-width'  => true, 
        ));
    }

    function buildingBlocks_setup_builder_admin() {
        global $post;
    
        if ( ! is_admin() || ! $post || $post->post_type !== 'page' ) {
            return;
        }
    
        $template = get_post_meta( $post->ID, '_wp_page_template', true );
    
        if ( $template === 'page-builder.php' ) {
            remove_post_type_support( 'page', 'editor' );
    
            remove_meta_box( 'postcustom', 'page', 'normal' ); 
            remove_meta_box( 'commentstatusdiv', 'page', 'normal' );
            remove_meta_box( 'commentsdiv', 'page', 'normal' );
            remove_meta_box( 'authordiv', 'page', 'normal' );
            remove_meta_box( 'slugdiv', 'page', 'normal' );
            remove_meta_box( 'revisionsdiv', 'page', 'normal' );
        }
    }

    function buildinbBlocks_force_classic_editor( $editors ) {
        return ['classic_editor'];
    }

    function allow_svg_uploads($mimes) {
        $mimes['svg'] = 'image/svg+xml';
        return $mimes;
    }

    function bb_generate_webp_on_upload($metadata, $attachment_id) {
        $file_path = get_attached_file($attachment_id);
        $mime_type = get_post_mime_type($attachment_id);

        if (!in_array($mime_type, ['image/jpeg', 'image/png'], true)) {
            return $metadata;
        }

        $editor = wp_get_image_editor($file_path);
        if (!is_wp_error($editor)) {
            $webp_path = preg_replace('/\.(jpe?g|png)$/i', '.webp', $file_path);
            $editor->save($webp_path, 'image/webp');
        }

        if (!empty($metadata['sizes']) && is_array($metadata['sizes'])) {
            foreach ($metadata['sizes'] as $size => $info) {
                if (empty($info['file'])) continue;

                $size_path = path_join(dirname($file_path), $info['file']);
                if (!file_exists($size_path)) continue;

                $editor = wp_get_image_editor($size_path);
                if (is_wp_error($editor)) continue;

                $webp_size_path = preg_replace('/\.(jpe?g|png)$/i', '.webp', $size_path);
                $editor->save($webp_size_path, 'image/webp');
            }
        }

        return $metadata;
    }

    function bb_copy_uploads_to_static($metadata, $attachment_id) {
        $file_path   = get_attached_file($attachment_id);
        $upload_dir  = wp_upload_dir();
        $mime_type   = get_post_mime_type($attachment_id);

        if (!in_array($mime_type, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return $metadata;
        }

        $static_root = ABSPATH . 'static/public/uploads/';

        $relative_dir = str_replace(trailingslashit($upload_dir['basedir']), '', dirname($file_path));
        $target_dir   = trailingslashit($static_root . $relative_dir);

        if (!file_exists($target_dir)) {
            wp_mkdir_p($target_dir);
        }
        
        $copy_file = function($src, $dst) {
            if (file_exists($src)) {
                @copy($src, $dst);
            }
        };

        // Copy ALL related files (jpg, png, webp)
        $dir = dirname($file_path);
        $filename_base = pathinfo($file_path, PATHINFO_FILENAME);

        $files = glob("$dir/{$filename_base}*.{jpg,jpeg,png,webp}", GLOB_BRACE);
        if (!empty($files)) {
            foreach ($files as $file) {
                $basename = basename($file);
                $copy_file($file, $target_dir . $basename);
            }
        }

        return $metadata;
    }



    function bb_allow_extra_html_tags( $allowedtags, $context ) {

        if ( $context === 'post' ) {

            $extra_tags = [
                'form' => [
                    'action' => true,
                    'method' => true,
                    'class'  => true,
                    'id'     => true,
                    'name'   => true,
                ],
                'input' => [
                    'type'        => true,
                    'name'        => true,
                    'value'       => true,
                    'placeholder' => true,
                    'required'    => true,
                    'class'       => true,
                    'id'          => true,
                    'checked'     => true,
                ],
                'textarea' => [
                    'name'        => true,
                    'placeholder' => true,
                    'required'    => true,
                    'rows'        => true,
                    'cols'        => true,
                    'class'       => true,
                    'id'          => true,
                ],
                'select' => [
                    'name'     => true,
                    'required' => true,
                    'class'    => true,
                    'id'       => true,
                ],
                'option' => [
                    'value'    => true,
                    'selected' => true,
                ],
                'label' => [
                    'for'   => true,
                    'class' => true,
                ],
                'fieldset' => [],
                'legend'   => [],
                'button'   => [
                    'type'  => true,
                    'class' => true,
                ],

                'picture' => [],
                'source'  => [
                    'type'  => true,
                    'media' => true,
                    'srcset'=> true,
                    'sizes' => true,
                ],
            ];

            $allowedtags = array_merge_recursive( $allowedtags, $extra_tags );
        }

        return $allowedtags;
    }
