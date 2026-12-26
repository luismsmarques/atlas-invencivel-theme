<?php
/**
 * Template Name: Blog
 * Página do blog: lista os artigos da língua ativa com o modelo de home.php.
 *
 * @package AtlasTheme
 * @since 2.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

global $wp_query;
$atlas_main_query    = $wp_query;
$atlas_blog_embedded = true;
$wp_query            = new WP_Query( // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
    array(
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'paged'          => max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) ),
        'posts_per_page' => 10,
    )
);

require get_template_directory() . '/home.php';

$wp_query = $atlas_main_query; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
wp_reset_postdata();

get_footer();
