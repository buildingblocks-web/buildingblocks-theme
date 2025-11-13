<?php
    $columns = $row_data['columns'] ?? [];
    $total_columns = max(1, count($columns));
    $layout_index = $row_index;
    $styles = $row_data['layout_styles_group'] ?? [];
    $layout_css = buildingBlocks_generate_layout_inline_style_variables($styles, $layout_index);
    $columns_specific_css = buildingBlocks_generate_columns_layout_variables($row_data, 'em', $total_columns);
    $gap = $row_data['columns_gap'] ?? 2;
    $animation_class = bb_get_animation_class($layout_index);
?>

<section class="page-layout column-layout layout-<?= esc_attr($layout_index); ?> <?= esc_attr($layout_css['bg_class']); ?>"  style="<?= esc_attr($layout_css['inline']) ?>">
    <div class="container" style="<?php echo esc_attr($columns_specific_css); ?>">
        <?php
        if (!empty($columns)) {
            foreach ($columns as $col_index => $col) {
                $title     = $col['title_group'] ?? '';
                $subtitle  = $col['subtitle_group']['content'] ?? '';
                $wysiwyg   = $col['content_group']['content'] ?? '';
                $image_group = $col['image_group'] ?? '';
                $ctas      = $col['links_group'] ?? '';
                $blockList = $col['block_list'] ?? '';

                $col_styles = buildingBlocks_generate_column_variables($col_index, 'em', $gap, $col);
                $col_inline = $col_styles['styles'];?>
                <div class="column <?= $animation_class ?> <?= implode(' ', $col_styles['classes'])?>" data-column-index="<?= esc_attr($col_index); ?>" style="<?= esc_attr($col_inline); ?>">
                    <?php
                    if (!empty($image_group['image']['url'])) {
                        buildingBlocks_include_block('image', ['image' => $image_group]);
                    }
                    if (!empty($col['title_group'])) {
                        buildingBlocks_include_block('title', ['data' => ['title' => $title]]);
                    }
                    if (!empty($subtitle)) {
                        buildingBlocks_include_block('subtitle', ['subtitle' => $col['subtitle_group']]);
                    }
                    if (!empty($blockList)) {
                        buildingBlocks_include_block('blocklist', ['blockList' => $blockList]);
                    }
                    if (!empty($wysiwyg)) {
                        buildingBlocks_include_block('content', ['data' => ['wysiwyg' => $wysiwyg]]);
                    }
                    if (!empty($ctas)) {
                        buildingBlocks_include_block('cta_buttons_page_block', ['ctas' => $ctas]);
                    }
                    ?>
                </div>
            <?php }
        } ?>
    </div>
</section>