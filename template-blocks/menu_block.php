<?php
    $menu_id = isset($block['menu']) ? (int) $block['menu'] : 0;

    if ($menu_id) {
        wp_nav_menu(array(
            'menu'            => $menu_id,
            'container'       => 'nav',
            'container_class' => 'bb-menu',
            'menu_class'      => 'bb-menu-list',
            'fallback_cb'     => false,
        ));
    } else {
        echo '<p class="bb-header-block-error">No menu selected.</p>';
    }
