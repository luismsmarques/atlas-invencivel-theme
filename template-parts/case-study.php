<?php
/**
 * Caso de estudo na versão limpa. Conteúdo em inc/cases/{slug}.php.
 *
 * @package AtlasTheme
 * @since 2.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$c    = atlas_case_current();
$img  = get_template_directory_uri() . '/assets/images/cases/';
$call = function_exists( 'atlas_page_url' ) ? atlas_page_url( array( 'contacto', 'contact', 'contact-2', 'contactos' ) ) : '';
$call = $call ? $call : atlas_home_url( '/#contacto' );
$quote = ! empty( $c['quote_option'] ) ? trim( (string) get_option( $c['quote_option'], '' ) ) : '';
$frame = static function ( $url, $file, $alt, $eager = false ) use ( $img ) {
    printf(
        '<figure class="ah-frame"><div class="ah-frame-bar">%1$s</div><img src="%2$s" alt="%3$s" width="1240" height="775" %4$s decoding="async"></figure>',
        esc_html( strtok( $url, '/' ) ),
        esc_url( $img . $file ),
        esc_attr( $alt ),
        $eager ? 'fetchpriority="high"' : 'loading="lazy"'
    );
};
?>
<div class="ah cs2">

<section class="cs2-hero">
    <div class="ah-w">
        <p class="cs2-back"><a href="<?php echo esc_url( atlas_home_url( '/#trabalho' ) ); ?>">&larr; <?php atlas_te( 'Todos os casos', 'All cases' ); ?></a></p>
        <p class="ah-kind"><?php echo esc_html( $c['name'] . ' · ' . $c['kind'] ); ?></p>
        <h1><?php echo esc_html( $c['title'] ); ?></h1>
        <p class="ah-lead"><?php echo esc_html( $c['lead'] ); ?></p>
        <dl class="cs2-facts">
            <?php foreach ( $c['facts'] as $f ) : ?>
                <div><dt><?php echo esc_html( $f[0] ); ?></dt><dd><?php echo esc_html( $f[1] ); ?></dd></div>
            <?php endforeach; ?>
            <div><dt><?php atlas_te( 'Ver ao vivo', 'See it live' ); ?></dt><dd><a href="<?php echo esc_url( 'https://' . $c['url'] . ( false === strpos( $c['url'], '/' ) ? '/' : '' ) ); ?>" rel="noopener"><?php echo esc_html( strtok( $c['url'], '/' ) ); ?> &rarr;</a></dd></div>
        </dl>
        <?php $frame( $c['url'], $c['cover'], sprintf( atlas_t( 'Página inicial de %s', '%s home page' ), $c['name'] ), true ); ?>
    </div>
</section>

<?php if ( ! empty( $c['stats'] ) ) : ?>
<section class="ah-sec-alt cs2-statband">
    <div class="ah-w">
        <div class="ah-stats">
            <?php foreach ( $c['stats'] as $s ) : ?>
                <div><strong><?php echo esc_html( $s[0] ); ?></strong><span><?php echo esc_html( $s[1] ); ?></span></div>
            <?php endforeach; ?>
        </div>
        <?php if ( ! empty( $c['stats_note'] ) ) : ?><p class="ah-hint"><?php echo esc_html( $c['stats_note'] ); ?></p><?php endif; ?>
    </div>
</section>
<?php endif; ?>

<section class="ah-sec">
    <div class="ah-w cs2-split">
        <h2><?php echo esc_html( $c['problem']['title'] ); ?></h2>
        <div class="cs2-prose">
            <?php foreach ( $c['problem']['text'] as $p ) : ?><p><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
        </div>
    </div>
</section>

<?php foreach ( $c['blocks'] as $i => $b ) : ?>
<section class="ah-sec<?php echo $i % 2 ? '' : ' ah-sec-alt'; ?>">
    <div class="ah-w cs2-block<?php echo $i % 2 ? ' cs2-block-flip' : ''; ?><?php echo empty( $b['image'] ) ? ' cs2-block-solo' : ''; ?>">
        <div>
            <h2><?php echo esc_html( $b['title'] ); ?></h2>
            <p class="cs2-intro"><?php echo esc_html( $b['text'] ); ?></p>
            <ul class="cs2-list">
                <?php foreach ( $b['list'] as $li ) : ?><li><?php echo esc_html( $li ); ?></li><?php endforeach; ?>
            </ul>
        </div>
        <?php
        if ( ! empty( $b['image'] ) ) {
            $frame( $c['url'], $b['image'][0], $b['image'][1] );
        }
        ?>
    </div>
</section>
<?php endforeach; ?>

<section class="ah-sec">
    <div class="ah-w">
        <h2><?php echo esc_html( $c['think']['title'] ); ?></h2>
        <div class="cs2-think">
            <?php foreach ( $c['think']['items'] as $n => $t ) : ?>
                <div><span class="ah-mono"><?php echo esc_html( sprintf( '%02d', $n + 1 ) ); ?></span><h3 class="ah-h3"><?php echo esc_html( $t[0] ); ?></h3><p><?php echo esc_html( $t[1] ); ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="ah-sec ah-sec-alt">
    <div class="ah-w">
        <h2><?php echo esc_html( $c['prompts']['title'] ); ?></h2>
        <p class="ah-lead"><?php echo esc_html( $c['prompts']['note'] ); ?></p>
        <div class="cs2-prompts">
            <?php foreach ( $c['prompts']['items'] as $p ) : ?>
                <figure class="cs2-prompt"><figcaption><?php echo esc_html( $p[0] ); ?></figcaption><blockquote><?php echo esc_html( $p[1] ); ?></blockquote></figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="ah-sec">
    <div class="ah-w">
        <h2><?php echo esc_html( $c['result']['title'] ); ?></h2>
        <div class="cs2-results">
            <?php foreach ( $c['result']['items'] as $r ) : ?>
                <div><h3 class="ah-h3"><?php echo esc_html( $r[0] ); ?></h3><p><?php echo esc_html( $r[1] ); ?></p></div>
            <?php endforeach; ?>
        </div>
        <?php if ( ! empty( $c['links'] ) ) : ?>
            <p class="ah-own-links cs2-links">
                <?php foreach ( $c['links'] as $l ) : ?>
                    <a href="<?php echo esc_url( $l[1] ); ?>" rel="noopener"><?php echo esc_html( $l[0] ); ?> &rarr;</a>
                <?php endforeach; ?>
            </p>
        <?php endif; ?>
        <?php if ( ! empty( $c['more'] ) ) : ?>
            <p class="ah-own-links cs2-links"><a href="<?php echo esc_url( $c['more'][1] ); ?>"><?php echo esc_html( $c['more'][0] ); ?> &rarr;</a></p>
        <?php endif; ?>
        <?php if ( $quote ) : ?>
            <figure class="cs2-quote"><blockquote><?php echo esc_html( $quote ); ?></blockquote><figcaption><?php echo esc_html( $c['quote_by'] ); ?></figcaption></figure>
        <?php endif; ?>
    </div>
</section>

<section class="ah-contact">
    <div class="ah-w cs2-cta">
        <h2><?php echo esc_html( ! empty( $c['cta'] ) ? $c['cta'] : atlas_t( 'Tem um catálogo ou um site por pôr em ordem?', 'Have a catalogue or a website to put in order?' ) ); ?></h2>
        <div class="ah-contact-btns">
            <a class="ah-btn ah-btn-blue" href="<?php echo esc_url( $call ); ?>"><?php atlas_te( 'Marcar uma primeira conversa', 'Book a first conversation' ); ?></a>
            <a class="ah-btn ah-btn-ghost" href="<?php echo esc_url( atlas_home_url( '/#analise' ) ); ?>"><?php atlas_te( 'Analisar o meu site grátis', 'Analyse my website for free' ); ?></a>
        </div>
    </div>
</section>

</div>
