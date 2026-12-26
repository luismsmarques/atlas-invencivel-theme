<?php
/**
 * Análise gratuita do site — liga a página inicial ao motor Atlas SEO.
 *
 * Fluxo: o visitante escreve o endereço → pedimos a análise ao motor (pedido
 * assinado) → a página vai perguntando o estado → mostra a nota e os três
 * problemas mais graves → o visitante deixa o email para receber a lista
 * completa, e nós recebemos o contacto.
 *
 * Só fica ativo quando o wp-config.php define ATLAS_SEO_WORKER_URL (endereço
 * do motor) e ATLAS_SEO_WORKER_SECRET (igual a ATLAS_SHARED_SECRET no motor).
 * Sem isso, a página mostra o pedido manual (inc/diagnostic.php).
 *
 * @package AtlasTheme
 * @since 2.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'ATLAS_ANALISE_MAX_PER_HOUR' ) ) {
    define( 'ATLAS_ANALISE_MAX_PER_HOUR', 3 );   // por visitante
}
if ( ! defined( 'ATLAS_ANALISE_MAX_PER_DAY' ) ) {
    define( 'ATLAS_ANALISE_MAX_PER_DAY', 80 );   // no site todo
}

/**
 * O motor está configurado?
 */
function atlas_analise_enabled() {
    return defined( 'ATLAS_SEO_WORKER_URL' ) && ATLAS_SEO_WORKER_URL
        && defined( 'ATLAS_SEO_WORKER_SECRET' ) && ATLAS_SEO_WORKER_SECRET;
}

/**
 * Endereço que recebe os contactos (o mesmo do pedido manual).
 */
function atlas_analise_owner_email() {
    return get_option( 'atlas_contact_email', get_option( 'admin_email' ) );
}

/**
 * Pedido assinado ao motor (HMAC-SHA256 de "timestamp.corpo").
 *
 * @return array|WP_Error Corpo JSON descodificado.
 */
function atlas_analise_request( $method, $path, $payload = null ) {
    $body = null === $payload ? '' : wp_json_encode( $payload );
    $ts   = (string) time();
    $res  = wp_remote_request(
        // O nginx do alojamento guarda GET em cache: cada leitura leva um endereço único.
        untrailingslashit( ATLAS_SEO_WORKER_URL ) . $path . ( 'GET' === $method ? '?_=' . $ts . wp_rand( 100, 999 ) : '' ),
        array(
            'method'     => $method,
            'timeout'    => 20,
            // A firewall do alojamento recusa clientes sem identificação de navegador.
            'user-agent' => 'Mozilla/5.0 (compatible; AtlasTheme/' . ATLAS_THEME_VERSION . ')',
            'headers'    => array(
                'Content-Type'      => 'application/json',
                'X-Atlas-Timestamp' => $ts,
                'X-Atlas-Signature' => hash_hmac( 'sha256', $ts . '.' . $body, ATLAS_SEO_WORKER_SECRET ),
            ),
            'body'       => $body,
        )
    );
    if ( is_wp_error( $res ) ) {
        return $res;
    }
    $code = wp_remote_retrieve_response_code( $res );
    $data = json_decode( wp_remote_retrieve_body( $res ), true );
    if ( $code >= 300 || ! is_array( $data ) ) {
        return new WP_Error( 'atlas_analise_http', 'Motor respondeu ' . $code, array( 'status' => $code ) );
    }
    return $data;
}

/**
 * Limites: por visitante (hora) e no site todo (dia).
 */
function atlas_analise_rate_ok() {
    $ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
    $ip_key  = 'atlas_an_ip_' . substr( hash( 'sha256', $ip . wp_salt( 'nonce' ) ), 0, 24 );
    $day_key = 'atlas_an_day_' . gmdate( 'Ymd' );
    $by_ip   = (int) get_transient( $ip_key );
    $by_day  = (int) get_transient( $day_key );
    if ( $by_ip >= ATLAS_ANALISE_MAX_PER_HOUR || $by_day >= ATLAS_ANALISE_MAX_PER_DAY ) {
        return false;
    }
    set_transient( $ip_key, $by_ip + 1, HOUR_IN_SECONDS );
    set_transient( $day_key, $by_day + 1, DAY_IN_SECONDS );
    return true;
}

