<?php
/**
 * Resultados de pesquisa (versão limpa).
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
<section class="ah-blog">
    <div class="ah-w">
        <h1><?php echo esc_html( sprintf( atlas_t( 'Pesquisa: %s', 'Search: %s' ), get_search_query() ) ); ?></h1>
        <?php if ( have_posts() ) : ?>
            <ul class="ah-results">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p></li>
                <?php endwhile; ?>
            </ul>
            <?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '&larr;', 'next_text' => '&rarr;' ) ); ?>
        <?php else : ?>
            <p class="ah-empty"><?php atlas_te( 'Sem resultados. Experimente outras palavras.', 'No results. Try other words.' ); ?></p>
        <?php endif; ?>
    </div>
</section>
</div>

<?php
get_footer();
