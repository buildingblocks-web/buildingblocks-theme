<?php
$image_group = $image;
$image = $image['image'] ? $image['image'] : '';
$max_width = $image['max_width'] ?? null;
$link  = $image['link'] ?? null;

if ($image) {
    $alt = !empty($image['alt']) ? esc_attr($image['alt']) : get_bloginfo('name');

    $width  = intval($max_width ?? ($image['width'] ?? 800));
    $height = intval($width * ($image['height'] / $image['width']));

    $sizes = [
        'large_screen'  => ['size' => intval($image_group['large_screen']['size'] ?? 800), 'breakpoint_size' => intval($image_group['large_screen']['breakpoint_size'] ?? 1400)],
        'medium_screen' => ['size' => intval($image_group['medium_screen']['size'] ?? 600), 'breakpoint_size' => intval($image_group['medium_screen']['breakpoint_size'] ?? 800)],
        'small_screen'  => ['size' => intval($image_group['small_screen']['size'] ?? 400), 'breakpoint_size' => intval($image_group['small_screen']['breakpoint_size'] ?? 500)],
        'mobile_screen'  => ['size' => 400],
    ];

    $generated_images = bb_generate_custom_responsive_images($image, $sizes);

    $image_data = [
        'fallback_srcset_mobile'  => !empty($generated_images['generated']['mobile_screen']['jpg']) ? $generated_images['generated']['mobile_screen']['jpg'] : '',
        'srcset_mobile'           => !empty($generated_images['generated']['mobile_screen']['webp']) ? $generated_images['generated']['mobile_screen']['webp'] : '',
        'srcset_small'            => !empty($generated_images['generated']['small_screen']['webp']) ? $generated_images['generated']['small_screen']['webp'] : '',
        'fallback_srcset_small'   => !empty($generated_images['generated']['small_screen']['jpg']) ? $generated_images['generated']['small_screen']['jpg'] : '',
        'srcset_medium'           => !empty($generated_images['generated']['medium_screen']['webp']) ? $generated_images['generated']['medium_screen']['webp'] : '',
        'fallback_srcset_medium'  => !empty($generated_images['generated']['medium_screen']['jpg']) ? $generated_images['generated']['medium_screen']['jpg'] : '',
        'srcset_large'            => !empty($generated_images['generated']['large_screen']['webp']) ? $generated_images['generated']['large_screen']['webp'] : '',
        'fallback_srcset_large'   => !empty($generated_images['generated']['large_screen']['jpg']) ? $generated_images['generated']['large_screen']['jpg'] : '',
        'largest_url'             => !empty($generated_images['generated']['large_screen']['jpg']) ? $generated_images['generated']['large_screen']['jpg'] : $image['url'],
    ];
?>
<div class="bb-image-group">
    <?php if (!empty($link['url'])) { ?>
        <a href="<?php echo esc_url($link['url']); ?>"
            target="<?php echo esc_attr($link['target'] ?? '_self'); ?>"
            title="<?php echo esc_attr($link['title'] ?? ''); ?>">
    <?php } ?>
        <picture>
            <?php if ($image_data['srcset_mobile']) { ?>
                <source
                    type="image/webp"
                    media="(max-width: 400px)"
                    srcset="<?php echo $image_data['srcset_mobile']; ?>"
                    sizes="400px">
                <source
                    media="(max-width: 400px)"
                    srcset="<?php echo $image_data['fallback_srcset_mobile']; ?>"
                    sizes="400px">
            <?php } ?>
            <?php if ($image_data['srcset_small']) { ?>
                <source
                    type="image/webp"
                    media="(max-width: <?php echo $image_group['small_screen']['breakpoint_size']; ?>px)"
                    srcset="<?php echo $image_data['srcset_small']; ?>"
                    sizes="<?php echo $image_group['small_screen']['size']; ?>px">
                <source
                    media="(max-width: <?php echo $image_group['small_screen']['breakpoint_size']; ?>px)"
                    srcset="<?php echo $image_data['fallback_srcset_small']; ?>"
                    sizes="<?php echo $image_group['small_screen']['size']; ?>px">
            <?php } ?>

            <?php if ($image_data['srcset_medium']) { ?>
                <source
                    type="image/webp"
                    media="(max-width: <?php echo $image_group['medium_screen']['breakpoint_size']; ?>px)"
                    srcset="<?php echo $image_data['srcset_medium']; ?>"
                    sizes="<?php echo $image_group['medium_screen']['size']; ?>px">
                <source
                    media="(max-width: <?php echo $image_group['medium_screen']['breakpoint_size']; ?>px)"
                    srcset="<?php echo $image_data['fallback_srcset_medium']; ?>"
                    sizes="<?php echo $image_group['medium_screen']['size']; ?>px">
            <?php } ?>

            <source type="image/webp" srcset="<?php echo $image_data['srcset_large']; ?>" sizes="<?php echo $image_group['large_screen']['size']; ?>px">

            <img
                src="<?php echo esc_url($image_data['largest_url']); ?>"
                srcset="<?php echo $image_data['fallback_srcset_large']; ?>"
                width="<?php echo esc_attr($width); ?>"
                height="<?php echo esc_attr($height); ?>"
                alt="<?php echo $alt; ?>"
                loading="lazy"
                class="bb-image-block">
        </picture>
    <?php if (!empty($link['url'])) { ?>
        </a>
    <?php } ?>
</div>
<?php } ?>