/**
 * Texto simples a partir de um campo do motor (texto ou lista).
 */
function atlas_analise_text( $value ) {
    if ( is_array( $value ) ) {
        $value = implode( ' ', array_filter( $value, 'is_scalar' ) );
    }
    return wp_strip_all_tags( (string) $value );
}

/**
 * Resumo que vai para o browser: nota e os três problemas mais graves.
 */
function atlas_analise_public_summary( $summary ) {
    $actions = isset( $summary['actions'] ) && is_array( $summary['actions'] ) ? $summary['actions'] : array();
    $top     = array();
    foreach ( array_slice( $actions, 0, 3 ) as $a ) {
        $top[] = array(
            'title'    => atlas_analise_text( isset( $a['title'] ) ? $a['title'] : '' ),
            'severity' => sanitize_key( isset( $a['severity'] ) ? $a['severity'] : '' ),
            'label'    => atlas_analise_text( isset( $a['severity_label'] ) ? $a['severity_label'] : '' ),
            // O que fazer, já na língua da página (a evidência do motor vem sempre em inglês).
            'detail'   => atlas_analise_text( isset( $a['fix'] ) ? $a['fix'] : '' ),
        );
    }
    // Factos medidos, para a nota não esconder o que interessa nem prometer o que não mediu.
    $mobile = null;
    foreach ( ( isset( $summary['performance'] ) && is_array( $summary['performance'] ) ? $summary['performance'] : array() ) as $run ) {
        if ( isset( $run['strategy'], $run['scores']['performance'] ) && 'mobile' === $run['strategy'] ) {
            $mobile = (int) round( $run['scores']['performance'] );
        }
    }
    $unmeasured = array();
    foreach ( ( isset( $summary['categories'] ) && is_array( $summary['categories'] ) ? $summary['categories'] : array() ) as $cat ) {
        if ( ! isset( $cat['score'] ) || null === $cat['score'] ) {
            $unmeasured[] = atlas_analise_text( isset( $cat['name'] ) ? $cat['name'] : '' );
        }
    }
    $serious = 0;
    foreach ( $actions as $a ) {
        if ( isset( $a['severity'] ) && in_array( $a['severity'], array( 'critical', 'high' ), true ) ) {
            $serious++;
        }
    }
    return array(
        'domain'     => sanitize_text_field( isset( $summary['domain'] ) ? $summary['domain'] : '' ),
        'score'      => isset( $summary['score'] ) ? (int) round( $summary['score'] ) : 0,
        'grade'      => sanitize_text_field( isset( $summary['grade'] ) ? $summary['grade'] : '' ),
        'total'      => count( $actions ),
        'serious'    => $serious,
        'mobile'     => $mobile,
        'pages'      => isset( $summary['counts']['html_pages'] ) ? (int) $summary['counts']['html_pages'] : 0,
        'unmeasured' => array_values( array_filter( $unmeasured ) ),
        'top'        => $top,
    );
}

/**
 * Passo 1 — pedir a análise.
 */
