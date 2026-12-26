<?php
/**
 * Casos de estudo na versão limpa.
 *
 * O endereço, o título e a língua vêm do projeto (atlas_project) criado no WordPress;
 * o conteúdo vem de inc/cases/{slug}.php, para ficar versionado e traduzido no tema.
 *
 * @package AtlasTheme
 * @since 2.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Conteúdo de um caso pelo slug português, ou array vazio se não existir.
 */
function atlas_case_data( $slug ) {
    $slug = sanitize_file_name( preg_replace( '/-en$/', '', (string) $slug ) );
    $file = get_template_directory() . '/inc/cases/' . $slug . '.php';
    if ( ! $slug || ! file_exists( $file ) ) {
        return array();
    }
    $data = include $file;
    return is_array( $data ) ? $data + array( 'slug' => $slug ) : array();
}

/**
 * Caso do projeto que está a ser visto (array vazio se não for um caso na versão limpa).
 */
function atlas_case_current() {
    static $cache = null;
    if ( null !== $cache ) {
        return $cache;
    }
    if ( ! is_singular( 'atlas_project' ) ) {
        return array();
    }
    $id = get_queried_object_id();
    if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_default_language' ) ) {
        $pt = pll_get_post( $id, pll_default_language() );
        $id = $pt ? $pt : $id;
    }
    $cache = atlas_case_data( get_post_field( 'post_name', $id ) );
    return $cache;
}

/**
 * Endereço público de um caso na língua ativa, ou vazio se o projeto não estiver publicado.
 */
function atlas_case_url( $slug ) {
    $post = get_page_by_path( $slug, OBJECT, 'atlas_project' );
    if ( ! $post || 'publish' !== $post->post_status ) {
        return '';
    }
    $id = $post->ID;
    if ( function_exists( 'pll_get_post' ) && function_exists( 'atlas_lang' ) ) {
        $tr = pll_get_post( $id, atlas_lang() );
        if ( $tr && 'publish' === get_post_status( $tr ) ) {
            $id = $tr;
        }
    }
    return get_permalink( $id );
}
