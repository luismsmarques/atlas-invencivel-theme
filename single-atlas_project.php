<?php
/**
 * Single Project Template — Case Study (Atlas Invencível 2026)
 *
 * @package AtlasTheme
 * @since 2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Casos na versão limpa: conteúdo em inc/cases/{slug}.php.
if ( function_exists( 'atlas_case_current' ) && atlas_case_current() ) {
    get_header();
    get_template_part( 'template-parts/case-study' );
    get_footer();
    return;
}

get_header();

while ( have_posts() ) :
    the_post();

    $cs_id           = get_the_ID();
    $cs_category     = get_post_meta( $cs_id, '_atlas_project_category', true );
    $cs_client       = get_post_meta( $cs_id, '_atlas_project_client', true );
    $cs_date         = get_post_meta( $cs_id, '_atlas_project_date', true );
    $cs_technologies = get_post_meta( $cs_id, '_atlas_project_technologies', true );
    $cs_challenges   = get_post_meta( $cs_id, '_atlas_project_challenges', true );
    $cs_solutions    = get_post_meta( $cs_id, '_atlas_project_solutions', true );
    $cs_results      = get_post_meta( $cs_id, '_atlas_project_results', true );
    $cs_url          = get_post_meta( $cs_id, '_atlas_project_url', true );
    $cs_gallery      = get_post_meta( $cs_id, '_atlas_project_gallery', true );
    $cs_status       = get_post_meta( $cs_id, '_atlas_project_status', true );

    // Build tag list from the category (split on / and ,).
    $cs_tags = array();
    if ( $cs_category ) {
        $cs_tags = array_filter( array_map( 'trim', preg_split( '#[/,]#', $cs_category ) ) );
    }

    // Gallery image URLs.
    $cs_gallery_urls = array();
    if ( ! empty( $cs_gallery ) ) {
        foreach ( array_map( 'trim', explode( ',', $cs_gallery ) ) as $cs_img_id ) {
            if ( is_numeric( $cs_img_id ) ) {
                $cs_src = wp_get_attachment_image_url( $cs_img_id, 'large' );
                if ( $cs_src ) {
                    $cs_gallery_urls[] = $cs_src;
                }
            }
        }
    }

    // Theme-bundled image fallback — reuse the PT slug so EN translations share images.
    $cs_img_slug = get_post_field( 'post_name', $cs_id );
    if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_default_language' ) ) {
        $cs_pt_id = pll_get_post( $cs_id, pll_default_language() );
        if ( $cs_pt_id ) {
            $cs_img_slug = get_post_field( 'post_name', $cs_pt_id );
        }
    }
    $cs_img_slug = preg_replace( '/-en$/', '', $cs_img_slug );
    $cs_local = atlas_project_local_images( $cs_img_slug );

    // Cover: featured image first, then local cover.
    $cs_cover_url = has_post_thumbnail() ? get_the_post_thumbnail_url( $cs_id, 'atlas-project-large' ) : $cs_local['cover'];

    // Gallery: WP gallery first, then local shots.
    if ( empty( $cs_gallery_urls ) ) {
        $cs_gallery_urls = $cs_local['shots'];
    }

    // Domain shown in the browser-mockup bar.
    $cs_domain = $cs_url ? preg_replace( '#^www\.#', '', (string) wp_parse_url( $cs_url, PHP_URL_HOST ) ) : '';

    // Case number based on menu order / fallback to a short hash of the ID.
    $cs_number = get_post_field( 'menu_order', $cs_id );
    $cs_number = $cs_number ? (int) $cs_number : ( $cs_id % 1000 );
    ?>

    <?php
    $cs_call  = function_exists( 'atlas_booking_page_url' ) ? atlas_booking_page_url() : atlas_home_url( '/#contacto' );
    $cs_frame = static function ( $domain, $src, $eager = false ) {
        printf(
            '<figure class="ah-frame"><div class="ah-frame-bar">%1$s</div><img src="%2$s" alt="" %3$s decoding="async"></figure>',
            esc_html( $domain ),
            esc_url( $src ),
            $eager ? 'fetchpriority="high"' : 'loading="lazy"'
        );
    };
    $cs_facts = array_filter(
        array(
            atlas_t( 'Função', 'Role' )  => $cs_client,
            atlas_t( 'Ano', 'Year' )     => $cs_date ? $cs_date : get_the_date( 'Y' ),
            atlas_t( 'Estado', 'Status' ) => $cs_status ? ltrim( $cs_status, '● ' ) : atlas_t( 'em produção', 'in production' ),
        )
    );
    ?>
    <div class="ah cs2">
    <article <?php post_class(); ?>>

        <section class="cs2-hero">
            <div class="ah-w">
                <p class="cs2-back"><a href="<?php echo esc_url( atlas_home_url( '/#projetos' ) ); ?>">&larr; <?php atlas_te( 'Todos os projetos', 'All projects' ); ?></a></p>
                <?php if ( $cs_tags ) : ?><p class="ah-kind"><?php echo esc_html( implode( ' · ', $cs_tags ) ); ?></p><?php endif; ?>
                <h1><?php the_title(); ?></h1>
                <?php if ( has_excerpt() ) : ?><p class="ah-lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
                <dl class="cs2-facts">
                    <?php foreach ( $cs_facts as $cs_k => $cs_v ) : ?>
                        <div><dt><?php echo esc_html( $cs_k ); ?></dt><dd><?php echo esc_html( $cs_v ); ?></dd></div>
                    <?php endforeach; ?>
                    <?php if ( $cs_url ) : ?>
                        <div><dt><?php atlas_te( 'Ver ao vivo', 'See it live' ); ?></dt><dd><a href="<?php echo esc_url( $cs_url ); ?>" rel="noopener"><?php echo esc_html( $cs_domain ); ?> &rarr;</a></dd></div>
                    <?php endif; ?>
                </dl>
                <?php
                if ( $cs_cover_url ) {
                    $cs_frame( $cs_domain, $cs_cover_url, true );
                }
                ?>
            </div>
        </section>

        <?php if ( $cs_challenges ) : ?>
        <section class="ah-sec ah-sec-alt">
            <div class="ah-w cs2-split">
                <h2><?php atlas_te( 'O desafio', 'The challenge' ); ?></h2>
                <div class="cs2-prose"><?php echo wp_kses_post( wpautop( $cs_challenges ) ); ?></div>
            </div>
        </section>
        <?php endif; ?>

        <?php if ( trim( get_the_content() ) ) : ?>
        <section class="ah-sec">
            <div class="ah-w cs2-split">
                <h2><?php atlas_te( 'A abordagem', 'The approach' ); ?></h2>
                <div class="cs2-prose"><?php the_content(); ?></div>
            </div>
        </section>
        <?php endif; ?>

        <?php if ( $cs_solutions || ! empty( $cs_gallery_urls ) ) : ?>
        <section class="ah-sec ah-sec-alt">
            <div class="ah-w">
                <div class="cs2-split">
                    <h2><?php atlas_te( 'A solução', 'The solution' ); ?></h2>
                    <div class="cs2-prose"><?php echo wp_kses_post( wpautop( (string) $cs_solutions ) ); ?></div>
                </div>
                <?php if ( ! empty( $cs_gallery_urls ) ) : ?>
                    <div class="cs2-gallery">
                        <?php
                        foreach ( $cs_gallery_urls as $cs_shot ) {
                            $cs_frame( $cs_domain, $cs_shot );
                        }
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if ( $cs_technologies ) : ?>
        <section class="ah-sec">
            <div class="ah-w cs2-split">
                <h2><?php atlas_te( 'Tecnologia', 'Technology' ); ?></h2>
                <div class="cs2-prose"><p><?php echo esc_html( $cs_technologies ); ?></p></div>
            </div>
        </section>
        <?php endif; ?>

        <?php if ( $cs_results ) : ?>
        <section class="ah-sec ah-sec-alt">
            <div class="ah-w cs2-split">
                <h2><?php atlas_te( 'O resultado', 'The result' ); ?></h2>
                <div class="cs2-prose"><?php echo wp_kses_post( wpautop( $cs_results ) ); ?></div>
            </div>
        </section>
        <?php endif; ?>

        <section class="ah-contact">
            <div class="ah-w cs2-cta">
                <h2><?php atlas_te( 'Tem um projeto parecido em mente?', 'Have a similar project in mind?' ); ?></h2>
                <div class="ah-contact-btns">
                    <a class="ah-btn ah-btn-blue" href="<?php echo esc_url( $cs_call ); ?>"><?php atlas_te( 'Marcar uma primeira conversa', 'Book a first conversation' ); ?></a>
                    <a class="ah-btn ah-btn-ghost" href="<?php echo esc_url( atlas_home_url( '/#analise' ) ); ?>"><?php atlas_te( 'Analisar o meu site grátis', 'Analyse my website for free' ); ?></a>
                </div>
            </div>
        </section>

    </article>
    </div>

    <?php
endwhile;

get_footer();