function atlas_analise_start() {
    if ( ! atlas_analise_enabled() ) {
        wp_send_json_error( array( 'code' => 'indisponivel' ), 503 );
    }
    if ( ! check_ajax_referer( 'atlas_theme_nonce', 'nonce', false ) ) {
        wp_send_json_error( array( 'code' => 'sessao' ), 403 );
    }
    if ( ! empty( $_POST['empresa'] ) ) { // ratoeira para robôs
        wp_send_json_success( array( 'job' => str_repeat( '0', 32 ) ) );
    }
    $site = atlas_diag_normalize_site( isset( $_POST['site'] ) ? sanitize_text_field( wp_unslash( $_POST['site'] ) ) : '' );
    if ( ! $site ) {
        wp_send_json_error( array( 'code' => 'dados' ), 422 );
    }
    if ( ! atlas_analise_rate_ok() ) {
        wp_send_json_error( array( 'code' => 'limite' ), 429 );
    }
    $lang = ( isset( $_POST['lang'] ) && 'en' === $_POST['lang'] ) ? 'en' : 'pt_PT';
    $res  = atlas_analise_request(
        'POST',
        '/v1/audits',
        array(
            'url'     => $site,
            'ref'     => 'home',
            'options' => array(
                'max_pages' => 15,
                'psi_pages' => 1,
                'jev'       => false,
                'full'      => false,
                'formats'   => array(),
                'lang'      => $lang,
            ),
        )
    );
    if ( is_wp_error( $res ) || empty( $res['job_id'] ) ) {
        wp_send_json_error( array( 'code' => 'erro' ), 502 );
    }
    set_transient( 'atlas_an_job_' . $res['job_id'], array( 'site' => $site, 'lang' => $lang ), DAY_IN_SECONDS );
    wp_send_json_success( array( 'job' => $res['job_id'] ) );
}
add_action( 'wp_ajax_atlas_analise_start', 'atlas_analise_start' );
add_action( 'wp_ajax_nopriv_atlas_analise_start', 'atlas_analise_start' );

/**
 * Lê o estado de um pedido nosso; devolve null se o pedido não é conhecido.
 */
function atlas_analise_job( $job ) {
    if ( ! preg_match( '/^[a-f0-9]{32}$/', $job ) || ! get_transient( 'atlas_an_job_' . $job ) ) {
        return null;
    }
    return atlas_analise_request( 'GET', '/v1/audits/' . $job );
}

/**
 * Passo 2 — estado e, no fim, a nota com os três problemas.
 */
