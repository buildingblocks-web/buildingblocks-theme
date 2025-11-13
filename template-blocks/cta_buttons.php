<?php
if (!empty($block['cta_button']) && is_array($block['cta_button'])) { ?>
    <div class="btns-wrapper-header">
        <?php foreach ($block['cta_button'] as $cta) { 
            $text   = isset($cta['text']) ? esc_html($cta['text']) : '';
            $url    = isset($cta['url']) ? esc_url($cta['url']) : '';
            $styles = isset($cta['styles']) ? $cta['styles'] : [];
            
            $style_attr = '';
            if (!empty($styles['font_color'])) {
                $style_attr .= 'color:' . esc_attr($styles['font_color']) . ';';
            }
            if (!empty($styles['background_color'])) {
                $style_attr .= 'background-color:' . esc_attr($styles['background_color']) . ';';
            }
            if (!empty($styles['font_size'])) {
                $style_attr .= 'font-size:' . esc_attr($styles['font_size']) . ';';
            }
        ?>

            <div class="btn-wrapper-header">
                <?php if ($url) { ?>
                    <a href="<?php echo $url; ?>" class="btn-header" style="<?php echo esc_attr($style_attr); ?>">
                        <?php echo $text; ?>
                    </a>
                <?php } else { ?>
                    <div class="btn-header" style="<?php echo esc_attr($style_attr); ?>">
                        <?php echo $text; ?>
                    </div>
                <?php } ?>
            </div>

        <?php } ?>
    </div>
<?php }
