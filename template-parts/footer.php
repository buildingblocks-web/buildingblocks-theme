<?php 
    if (!isset($selected_footer_slug)) {
        $selected_footer_slug = get_field('selected_footer', 'options') ?: 'theme-builder-footer-default';
    }

    $allBlocks = get_fields($selected_footer_slug);
    $blocks = isset($allBlocks['footer_group']['options-page-flex-content_blocks']) ? $allBlocks['footer_group']['options-page-flex-content_blocks'] : array();
?>

<footer class="bb-footer">
    <div class="main-footer">
        <div class="container content-wrapper">
            <?php if ($blocks) {
                foreach ($blocks as $block) {
                    $layout = $block['acf_fc_layout'];
                    $template_file = locate_template("template-blocks/{$layout}.php"); ?>
                    
                    <div class="bb-footer-block bb-footer-block-<?php echo esc_attr($layout); ?>">
                        <?php 
                        if ($template_file) {
                            include $template_file;
                        } else { 
                            error_log('Template for ' . $layout . ' not found');
                        } ?>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
    <div class="copyright-footer">
        <div class="container">
        </div>    
        <?= get_bloginfo('name') . ', Copyright ' . date("Y") ?>
    </div>
</footer>