function atlas_analise_status() {
    if ( ! atlas_analise_enabled() ) {
        wp_send_json_error( array( 'code' => 'indisponivel' ), 503 );
    }
    $job = isset( $_GET['job'] ) ? sanitize_key( wp_unslash( $_GET['job'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $res = atlas_analise_job( $job );
    if ( null === $res ) {
        wp_send_json_error( array( 'code' => 'dados' ), 404 );
    }
    if ( is_wp_error( $res ) ) {
        wp_send_json_error( array( 'code' => 'erro' ), 502 );
    }
    $out = array(
        'status' => sanitize_key( isset( $res['status'] ) ? $res['status'] : '' ),
        'stage'  => sanitize_text_field( isset( $res['stage'] ) ? $res['stage'] : '' ),
    );
    if ( 'done' === $out['status'] && ! empty( $res['summary'] ) ) {
        $out['result'] = atlas_analise_public_summary( $res['summary'] );
    }
    wp_send_json_success( $out );
}
add_action( 'wp_ajax_atlas_analise_status', 'atlas_analise_status' );
add_action( 'wp_ajax_nopriv_atlas_analise_status', 'atlas_analise_status' );

/**
 * Passo 3 — o visitante deixa o email: recebe a lista completa e nós o contacto.
 */
function atlas_analise_report() {
    if ( ! atlas_analise_enabled() ) {
        wp_send_json_error( array( 'code' => 'indisponivel' ), 503 );
    }
    if ( ! check_ajax_referer( 'atlas_theme_nonce', 'nonce', false ) ) {
        wp_send_json_error( array( 'code' => 'sessao' ), 403 );
    }
    $job     = isset( $_POST['job'] ) ? sanitize_key( wp_unslash( $_POST['job'] ) ) : '';
    $visitor = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    if ( ! is_email( $visitor ) ) {
        wp_send_json_error( array( 'code' => 'dados' ), 422 );
    }
    if ( get_transient( 'atlas_an_sent_' . $job ) ) { // um envio por análise
        wp_send_json_success( array( 'sent' => true ) );
    }
    $res = atlas_analise_job( $job );
    if ( null === $res || is_wp_error( $res ) || empty( $res['summary'] ) ) {
        wp_send_json_error( array( 'code' => 'erro' ), 502 );
    }
    $s      = $res['summary'];
    $en     = isset( $s['lang'] ) && 'en' === $s['lang'];
    $domain = sanitize_text_field( isset( $s['domain'] ) ? $s['domain'] : '' );
    $score  = isset( $s['score'] ) ? (int) round( $s['score'] ) : 0;
    $grade  = sanitize_text_field( isset( $s['grade'] ) ? $s['grade'] : '' );
    $owner  = atlas_analise_owner_email();

    $lines = array();
    foreach ( ( isset( $s['actions'] ) ? (array) $s['actions'] : array() ) as $i => $a ) {
        $lines[] = sprintf(
            "%d. %s [%s]\n   %s",
            $i + 1,
            atlas_analise_text( isset( $a['title'] ) ? $a['title'] : '' ),
            atlas_analise_text( isset( $a['severity_label'] ) ? $a['severity_label'] : '' ),
            atlas_analise_text( isset( $a['fix'] ) ? $a['fix'] : '' )
        );
    }
    $list = implode( "\n\n", $lines );
    $pub  = atlas_analise_public_summary( $s );
    $facts = $en
        ? sprintf( "Technical health: %s (%d/100)\nSpeed on mobile: %s\nPages read: %d\nNot measured in this analysis: %s\n\n", $grade, $score, null === $pub['mobile'] ? 'not measured' : $pub['mobile'] . '/100', $pub['pages'], $pub['unmeasured'] ? implode( ', ', $pub['unmeasured'] ) : '-' )
        : sprintf( "Saúde técnica: %s (%d/100)\nVelocidade no telemóvel: %s\nPáginas lidas: %d\nNão medido nesta análise: %s\n\n", $grade, $score, null === $pub['mobile'] ? 'não medida' : $pub['mobile'] . '/100', $pub['pages'], $pub['unmeasured'] ? implode( ', ', $pub['unmeasured'] ) : '-' );
    $list = $facts . $list;
    $sign = "\n\nLuís Marques\nAtlas Invencível\n" . home_url( '/' );

    if ( $en ) {
        $subject = sprintf( 'Your website analysis: %s, technical health %s (%d/100)', $domain, $grade, $score );
        $intro   = "Hello,\n\nHere is the full list from the free analysis of $domain. Within 24 hours we will also send you a short note with what we would fix first in your case.\n\n";
        $outro   = "\n\nIf you would rather talk it through, just reply to this email.";
    } else {
        $subject = sprintf( 'A análise do seu site: %s, saúde técnica %s (%d/100)', $domain, $grade, $score );
        $intro   = "Olá,\n\nSegue a lista completa da análise gratuita ao $domain. Nas próximas 24 horas enviamos também uma nota curta com o que faríamos primeiro no seu caso.\n\n";
        $outro   = "\n\nSe preferir falar sobre isto, basta responder a este email.";
    }

    $sent = wp_mail( $visitor, $subject, $intro . $list . $outro . $sign, array( 'Reply-To: ' . $owner ) );

    wp_mail(
        $owner,
        sprintf( '[Atlas] Análise pedida: %s — nota %s (%d/100)', $domain, $grade, $score ),
        "Site: $domain\nContacto: $visitor\nNota: $grade ($score/100)\nPedido: $job\n\nFalta enviar a nota das 24 horas.\n\n$list",
        array( 'Reply-To: ' . $visitor )
    );

    if ( ! $sent ) {
        wp_send_json_error( array( 'code' => 'erro' ), 500 );
    }
    set_transient( 'atlas_an_sent_' . $job, 1, DAY_IN_SECONDS );
    wp_send_json_success( array( 'sent' => true ) );
}
add_action( 'wp_ajax_atlas_analise_report', 'atlas_analise_report' );
add_action( 'wp_ajax_nopriv_atlas_analise_report', 'atlas_analise_report' );
