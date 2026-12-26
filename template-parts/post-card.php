<?php
/**
 * Cartão de artigo do blog (versão limpa) — usado na página inicial e na listagem.
 *
 * @package AtlasTheme
 * @since 2.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$atlas_cats = get_the_category();
?>
<a class="ah-card" href="<?php the_permalink(); ?>">
    <span class="ah-card-img"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); } ?></span>
    <?php if ( $atlas_cats ) : ?>
        <span class="ah-card-cat"><?php echo esc_html( $atlas_cats[0]->name ); ?></span>
    <?php endif; ?>
    <span class="ah-h3"><?php the_title(); ?></span>
    <span class="ah-card-meta"><?php echo esc_html( get_the_date() ); ?> &middot; <?php echo esc_html( atlas_reading_time() ); ?></span>
</a>
