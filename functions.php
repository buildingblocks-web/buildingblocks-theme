<?php
    if ( ! defined( 'ABSPATH' ) ) exit;

    define( 'THEME_DIR', get_template_directory() );
    define( 'THEME_URI', get_template_directory_uri() );

    require_once THEME_DIR . '/inc/setup.php';
    require_once THEME_DIR . '/inc/helpers.php';
    require_once THEME_DIR . '/inc/acf-fields.php';
    require_once THEME_DIR . '/inc/acf-forms.php';
    require_once THEME_DIR . '/inc/acf-options-pages.php';
    require_once THEME_DIR . '/inc/static-builder.php';
    require_once THEME_DIR . '/inc/static-site-build.php';
    require_once THEME_DIR . '/inc/enqueue.php';