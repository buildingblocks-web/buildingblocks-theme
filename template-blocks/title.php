<?php
$title_data = $args['data']['title'] ?? [];

$heading_tag = bb_get_heading_tag();

$content = $title_data['single_line_title'] ?? '';
$allowed_tags = array(
    'strong' => array(),
    'em'     => array(),
    'br'     => array(),
);
$safe_content = wp_kses($content, $allowed_tags);

$alignment  = !empty($title_data['alignment']) ? esc_attr($title_data['alignment']) : '';
$font_color = !empty($title_data['font_color']) ? 'color:' . esc_attr($title_data['font_color']) . ';' : '';
$font_size  = !empty($title_data['font_size']) ? 'font-size:' . esc_attr($title_data['font_size']) . 'px;' : '';
$padding    = !empty($title_data['padding']) && $title_data['padding'] !== 'none' ? 'padding:' . esc_attr($title_data['padding']) . ';' : '';

$style = trim($font_color . ' ' . $font_size . ' ' . $padding);
if ($alignment) {
    $style .= ' text-align:' . $alignment . ';';
}
?>

<<?= esc_html($heading_tag) ?> class="title-text title" style="<?= esc_attr($style) ?>">
    <?= $safe_content ?>
</<?= esc_html($heading_tag) ?>>
