<?php 
    $allBlocks = get_fields($selected_header_slug);
    $blocks = isset($allBlocks['header_group']['options-page-flex-content_blocks']) ? $allBlocks['header_group']['options-page-flex-content_blocks'] : array();?>
    <header class="bb-header">
        <div class="container">
            <?php if ($blocks) {
                foreach ($blocks as $block) {
                        $layout = $block['acf_fc_layout'];
                        $template_file = locate_template("template-blocks/{$layout}.php"); 
                        if ($block['acf_fc_layout'] === 'menu_block') {
                                $menuLayout = $layout;
                                $menu = $block;
                                $menuTemplateFile = $template_file;
                            } elseif ($block['acf_fc_layout'] === 'cta_buttons') {
                                $ctasLayout = $layout;
                                $ctas = $block;
                                $ctasTemplateFile= $template_file;
                            } ?>
                            <div class="bb-header-block bb-header-block-<?php echo esc_attr($layout); ?>">
                                <?php if ($template_file) {
                                        buildingBlocks_include_block($layout, ['block' => $block]);
                                    } else { 
                                        error_log('Template for ' . $layout . ' not found');
                                    } ?>
                            </div>
                <?php } ?>
            <?php } ?>
            <button class="bb-mobile-menu-toggle" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="bb-mobile-menu" aria-hidden="true">
                <button class="bb-mobile-menu-close" aria-label="Close menu">Close</button>
                <?php  buildingBlocks_include_block($menuLayout, ['block' => $menu]); ?>
                <div class="bb-mobile-menu-ctas">
                    <?php buildingBlocks_include_block($ctasLayout, ['block' => $ctas]); ?>
                </div>
            </div>
        </div>
    </header>
<?php