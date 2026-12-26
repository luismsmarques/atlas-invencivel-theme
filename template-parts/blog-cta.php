<?php
/**
 * Fecho das páginas do blog: as duas ações da página inicial.
 *
 * @package AtlasTheme
 * @since 2.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<section class="ah-cta">
    <div class="ah-w">
        <h2><?php atlas_te( 'Tem um problema parecido no seu negócio?', 'Got a similar problem in your business?' ); ?></h2>
        <div><div>
            <a class="ah-btn ah-btn-blue" href="<?php echo esc_url( atlas_home_url( '/' ) . '#analise' ); ?>"><?php atlas_te( 'Analisar o meu site grátis', 'Analyse my website for free' ); ?></a>
            <a class="ah-btn ah-btn-ink" href="<?php echo esc_url( function_exists( 'atlas_booking_page_url' ) ? atlas_booking_page_url() : atlas_home_url( '/' ) . '#contacto' ); ?>"><?php atlas_te( 'Marcar uma primeira conversa', 'Book a first conversation' ); ?></a>
        </div></div>
    </div>
</section>
