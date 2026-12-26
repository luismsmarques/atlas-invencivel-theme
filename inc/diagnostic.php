<?php
/**
 * Pedido de diagnóstico gratuito (página inicial).
 *
 * Modo manual: o visitante deixa o endereço do site e o email, e o pedido chega
 * por email ao endereço de contacto do tema. Funciona com JavaScript
 * (admin-ajax.php) e sem ele (admin-post.php, com redirecionamento).
 *
 * @package AtlasTheme
 * @since 2.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Máximo de pedidos por endereço IP, por hora. */
if ( ! defined( 'ATLAS_DIAG_MAX_PER_HOUR' ) ) {
    define( 'ATLAS_DIAG_MAX_PER_HOUR', 3 );
}

/**
 * Normaliza e valida o endereço de um site escrito pelo visitante.
 *
 * @param string $raw Texto do campo.
 * @return string URL válido ou string vazia.
 */
function atlas_diag_normalize_site( $raw ) {
    $site = trim( (string) $raw );
    if ( '' === $site || strlen( $site ) > 200 ) {
        return '';
    }
    if ( ! preg_match( '#^https?://#i', $site ) ) {
        $site = 'https://' . $site;
    }
    $site = esc_url_raw( $site, array( 'http', 'https' ) );
    $host = $site ? wp_parse_url( $site, PHP_URL_HOST ) : '';
    if ( ! $host || false === strpos( $host, '.' ) || ! preg_match( '/^[a-z0-9.-]+$/i', $host ) ) {
        return '';
    }
    return $site;
}

/**
 * Trata o pedido. Devolve true em sucesso ou um código de erro.
 *
 * @return true|string
 */
function atlas_diag_process() {
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'atlas_theme_nonce' ) ) {
        return 'nonce';
    }

    // Honeypot: um robô preenche o campo escondido. Fingimos sucesso.
    if ( ! empty( $_POST['empresa'] ) ) {
        return true;
    }

    $site  = atlas_diag_normalize_site( isset( $_POST['site'] ) ? sanitize_text_field( wp_unslash( $_POST['site'] ) ) : '' );
    $email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $lang  = ( isset( $_POST['lang'] ) && 'en' === $_POST['lang'] ) ? 'en' : 'pt';

    if ( ! $site || ! is_email( $email ) ) {
        return 'dados';
    }

    // Limite por IP (o IP não é guardado, só o seu hash, durante uma hora).
    $ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
    $key = 'atlas_diag_' . md5( wp_salt( 'nonce' ) . $ip );
    $n   = (int) get_transient( $key );
    if ( $n >= ATLAS_DIAG_MAX_PER_HOUR ) {
        return 'limite';
    }
    set_transient( $key, $n + 1, HOUR_IN_SECONDS );

    $to      = get_option( 'atlas_contact_email', 'lm@atlasinvencivel.pt' );
    $subject = sprintf( 'Pedido de diagnóstico: %s', wp_parse_url( $site, PHP_URL_HOST ) );
    $body    = "Novo pedido de diagnóstico gratuito pelo site.\n\n"
        . "Site: {$site}\n"
        . "Email: {$email}\n"
        . 'Língua: ' . ( 'en' === $lang ? 'inglês' : 'português' ) . "\n"
        . 'Data: ' . wp_date( 'Y-m-d H:i' ) . "\n\n"
        . "Prometido na página: resposta em 24 horas.\n";
    $headers = array( 'Reply-To: ' . $email );

    return wp_mail( $to, $subject, $body, $headers ) ? true : 'envio';
}

/** Pedido por JavaScript. */
function atlas_diag_ajax() {
    $result = atlas_diag_process();
    if ( true === $result ) {
        wp_send_json_success();
    }
    wp_send_json_error( array( 'code' => $result ), 'limite' === $result ? 429 : 400 );
}
add_action( 'wp_ajax_atlas_diagnostico', 'atlas_diag_ajax' );
add_action( 'wp_ajax_nopriv_atlas_diagnostico', 'atlas_diag_ajax' );

/** Pedido sem JavaScript: volta à página inicial com o estado no endereço. */
function atlas_diag_post() {
    $result = atlas_diag_process();
    $home   = function_exists( 'atlas_home_url' ) ? atlas_home_url( '/' ) : home_url( '/' );
    wp_safe_redirect( add_query_arg( 'diagnostico', true === $result ? 'ok' : 'erro', $home ) . '#diagnostico' );
    exit;
}
add_action( 'admin_post_atlas_diagnostico', 'atlas_diag_post' );
add_action( 'admin_post_nopriv_atlas_diagnostico', 'atlas_diag_post' );
