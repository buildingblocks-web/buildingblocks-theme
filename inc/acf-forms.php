<?php
    function bb_register_forms_post() {
        $labels = array(
            'name'               => 'Forms',
            'singular_name'      => 'Form',
            'menu_name'          => 'Forms',
            'name_admin_bar'     => 'Form',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Form',
            'new_item'           => 'New Form',
            'edit_item'          => 'Edit Form',
            'view_item'          => 'View Form',
            'all_items'          => 'All Forms',
            'search_items'       => 'Search Forms',
            'parent_item_colon'  => 'Parent Forms:',
            'not_found'          => 'No forms found.',
            'not_found_in_trash' => 'No forms found in Trash.'
        );

        $args = array(
            'labels'             => $labels,
            'public'             => false, // hidden from front-end
            'show_ui'            => true,  // visible in admin
            'show_in_menu'       => true,
            'capability_type'    => 'post',
            'hierarchical'       => false,
            'supports'           => array('title'), // title only for now
            'menu_position'      => 20,
            'menu_icon'          => 'dashicons-feedback', // optional icon
            'has_archive'        => false,
            'rewrite'            => false,
            'show_in_rest'       => true, // optional: enables Gutenberg support
        );

        register_post_type('form_template', $args);
    }
    add_action('init', 'bb_register_forms_post');
