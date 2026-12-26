<?php
/**
 * Consentimento de cookies, páginas legais e limpeza de dados antigos.
 *
 * O Google Analytics (Site Kit) deixa de ser impresso pelo servidor e só é carregado
 * no navegador depois de o visitante aceitar. Funciona com páginas em cache, porque a
 * decisão é lida no navegador e não no servidor.
 *
 * @package AtlasTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Identificador da etiqueta Google configurada no Site Kit, ou vazio.
 */
function atlas_consent_tag_id() {
    $s = get_option( 'googlesitekit_analytics-4_settings' );
    if ( ! is_array( $s ) ) {
        return '';
    }
    foreach ( array( 'googleTagID', 'measurementID' ) as $k ) {
        if ( ! empty( $s[ $k ] ) && preg_match( '/^[A-Z]{1,3}-[A-Z0-9]+$/', $s[ $k ] ) ) {
            return $s[ $k ];
        }
    }
    return '';
}

// O Site Kit não imprime a etiqueta; quem a carrega é o consent.js, depois do «aceitar».
add_filter( 'googlesitekit_analytics-4_tag_blocked', '__return_true' );
add_action(
    'wp_enqueue_scripts',
    function () {
        wp_dequeue_script( 'google_gtagjs' );
        wp_deregister_script( 'google_gtagjs' );
        if ( atlas_consent_tag_id() ) {
            wp_enqueue_script( 'atlas-consent', ATLAS_THEME_URI . '/assets/js/consent.js', array(), atlas_asset_ver( '/assets/js/consent.js' ), true );
        }
    },
    999
);

/**
 * Endereço da página de privacidade ou de termos na língua ativa.
 */
function atlas_legal_url( $which ) {
    $slug = 'terms' === $which ? 'terms-and-conditions' : 'privacy-policy';
    $page = get_page_by_path( $slug );
    if ( ! $page || 'publish' !== $page->post_status ) {
        return '';
    }
    $id = $page->ID;
    if ( function_exists( 'pll_get_post' ) && function_exists( 'atlas_lang' ) ) {
        $tr = pll_get_post( $id, atlas_lang() );
        if ( $tr && 'publish' === get_post_status( $tr ) ) {
            $id = $tr;
        }
    }
    return get_permalink( $id );
}

add_action(
    'wp_footer',
    function () {
        $id = atlas_consent_tag_id();
        if ( ! $id ) {
            return;
        }
        $privacy = atlas_legal_url( 'privacy' );
        ?>
        <div class="atlas-consent" id="atlas-consent" role="dialog" aria-live="polite" aria-label="<?php echo esc_attr( atlas_t( 'Aviso de cookies', 'Cookie notice' ) ); ?>" data-ga="<?php echo esc_attr( $id ); ?>" hidden>
            <p>
                <?php atlas_te( 'Usamos o Google Analytics para perceber como o site é usado. Só o ativamos se aceitar.', 'We use Google Analytics to understand how the site is used. We only turn it on if you accept.' ); ?>
                <?php if ( $privacy ) : ?>
                    <a href="<?php echo esc_url( $privacy ); ?>"><?php atlas_te( 'Política de privacidade', 'Privacy policy' ); ?></a>
                <?php endif; ?>
            </p>
            <div class="atlas-consent-btns">
                <button type="button" data-consent="no"><?php atlas_te( 'Recusar', 'Decline' ); ?></button>
                <button type="button" data-consent="yes"><?php atlas_te( 'Aceitar', 'Accept' ); ?></button>
            </div>
        </div>
        <?php
    },
    5
);

/**
 * Limpeza diária: marcações cuja conversa foi há mais de 12 meses e trincos de horários passados.
 */
add_action(
    'init',
    function () {
        if ( ! wp_next_scheduled( 'atlas_retention_cleanup' ) ) {
            wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'atlas_retention_cleanup' );
        }
    }
);

add_action(
    'atlas_retention_cleanup',
    function () {
        global $wpdb;
        $limit = time() - YEAR_IN_SECONDS;
        $old   = get_posts(
            array(
                'post_type'      => 'atlas_booking',
                'post_status'    => 'any',
                'posts_per_page' => 50,
                'fields'         => 'ids',
                'meta_query'     => array(
                    array(
                        'key'     => '_atlas_start',
                        'value'   => $limit,
                        'compare' => '<',
                        'type'    => 'NUMERIC',
                    ),
                ),
            )
        );
        foreach ( $old as $id ) {
            wp_delete_post( $id, true );
        }
        $locks = $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE 'atlas\\_bk\\_lock\\_%'" );
        foreach ( $locks as $name ) {
            $ts = (int) substr( $name, strlen( 'atlas_bk_lock_' ) );
            if ( $ts && $ts < time() - DAY_IN_SECONDS ) {
                delete_option( $name );
            }
        }
    }
);

// Sem pré-ligações a domínios da Google antes do consentimento.
add_filter(
    'wp_resource_hints',
    function ( $urls ) {
        return array_values(
            array_filter(
                (array) $urls,
                function ( $u ) {
                    $href = is_array( $u ) ? ( isset( $u['href'] ) ? $u['href'] : '' ) : $u;
                    return false === strpos( (string) $href, 'googletagmanager.com' ) && false === strpos( (string) $href, 'google-analytics.com' );
                }
            )
        );
    },
    99
);
