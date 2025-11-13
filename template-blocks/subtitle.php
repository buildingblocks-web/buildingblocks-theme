<?php
    $content   = esc_html($subtitle['content'] ?? '');
    $alignment = !empty($subtitle['alignment']) ? esc_attr($subtitle['alignment']) : 'left';
    $font_color  = !empty($subtitle['font_color']) ? 'color:' . esc_attr($subtitle['font_color']) . ';' : '';
    $font_size   = !empty($subtitle['font_size']) ? 'font-size:' . esc_attr($subtitle['font_size']) . 'px;' : '';
    $padding     = !empty($subtitle['padding']) && $subtitle['padding'] !== 'none' ? 'padding:' . esc_attr($subtitle['padding']) . ';' : '';

    $style = trim($font_color . ' ' . $font_size . ' ' . $padding . ' text-align:' . $alignment . ';');
?>

<h2 class="subtitle-text title" style="<?= $style ?>">
    <?= $content ?>
</h2>
