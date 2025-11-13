<?php
/*
Template Name: Page Builder
*/
$is_first_heading = true;

get_header();

if ( have_posts() ) {
    while ( have_posts() ) {
        the_post();

        $post_id = get_the_ID();
        $combined_html = buildingBlocks_get_bb_layout_html_combined( $post_id );

        if ( $combined_html ) {
            echo wp_kses_post( $combined_html );
        } else {
            if ( have_rows( 'page_layouts' ) ) {
                $page_layouts = get_field('page_layouts');

                if ( $page_layouts ) {
                    foreach ( $page_layouts as $layout_index => $row_data ) {
                        $layout = $row_data['acf_fc_layout'];
                        include get_template_directory() . '/template-parts/layouts/' . $layout . '.php';
                    }
                }
            } else {
                echo '<p>No layouts found. Add some using the Page Layouts builder.</p>';
            }
        }
    }
}

get_footer();
