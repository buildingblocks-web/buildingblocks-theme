<?php
    $sections = $row_data['section'] ?? [];
    $section_count = count($sections);
    $styles = $row_data['layout_styles_group'] ?? [];
    $layout_index = $row_index;
    $layout_css = buildingBlocks_generate_layout_inline_style_variables($styles, $layout_index);
    $mobileDevice = get_image_data(133, 'medium');
?>
<?php if (!empty($sections)) { ?>
    <div class="scrolling-sections page-layout">
        <div class="container grid-wrapper device-section sticky-container">
            <div class="device-container sticky">
                <?php if (!empty($mobileDevice['src_1x'])) { ?>
                    <img class="device mobile-device"
                        src="<?= esc_url($mobileDevice['src_2x']); ?>"
                        srcset="<?= esc_url($mobileDevice['webp_1x']); ?> 1x, <?= esc_url($mobileDevice['webp_2x']); ?> 2x, <?= esc_url($mobileDevice['src_1x']); ?> 1x, <?= esc_url($mobileDevice['src_2x']); ?> 2x"
                        sizes="(max-width: 380px) 400px, 450px"
                        alt="<?= esc_attr($mobileDevice['alt']); ?>"
                        width="450"
                        height="900">
                <?php } ?>
                <div class="device-slides">
                    <?php foreach ($sections ?? [] as $section_index => $section ) { 
                        if (!is_array($section)) continue;
                        $slide_image_data = $section['mobile_image'] ?? null;
                        $slide_image = !empty($slide_image_data['id']) ? get_image_data($slide_image_data['id'], 'medium') : [];
                        $slide_text = $section['mobile_text'] ?? '';
                        $mobileWysiwyg = $section['content_group']['content'] ?? '';
                    ?>
                        <div class="slide slide-<?= $section_index + 1?>" data-slide="<?= $section_index ?>">
                            <?php if (!empty($slide_image['src_1x'])) { ?>
                                <img class="device mobile-device"
                                    src="<?= esc_url($slide_image['src_2x'] ?? '') ?>"
                                    srcset="<?= esc_url($slide_image['webp_1x'] ?? '') ?> 1x, <?= esc_url($slide_image['webp_2x'] ?? '') ?> 2x, <?= esc_url($slide_image['src_1x'] ?? '') ?> 1x, <?= esc_url($slide_image['src_2x'] ?? '') ?> 2x"
                                    sizes="(max-width: 380px) 400px, 450px"
                                    alt="<?= esc_attr($slide_image['alt'] ?? '') ?>"
                                    width="450"
                                    height="900">
                            <?php } ?>
                            <?php if(!empty($slide_text)) { ?>
                                <div class="slide-content">
                                    <div class="desktop-mobile">
                                        <?= wp_kses_post($slide_text) ?>
                                    </div>
                                    <div class="mobile">
                                        <?= wp_kses_post($mobileWysiwyg) ?>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>

            </div>
        </div>
        <?php foreach ($sections as $section_index => $section ) { 
            $title = $section['title_group'] ?? '';
            $wysiwyg = $section['content_group']['content'] ?? ''; 
            $ctas = isset($section['links_group']) ? $section['links_group'] : [];?>
            <section class="scrolling-section scrolling-section-<?= $section_index + 1?> <?php echo esc_attr($layout_css['bg_class']); ?>"  style="<?php echo esc_attr($layout_css['inline']) ?>" data-slide="<?= $section_index ?>">
                <div class="container grid-wrapper">
                    <div class="title-wrapper">
                        <?php 
                            if (!empty($title)) { 
                                buildingBlocks_include_block('title', ['data' => ['title' => $title]]);
                            }  
                            if (!empty($wysiwyg)) {
                                buildingBlocks_include_block('content', ['data' => ['wysiwyg' => $wysiwyg]]);
                            } 
                            if (!empty($ctas)) {
                                buildingBlocks_include_block('cta_buttons_page_block', ['ctas' => $ctas]);
                            } 
                        ?>
                    </div>
                </div>
            </section>
        <?php } ?>
    </div>
<?php } 
