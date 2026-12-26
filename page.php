<?php
/**
 * Página genérica (versão limpa).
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

<?php
while ( have_posts() ) :
    the_post();
    ?>
    <article <?php post_class( 'ah-article' ); ?>>
        <div class="ah-article-in">
            <h1><?php the_title(); ?></h1>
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
?>

</div>

<?php
get_footer();
