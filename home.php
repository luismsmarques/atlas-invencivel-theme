<?php
/**
 * Blog — listagem de artigos (versão limpa). Serve também as categorias.
 *
 * @package AtlasTheme
 * @since 2.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( empty( $atlas_blog_embedded ) ) {
    get_header();
}

$atlas_blog_url = atlas_blog_url() ? atlas_blog_url() : atlas_home_url( '/' );
$atlas_cats     = get_categories( array( 'hide_empty' => true ) );
$atlas_current  = is_category() ? get_queried_object_id() : 0;
$atlas_first    = ! is_paged();
?>

<div class="ah">

<section class="ah-blog">
    <div class="ah-w">
        <h1><?php echo is_category() ? esc_html( single_cat_title( '', false ) ) : ( is_archive() ? esc_html( wp_strip_all_tags( get_the_archive_title() ) ) : 'Blog' ); ?></h1>
        <p class="ah-lead"><?php atlas_te( 'O que aprendemos a construir sites, lojas e automações para negócios pequenos.', 'What we learn building websites, stores and automation for small businesses.' ); ?></p>

        <?php if ( $atlas_cats ) : ?>
            <nav class="ah-filters" aria-label="<?php echo esc_attr( atlas_t( 'Temas', 'Topics' ) ); ?>">
                <a href="<?php echo esc_url( $atlas_blog_url ); ?>"<?php echo $atlas_current ? '' : ' class="is-current" aria-current="page"'; ?>><?php atlas_te( 'Todos', 'All' ); ?></a>
                <?php foreach ( $atlas_cats as $atlas_cat ) : ?>
                    <a href="<?php echo esc_url( get_category_link( $atlas_cat ) ); ?>"<?php echo $atlas_current === $atlas_cat->term_id ? ' class="is-current" aria-current="page"' : ''; ?>><?php echo esc_html( $atlas_cat->name ); ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>

        <?php if ( have_posts() ) : ?>
            <?php
            if ( $atlas_first ) :
                the_post();
                $atlas_c = get_the_category();
                ?>
                <a class="ah-featured" href="<?php the_permalink(); ?>">
                    <span class="ah-card-img"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } ?></span>
                    <span>
                        <?php if ( $atlas_c ) : ?><span class="ah-card-cat"><?php echo esc_html( $atlas_c[0]->name ); ?></span><?php endif; ?>
                        <h2><?php the_title(); ?></h2>
                        <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
                        <span class="ah-card-meta"><?php echo esc_html( get_the_date() ); ?> &middot; <?php echo esc_html( atlas_reading_time() ); ?> &middot; <?php the_author(); ?></span>
                    </span>
                </a>
            <?php endif; ?>

            <?php if ( have_posts() ) : ?>
                <div class="ah-g3">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        get_template_part( 'template-parts/post', 'card' );
                    endwhile;
                    ?>
                </div>
            <?php endif; ?>

            <?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '&larr;', 'next_text' => '&rarr;' ) ); ?>
        <?php else : ?>
            <p class="ah-empty"><?php atlas_te( 'Ainda não há artigos publicados.', 'No articles published yet.' ); ?></p>
        <?php endif; ?>
    </div>
</section>

<?php get_template_part( 'template-parts/blog', 'cta' ); ?>

</div>

<?php
if ( empty( $atlas_blog_embedded ) ) {
    get_footer();
}
