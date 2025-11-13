<?php
    $logo = isset($block['custom_logo']) ? $block['custom_logo'] : null;
    if ($logo) {

        $logo_alt = !empty($logo['alt']) ? esc_attr($logo['alt']) : get_bloginfo('name');

        $user_width  = isset($block['logo_width']) ? intval($block['logo_width']) : 200;
        $user_height = isset($block['logo_height']) ? intval($block['logo_height']) : 100;

        $width  = $user_width ?: $logo['width'];
        $height = $user_height ?: $logo['height'];

        $webp_url = preg_replace('/\.(jpe?g|png)$/i', '.webp', $logo['url']);

        $src_1x   = $logo['url'];
        $src_2x   = $logo['url'];
        $webp_1x  = $webp_url;
        $webp_2x  = $webp_url;

        $link = home_url();
    ?>
    <div class="logo">
        <a class="logo-link" href="<?= esc_url($link) ?>">
            <img
                src="<?= $src_1x ?>"
                srcset="<?= $webp_1x ?> 1x, <?= $webp_2x ?> 2x, <?= $src_1x ?> 1x, <?= $src_2x ?> 2x"
                width="<?= $width ?>"
                height="<?= $height ?>"
                alt="<?= $logo_alt ?>"
                class="logo-image"
            >
        </a>
    </div>
<?php } 


