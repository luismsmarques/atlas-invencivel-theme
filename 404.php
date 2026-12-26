<?php
/**
 * Página não encontrada (versão limpa).
 *
 * @package AtlasTheme
 * @since 2.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<div class="ah">
<section class="ah-article">
    <div class="ah-article-in">
        <p class="ah-kind">404</p>
        <h1><?php atlas_te( 'Esta página não existe.', 'This page does not exist.' ); ?></h1>
        <p class="ah-lead"><?php atlas_te( 'Pode ter mudado de sítio ou o endereço pode ter um erro.', 'It may have moved or the address may have a typo.' ); ?></p>
        <p class="ah-404-btns">
            <a class="ah-btn ah-btn-ink" href="<?php echo esc_url( atlas_home_url( '/' ) ); ?>"><?php atlas_te( 'Voltar ao início', 'Back to the home page' ); ?></a>
            <a class="ah-btn ah-btn-line" href="<?php echo esc_url( atlas_home_url( '/' ) . '#trabalho' ); ?>"><?php atlas_te( 'Ver o nosso trabalho', 'See our work' ); ?></a>
        </p>
    </div>
</section>
</div>

<?php
get_footer();
