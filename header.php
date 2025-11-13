<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php
    $selected_header_slug = get_field('selected_header', 'options') ?: 'theme-builder-header-default';
    $static_html = buildingBlocks_get_selected_option_html();

    if ( $static_html['header'] ) { ?>
    <?= wp_kses_post( $static_html['header'] ); ?>
    <?php } else {
        include THEME_DIR . '/template-parts/header.php';
    ?>
<?php }