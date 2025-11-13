<?php
/**
 * The footer for our theme
 *
 * This file closes the page content and outputs footer layouts.
 */
?>

<?php
$selected_footer_slug = get_field('selected_footer', 'options') ?: 'theme-builder-footer-default';
$static_html = buildingBlocks_get_option_html( $selected_footer_slug );

if ($static_html) { 
    echo wp_kses_post($static_html);
} else {
    $allBlocks = get_fields($selected_footer_slug);
    $blocks = isset($allBlocks['footer_group']['options-page-flex-content_blocks']) ? $allBlocks['footer_group']['options-page-flex-content_blocks'] : array();
    ?>
    <footer class="bb-footer">
        <?php if ($blocks) {
            foreach ($blocks as $block) {
                $layout = $block['acf_fc_layout'];
                $template_file = locate_template("template-blocks/{$layout}.php"); ?>
                <div class="bb-footer-block bb-footer-block-<?php echo esc_attr($layout); ?>">
                    <?php if ($template_file) {
                        include $template_file;
                    } else { ?>
                        <p class="bb-footer-block-error">Template for '<?php echo esc_html($layout); ?>' not found</p>
                    <?php } ?>
                </div>
            <?php } ?>
        <?php } ?>
    </footer>
<?php } ?>

<?php wp_footer(); ?>
</body>
</html>
