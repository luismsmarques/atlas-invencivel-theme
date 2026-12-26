<?php
/**
 * Artigo do blog (versão limpa).
 *
 * @package AtlasTheme
 * @since 2.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<div class="ah">

<?php
while ( have_posts() ) :
    the_post();
    $atlas_c = get_the_category();
    ?>
    <article <?php post_class( 'ah-article' ); ?>>
        <div class="ah-article-in">
            <?php if ( $atlas_c ) : ?>
                <a class="ah-card-cat" href="<?php echo esc_url( get_category_link( $atlas_c[0] ) ); ?>"><?php echo esc_html( $atlas_c[0]->name ); ?></a>
            <?php endif; ?>
            <h1><?php the_title(); ?></h1>
            <p class="ah-card-meta"><?php echo esc_html( get_the_date() ); ?> &middot; <?php echo esc_html( atlas_reading_time() ); ?> &middot; <?php the_author(); ?></p>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="ah-article-feature"><?php the_post_thumbnail( 'large' ); ?></div>
            <?php endif; ?>

            <div class="ah-prose">
                <?php
                the_content();
                wp_link_pages();
                ?>
            </div>
        </div>
    </article>
    <?php
endwhile;

get_template_part( 'template-parts/blog', 'cta' );
?>

</div>

<?php
get_footer();
