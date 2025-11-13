<?php
if (!empty($ctas['links']) && is_array($ctas['links'])) { ?>
    <div class="btns-wrapper">
        <?php foreach ($ctas['links'] as $cta) { 
            $text   = isset($cta['link_text']) ? esc_html($cta['link_text']) : '';
            $url    = isset($cta['link_page']) ? esc_url($cta['link_page']) : '';

            $style_attr = '';

            if (!empty($cta['font_color'])) {
                $style_attr .= 'color:' . esc_attr($cta['font_color']) . ';';
            }
            if (!empty($cta['background_color'])) {
                $style_attr .= 'background-color:' . esc_attr($cta['background_color']) . ';';
            }
            if (!empty($cta['font_size'])) {
                $style_attr .= 'font-size:' . esc_attr($cta['font_size']) . 'px;';
            }
            if (!empty($cta['padding']) && $cta['padding'] !== 'none') {
                $style_attr .= 'padding:' . esc_attr($cta['padding']) . ';';
            }
            if (!empty($cta['alignment'])) {
                $style_attr .= 'text-align:' . esc_attr($cta['alignment']) . ';';
            }
        ?>

            <div class="btn-wrapper">
                <?php if ($url) { ?>
                    <a href="<?php echo $url; ?>" class="btn btn-link" style="<?php echo esc_attr($style_attr); ?>">
                        <?php echo $text; ?>
                    </a>
                <?php } else { ?>
                    <div class="btn" style="<?php echo esc_attr($style_attr); ?>">
                        <?php echo $text; ?>
                    </div>
                <?php } ?>
            </div>

        <?php } ?>
    </div>
<?php } ?>
