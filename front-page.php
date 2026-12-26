<?php
/**
 * Página inicial — Atlas Invencível 2027, versão limpa (bilingue PT/EN).
 *
 * Página branca, uma só cor de destaque e as capturas reais dos trabalhos.
 * Duas ações com o mesmo peso: analisar o site grátis e marcar uma conversa.
 * Estilos em assets/css/home.css; análise em inc/analysis.php.
 *
 * @package AtlasTheme
 * @since 2.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$atlas_email = get_option( 'atlas_contact_email', get_option( 'admin_email' ) );

// Página de contacto na língua ativa; recai no email se não existir.
$atlas_contact_page = function_exists( 'atlas_page_url' )
    ? atlas_page_url( array( 'contacto', 'contact', 'contact-2', 'contactos' ) )
    : '';
if ( ! $atlas_contact_page || $atlas_contact_page === atlas_home_url( '/' ) ) {
    $atlas_contact_page = 'mailto:' . $atlas_email;
}
$atlas_privacy = function_exists( 'atlas_page_url' ) ? atlas_page_url( array( 'privacy-policy', 'politica-de-privacidade', 'privacy-policy-2' ) ) : '';
if ( $atlas_privacy === atlas_home_url( '/' ) ) {
    $atlas_privacy = '';
}

$atlas_img        = get_template_directory_uri() . '/assets/images';
$atlas_live       = function_exists( 'atlas_analise_enabled' ) && atlas_analise_enabled();
$atlas_leme_url   = get_option( 'atlas_leme_url', 'https://leme.base44.app/' );
$atlas_blog_url = function_exists( 'atlas_blog_url' ) ? atlas_blog_url() : '';
$atlas_diag_state = isset( $_GET['diagnostico'] ) ? sanitize_key( wp_unslash( $_GET['diagnostico'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

/* ---------- Conteúdo ---------- */

$atlas_stats = array(
    array( '16', atlas_t( 'anos a construir para a web', 'years building for the web' ) ),
    array( atlas_t( '+100 mil', '100k+' ), atlas_t( 'visitas por mês nos sites que gerimos', 'monthly visits on the sites we run' ) ),
    array( '+5', atlas_t( 'lojas online desenvolvidas e a funcionar', 'online stores built and running' ) ),
    array( '24 h', atlas_t( 'para responder e enviar a proposta', 'to reply and send the proposal' ) ),
);

$atlas_needs = array(
    array( atlas_t( 'Não tenho site', 'I have no website' ), atlas_t( 'Ver Academia Longboard', 'See Academia Longboard' ), '#caso-longboard' ),
    array( atlas_t( 'Quero vender online', 'I want to sell online' ), atlas_t( 'Ver Attitude Waves', 'See Attitude Waves' ), '#caso-attitude' ),
    array( atlas_t( 'O meu site não traz clientes', 'My website brings no customers' ), atlas_t( 'Ver Up and Go SUP', 'See Up and Go SUP' ), '#caso-upandgo' ),
    array( atlas_t( 'Quero automatizar tarefas', 'I want to automate tasks' ), atlas_t( 'Ver as nossas lojas', 'See our own stores' ), '#projetos' ),
);

// Casos de clientes. "metric" vazio esconde a linha do resultado.
$atlas_cases = array(
    array(
        'id'     => 'caso-attitude',
        'name'   => 'Attitude Waves',
        'url'    => 'attitudewaves.com',
        'case'   => 'attitude-waves',
        'image'  => 'attitude-waves.jpg',
        'kind'   => atlas_t( 'Surf shop · loja Shopify', 'Surf shop · Shopify store' ),
        'text'   => atlas_t( 'Uma surf shop com produtos de cinco fornecedores, que agora vende online só o que tem stock real, verificado nos portais de cada um.', 'A surf shop carrying products from five suppliers, now selling online only what is really in stock, checked against each supplier portal.' ),
        'before' => atlas_t( 'antes: só loja física', 'before: physical shop only' ),
        'metric' => atlas_t( '369 produtos online', '369 products online' ),
    ),
    array(
        'id'     => 'caso-longboard',
        'name'   => 'Academia Longboard',
        'url'    => 'academialongboard.com',
        'case'   => 'academia-longboard',
        'image'  => 'academia-longboard.jpg',
        'kind'   => atlas_t( 'Academia de longboard · site', 'Longboard academy · website' ),
        'text'   => atlas_t( 'Uma academia em Vila do Conde que precisava de um sítio na internet para reunir a sua informação e receber novos contactos e inscrições.', 'An academy in Vila do Conde that needed a place online to gather its information and receive new contacts and sign-ups.' ),
        'before' => atlas_t( 'antes: sem site', 'before: no website' ),
        'metric' => atlas_t( 'contactos e inscrições', 'contacts and sign-ups' ),
    ),
    array(
        'id'     => 'caso-eos',
        'name'   => 'Expressions of Strength',
        'url'    => 'expressionsofstrength.com',
        'case'   => 'expressions-of-strength',
        'image'  => 'expressions-of-strength.jpg',
        'kind'   => atlas_t( 'Coaching de força · site', 'Strength coaching · website' ),
        'text'   => atlas_t( 'Um treinador com o serviço, os preços e os textos definidos, mas sem um site para vender o seu coaching de força 1:1.', 'A coach with the service, pricing and copy defined, but no website to sell his 1:1 strength coaching.' ),
        'before' => atlas_t( 'antes: sem site', 'before: no website' ),
        'metric' => atlas_t( 'no ar em 4 horas', 'live in 4 hours' ),
    ),
    array(
        'id'     => 'caso-upandgo',
        'name'   => 'Up and Go SUP',
        'url'    => 'upandgosup.com',
        'case'   => 'up-and-go-sup',
        'image'  => 'up-and-go-sup.jpg',
        'kind'   => atlas_t( 'Escola de surf e stand up paddle · site e SEO', 'Surf and stand up paddle school · website and SEO' ),
        'text'   => atlas_t( 'Uma escola de surf e stand up paddle. Tratamos do site há um ano e estamos a trabalhar a sua presença no Google.', 'A surf and stand up paddle school. We have looked after the website for a year and are working on its presence on Google.' ),
        'before' => atlas_t( 'connosco há 1 ano', 'with us for 1 year' ),
        'metric' => get_option( 'atlas_case_upandgo_metric', atlas_t( 'posição média 2,1 para «surf vila do conde»', 'average position 2.1 for "surf vila do conde"' ) ),
    ),
);

$atlas_steps = array(
    array(
        atlas_t( 'Primeira conversa', 'First conversation' ),
        atlas_t( 'sem compromisso', 'no commitment' ),
        atlas_t( 'Ouvimos o que precisa e fazemos as perguntas que ninguém fez. Fica a saber se o podemos ajudar e como.', 'We listen to what you need and ask the questions nobody asked. You find out whether we can help and how.' ),
        atlas_t( 'Uma resposta clara: se o podemos ajudar e como', 'A clear answer: whether we can help and how' ),
    ),
    array(
        atlas_t( 'Diagnóstico', 'Diagnosis' ),
        atlas_t( 'o problema real', 'the real problem' ),
        atlas_t( 'Analisamos o seu negócio e o que já tem online. Às vezes quem pede um site completo precisa só de uma página. Dizemos-lho.', 'We look at your business and what you already have online. Sometimes whoever asks for a full website only needs one page. We tell you.' ),
        atlas_t( 'O problema por escrito, e o que não precisa de fazer', 'The problem in writing, and what you do not need to do' ),
    ),
    array(
        atlas_t( 'Proposta', 'Proposal' ),
        atlas_t( 'em 24 h', 'within 24 h' ),
        atlas_t( 'Um documento com o que vamos construir, porquê, em que data e por quanto. O preço é fechado e não muda a meio.', 'A document with what we will build, why, by when and for how much. The price is fixed and does not change midway.' ),
        atlas_t( 'Proposta em PDF com preço fechado', 'PDF proposal with a fixed price' ),
    ),
    array(
        atlas_t( 'Entrega', 'Delivery' ),
        atlas_t( 'a funcionar', 'up and running' ),
        atlas_t( 'Construímos, pomos no ar e explicamos a quem vai usar. Ficamos por perto depois do lançamento.', 'We build it, put it live and explain it to whoever will use it. We stay close after launch.' ),
        atlas_t( 'O trabalho no ar, explicado a quem o vai usar', 'The work live, explained to whoever will use it' ),
    ),
);

// Ligação «Ler o caso» de um projeto próprio, quando o caso está publicado.
$atlas_case_link = static function ( $slug, $label = '' ) {
    $url = function_exists( 'atlas_case_url' ) ? atlas_case_url( $slug ) : '';
    return $url ? array( array( $label ? $label : atlas_t( 'Ler o caso', 'Read the case' ), $url ) ) : array();
};

// Projetos próprios: nome, endereço, captura, texto e ligações extra.
$atlas_own = array(
    array( 'Loja dos Patudos', 'lojadospatudos.com', 'loja-dos-patudos.jpg', atlas_t( 'Prendas com a foto do animal. Prova: um estúdio onde o cliente vê o produto antes de comprar, produção automática e uma operação gerida com agentes de IA.', 'Gifts with your pet\'s photo. Proof: a studio where the customer sees the product before buying, automated production and an operation run with AI agents.' ), $atlas_case_link( 'loja-dos-patudos' ) ),
    array( 'Desejos Personalizados', 'desejos-personalizados.pt', 'desejos-personalizados.jpg', atlas_t( 'Prendas com as fotos da família. Prova: uma marca que vendia só pelo Facebook relançada em loja própria, com a mesma tecnologia a servir duas marcas.', 'Gifts with family photos. Proof: a brand that sold only through Facebook relaunched in its own store, with the same technology serving two brands.' ), $atlas_case_link( 'desejos-personalizados' ) ),
    array(
        'Super Portistas',
        'superportistas.pt',
        'super-portistas.jpg',
        atlas_t( 'Site e app de adeptos. Prova: conteúdo publicado automaticamente com IA, um WordPress que aguenta os dias de jogo e uma app nas duas lojas.', 'Fan site and app. Proof: content published automatically with AI, a WordPress that holds up on match days and an app in both stores.' ),
        array_merge(
            $atlas_case_link( 'super-portistas' ),
            $atlas_case_link( 'app-super-portistas', atlas_t( 'Caso da app', 'App case' ) ),
            array(
                array( 'App Store', 'https://apps.apple.com/pt/app/super-portistas-adeptos/id6819623796' ),
                array( 'Google Play', 'https://play.google.com/store/apps/details?id=pt.superportistas.app' ),
            )
        ),
    ),
    array( 'É Golo', 'egolo.pt', 'e-golo.jpg', atlas_t( 'Futebol português ao minuto. Prova: dados em tempo real, cartões para redes sociais gerados sozinhos e o mesmo motor a servir vários sites.', 'Portuguese football by the minute. Proof: real-time data, social cards generated on their own and the same engine serving several sites.' ), $atlas_case_link( 'e-golo' ) ),
);

// «Também construímos»: nome, endereço e logótipo (em assets/images/logos; vazio mostra a inicial).
$atlas_also = array(
    array( 'Lotarias.pt', 'https://lotarias.pt/', 'lotarias.png' ),
    array( 'How To Invest', 'https://howtoinvest.pro/', 'how-to-invest.png' ),
    array( 'ReadyCV', 'https://readycv.pro/', 'readycv.png' ),
    array( 'DoxKit', 'https://doxkit.net/', 'doxkit.png' ),
    array( 'ToS Summarizer', 'https://tos.atlasinvencivel.pt/', 'tos-summarizer.svg' ),
    array( 'VibeSell', 'https://vibesell.atlasinvencivel.pt/', 'vibesell.svg' ),
    array( 'Photo Creator', get_option( 'atlas_photo_creator_url', 'https://photocreator.app/' ), 'photo-creator.svg' ),
);

$atlas_faq = array(
    array( atlas_t( 'Quanto custa?', 'How much does it cost?' ), atlas_t( 'Depende do problema, por isso não temos tabela. Depois da primeira conversa recebe uma proposta com preço fechado, que não muda a meio.', 'It depends on the problem, so we have no price list. After the first conversation you get a proposal with a fixed price that does not change midway.' ) ),
    array( atlas_t( 'Quanto tempo demora?', 'How long does it take?' ), atlas_t( 'Depende do projeto. A proposta chega em 24 horas e traz a data de entrega, com as etapas pelo meio.', 'It depends on the project. The proposal arrives within 24 hours and includes the delivery date, with the milestones in between.' ) ),
    array( atlas_t( 'Já tenho site. Tenho de começar do zero?', 'I already have a website. Do I have to start over?' ), atlas_t( 'Nem sempre. A análise gratuita mostra o estado do site, e a nossa nota em 24 horas diz-lhe se compensa corrigir o que tem ou refazer.', 'Not always. The free analysis shows the state of the site, and our note within 24 hours tells you whether it pays to fix what you have or rebuild.' ) ),
    array( atlas_t( 'Onde fica alojado o site?', 'Where is the website hosted?' ), atlas_t( 'Como preferir. Tratamos nós do alojamento, ou instalamos tudo no alojamento que já tem.', 'As you prefer. We take care of hosting, or we install everything on the hosting you already have.' ) ),
    array( atlas_t( 'Com quem vou falar?', 'Who will I talk to?' ), atlas_t( 'Com quem constrói. Somos um estúdio pequeno, de propósito, sem intermediários.', 'With the person who builds. We are a small studio, on purpose, with no middlemen.' ) ),
);

// Artigos recentes (sem o artigo de exemplo do WordPress).
$atlas_posts = array_filter(
    get_posts( array( 'numberposts' => 4, 'suppress_filters' => false ) ),
    static function ( $p ) {
        return ! in_array( $p->post_name, array( 'hello-world', 'ola-mundo' ), true );
    }
);
$atlas_posts = array_slice( $atlas_posts, 0, 3 );

/**
 * Moldura de navegador à volta de uma captura.
 */
$atlas_frame = static function ( $url, $file, $alt, $class = '' ) use ( $atlas_img ) {
    printf(
        '<figure class="ah-frame %4$s"><div class="ah-frame-bar">%1$s</div><img src="%2$s" alt="%3$s" width="1240" height="775" loading="lazy" decoding="async"></figure>',
        esc_html( $url ),
        esc_url( $atlas_img . '/cases/' . $file ),
        esc_attr( $alt ),
        esc_attr( $class )
    );
};
?>

<div class="ah">

<section class="ah-hero" id="home">
    <div class="ah-w ah-hero-in">
        <div class="ah-hero-text">
            <h1><?php atlas_te( 'Construímos o site, a loja ou a automação de que o seu negócio precisa mesmo.', 'We build the website, online store or automation your business actually needs.' ); ?></h1>
            <p class="ah-lead"><?php atlas_te( 'Começamos por perceber o problema real, que nem sempre é o que nos pedem. Em 24 horas recebe uma proposta escrita, com preço fechado.', 'We start by finding the real problem, which is not always what was asked for. Within 24 hours you get a written proposal with a fixed price.' ); ?></p>

            <div class="ah-actions">
                <?php if ( $atlas_live ) : ?>
                    <form class="ah-urlform" action="#analise" method="get" data-atlas-analise-open>
                        <label class="screen-reader-text" for="ah-hero-site"><?php atlas_te( 'Endereço do seu site', 'Your website address' ); ?></label>
                        <input id="ah-hero-site" type="text" name="site" inputmode="url" autocomplete="url" placeholder="<?php echo esc_attr( atlas_t( 'oseusite.pt', 'yoursite.com' ) ); ?>" required>
                        <button type="submit"><?php atlas_te( 'Analisar grátis', 'Analyse for free' ); ?></button>
                    </form>
                    <p class="ah-hint"><?php atlas_te( 'Já tem site? Saúde técnica e problemas mais graves em um minuto, lista completa por email.', 'Already have a website? Technical health and the most serious problems in a minute, full list by email.' ); ?></p>
                <?php else : ?>
                    <a class="ah-btn ah-btn-line ah-btn-block" href="#analise"><?php atlas_te( 'Pedir análise gratuita do meu site', 'Request a free analysis of my website' ); ?></a>
                    <p class="ah-hint"><?php atlas_te( 'Já tem site? Dizemos-lhe em 24 horas o que está a falhar.', 'Already have a website? We tell you within 24 hours what is failing.' ); ?></p>
                <?php endif; ?>
                <div class="ah-or"><span><?php atlas_te( 'ou', 'or' ); ?></span></div>
                <a class="ah-btn ah-btn-ink ah-btn-block" href="#contacto"><?php atlas_te( 'Marcar uma primeira conversa', 'Book a first conversation' ); ?></a>
                <p class="ah-hint"><?php atlas_te( 'Ainda não tem site, ou prefere falar com uma pessoa? Sem compromisso.', 'No website yet, or would you rather talk to a person? No commitment.' ); ?></p>
                <p class="ah-hint ah-hint-leme"><?php atlas_te( 'Só precisa de ajuda com o marketing?', 'Only need help with marketing?' ); ?> <a href="#leme"><?php atlas_te( 'Experimente o Leme grátis', 'Try Leme for free' ); ?></a></p>
            </div>
        </div>
        <div class="ah-hero-shots" aria-hidden="true">
            <?php
            $atlas_frame( 'attitudewaves.com', 'attitude-waves.jpg', '' );
            $atlas_frame( 'upandgosup.com', 'up-and-go-sup.jpg', '', 'ah-frame-small' );
            ?>
        </div>
    </div>
</section>

<section class="ah-band" aria-label="<?php echo esc_attr( atlas_t( 'Números', 'Numbers' ) ); ?>">
    <div class="ah-w ah-stats">
        <?php foreach ( $atlas_stats as $s ) : ?>
            <div><strong><?php echo esc_html( $s[0] ); ?></strong><span><?php echo esc_html( $s[1] ); ?></span></div>
        <?php endforeach; ?>
    </div>
</section>

<section class="ah-sec ah-sec-first" id="servicos">
    <div class="ah-w">
        <h2><?php atlas_te( 'O que precisa?', 'What do you need?' ); ?></h2>
        <p class="ah-lead"><?php atlas_te( 'Escolha a situação mais parecida com a sua e veja um caso real.', 'Pick the situation closest to yours and see a real case.' ); ?></p>
        <div class="ah-needs">
            <?php foreach ( $atlas_needs as $n ) : ?>
                <a href="<?php echo esc_attr( $n[2] ); ?>"><span class="ah-h3"><?php echo esc_html( $n[0] ); ?></span><span class="ah-more"><?php echo esc_html( $n[1] ); ?> &rarr;</span></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="ah-sec" id="trabalho">
    <div class="ah-w">
        <h2><?php atlas_te( 'Negócios reais, problemas resolvidos.', 'Real businesses, problems solved.' ); ?></h2>
        <p class="ah-lead"><?php atlas_te( 'Quatro clientes, quatro pontos de partida diferentes.', 'Four clients, four different starting points.' ); ?></p>
        <?php foreach ( $atlas_cases as $i => $c ) : ?>
            <article class="ah-case<?php echo $i % 2 ? ' ah-case-flip' : ''; ?>" id="<?php echo esc_attr( $c['id'] ); ?>">
                <?php $atlas_frame( $c['url'], $c['image'], sprintf( atlas_t( 'Captura do site %s', 'Screenshot of the %s website' ), $c['name'] ) ); ?>
                <div>
                    <p class="ah-kind"><?php echo esc_html( $c['kind'] ); ?></p>
                    <h3><?php echo esc_html( $c['name'] ); ?></h3>
                    <p><?php echo esc_html( $c['text'] ); ?></p>
                    <p class="ah-before"><?php echo esc_html( $c['before'] ); ?></p>
                    <?php if ( $c['metric'] ) : ?>
                        <p class="ah-metric"><?php echo esc_html( $c['metric'] ); ?></p>
                    <?php endif; ?>
                    <?php $atlas_case_link = ! empty( $c['case'] ) && function_exists( 'atlas_case_url' ) ? atlas_case_url( $c['case'] ) : ''; ?>
                    <?php if ( $atlas_case_link ) : ?>
                        <p class="ah-case-more"><a href="<?php echo esc_url( $atlas_case_link ); ?>"><?php atlas_te( 'Ler o caso completo', 'Read the full case' ); ?> &rarr;</a></p>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="ah-sec" id="metodo">
    <div class="ah-w">
        <h2><?php atlas_te( 'Como trabalhamos', 'How we work' ); ?></h2>
        <p class="ah-lead"><?php atlas_te( 'Quatro passos, e em cada um fica com algo escrito na mão.', 'Four steps, and at each one you are left with something in writing.' ); ?></p>
        <ol class="ah-steps">
            <?php foreach ( $atlas_steps as $i => $st ) : ?>
                <li>
                    <span class="ah-step-n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
                    <div><h3 class="ah-h3"><?php echo esc_html( $st[0] ); ?></h3><p class="ah-step-when"><?php echo esc_html( $st[1] ); ?></p></div>
                    <p><?php echo esc_html( $st[2] ); ?></p>
                    <div class="ah-step-doc"><span><?php atlas_te( 'O que recebe', 'What you get' ); ?></span><strong><?php echo esc_html( $st[3] ); ?></strong></div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="ah-sec ah-sec-alt" id="analise">
    <div class="ah-w ah-analise">
        <div class="ah-analise-text">
            <?php if ( $atlas_live ) : ?>
                <h2><?php atlas_te( 'Veja em um minuto como está o seu site.', 'See in a minute how your website is doing.' ); ?></h2>
                <p class="ah-lead"><?php atlas_te( 'Gratuito e sem compromisso. Serve para sites e para lojas online.', 'Free, no commitment. Works for websites and online stores.' ); ?></p>
                <form class="ah-urlform" data-atlas-analise>
                    <input type="hidden" name="lang" value="<?php echo esc_attr( atlas_lang() ); ?>">
                    <div class="ah-hp" aria-hidden="true"><label>Empresa <input type="text" name="empresa" tabindex="-1" autocomplete="off"></label></div>
                    <label class="screen-reader-text" for="ah-site"><?php atlas_te( 'Endereço do seu site', 'Your website address' ); ?></label>
                    <input id="ah-site" type="text" name="site" inputmode="url" autocomplete="url" placeholder="<?php echo esc_attr( atlas_t( 'oseusite.pt', 'yoursite.com' ) ); ?>" required>
                    <button type="submit"><?php atlas_te( 'Analisar grátis', 'Analyse for free' ); ?></button>
                </form>
                <p class="ah-form-status" role="status" aria-live="polite" data-atlas-status></p>
                <ul class="ah-when">
                    <li><span><?php atlas_te( 'no momento', 'right away' ); ?></span><?php atlas_te( 'A saúde técnica do site, a velocidade no telemóvel e os problemas mais graves, em português claro.', 'The technical health of the site, its speed on mobile and the most serious problems, in plain language.' ); ?></li>
                    <li><span><?php atlas_te( 'por email', 'by email' ); ?></span><?php atlas_te( 'A lista completa, com todos os pontos e como corrigir cada um.', 'The full list, with every point and how to fix each one.' ); ?></li>
                    <li><span><?php atlas_te( 'em 24 h', 'within 24 h' ); ?></span><?php atlas_te( 'Uma nota escrita por nós sobre o que a máquina não mede: se o conteúdo convence e se aparece no Google.', 'A note written by us on what the machine does not measure: whether the content convinces and whether you show up on Google.' ); ?></li>
                </ul>
            <?php else : ?>
                <h2><?php atlas_te( 'Peça uma análise gratuita ao seu site.', 'Request a free analysis of your website.' ); ?></h2>
                <p class="ah-lead"><?php atlas_te( 'Diga-nos o endereço e respondemos em 24 horas com o que está a falhar e o que faríamos primeiro.', 'Give us the address and we reply within 24 hours with what is failing and what we would do first.' ); ?></p>
                <form class="ah-manual" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-atlas-diagnostico>
                    <input type="hidden" name="action" value="atlas_diagnostico">
                    <input type="hidden" name="lang" value="<?php echo esc_attr( atlas_lang() ); ?>">
                    <?php wp_nonce_field( 'atlas_theme_nonce', 'nonce', false ); ?>
                    <div class="ah-hp" aria-hidden="true"><label>Empresa <input type="text" name="empresa" tabindex="-1" autocomplete="off"></label></div>
                    <label class="ah-field"><?php atlas_te( 'Endereço do seu site', 'Your website address' ); ?>
                        <input type="text" name="site" inputmode="url" autocomplete="url" placeholder="<?php echo esc_attr( atlas_t( 'oseusite.pt', 'yoursite.com' ) ); ?>" required>
                    </label>
                    <label class="ah-field"><?php atlas_te( 'O seu email', 'Your email' ); ?>
                        <input type="email" name="email" autocomplete="email" required>
                    </label>
                    <button type="submit" class="ah-btn ah-btn-blue"><?php atlas_te( 'Pedir análise gratuita', 'Request free analysis' ); ?></button>
                    <p class="ah-form-status" role="status" aria-live="polite" data-atlas-status><?php
                    if ( 'ok' === $atlas_diag_state ) {
                        atlas_te( 'Pedido recebido. Respondemos em 24 horas.', 'Request received. We will reply within 24 hours.' );
                    } elseif ( 'erro' === $atlas_diag_state ) {
                        atlas_te( 'Não foi possível enviar. Confirme o endereço e o email, ou escreva-nos diretamente.', 'We could not send it. Check the address and email, or write to us directly.' );
                    }
                    ?></p>
                </form>
            <?php endif; ?>
            <p class="ah-hint">
                <?php atlas_te( 'Usamos o seu email só para lhe responder.', 'We only use your email to reply to you.' ); ?>
                <?php if ( $atlas_privacy ) : ?>
                    <a href="<?php echo esc_url( $atlas_privacy ); ?>"><?php atlas_te( 'Política de privacidade', 'Privacy policy' ); ?></a>
                <?php endif; ?>
            </p>
        </div>

        <div class="ah-result" data-atlas-result>
            <div class="ah-result-top"><span class="ah-mono" data-r-domain>restauranteexemplo.pt</span><span data-r-tag><?php atlas_te( 'Exemplo', 'Example' ); ?></span></div>
            <p class="ah-kind"><?php atlas_te( 'Saúde técnica', 'Technical health' ); ?></p>
            <div class="ah-grade"><strong data-r-grade>C</strong><span class="ah-mono" data-r-score>68 / 100</span></div>
            <ul class="ah-facts" data-r-facts>
                <li><span><?php atlas_te( 'Velocidade no telemóvel', 'Speed on mobile' ); ?></span><b class="sev-high">41 / 100</b></li>
                <li><span><?php atlas_te( 'Páginas lidas', 'Pages read' ); ?></span><b>12</b></li>
                <li class="ah-facts-note"><?php atlas_te( 'Não medido aqui: qualidade do conteúdo e visibilidade no Google.', 'Not measured here: content quality and visibility on Google.' ); ?></li>
            </ul>
            <div data-r-list>
                <div class="ah-prob"><em class="sev-high"><?php atlas_te( 'Grave', 'Serious' ); ?></em><strong><?php atlas_te( 'Abre devagar no telemóvel', 'Slow to open on mobile' ); ?></strong><span><?php atlas_te( 'Mais de metade das visitas chega por telemóvel.', 'More than half of visits come from mobile.' ); ?></span></div>
                <div class="ah-prob"><em class="sev-high"><?php atlas_te( 'Grave', 'Serious' ); ?></em><strong><?php atlas_te( 'O Google não percebe o que vende', 'Google cannot tell what you sell' ); ?></strong><span><?php atlas_te( 'Faltam títulos e descrições em várias páginas.', 'Titles and descriptions are missing on several pages.' ); ?></span></div>
                <div class="ah-prob"><em class="sev-medium"><?php atlas_te( 'Médio', 'Medium' ); ?></em><strong><?php atlas_te( 'Páginas que ninguém encontra', 'Pages nobody finds' ); ?></strong><span><?php atlas_te( 'Não estão ligadas a partir do menu.', 'They are not linked from the menu.' ); ?></span></div>
            </div>
            <p class="ah-result-more" data-r-more><?php atlas_te( '+ 14 pontos na lista completa, enviada por email.', '+ 14 points in the full list, sent by email.' ); ?></p>
            <?php if ( $atlas_live ) : ?>
                <form class="ah-report" data-atlas-report hidden>
                    <label for="ah-report-email"><?php atlas_te( 'Receba a lista completa por email', 'Get the full list by email' ); ?></label>
                    <div class="ah-urlform"><input id="ah-report-email" type="email" name="email" autocomplete="email" placeholder="nome@empresa.pt" required><button type="submit"><?php atlas_te( 'Enviar', 'Send' ); ?></button></div>
                    <p class="ah-form-status" role="status" aria-live="polite" data-atlas-report-status></p>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="ah-sec" id="projetos">
    <div class="ah-w">
        <h2><?php atlas_te( 'Também gerimos os nossos próprios negócios.', 'We also run our own businesses.' ); ?></h2>
        <p class="ah-lead"><?php atlas_te( 'Sabemos o que é ter um negócio online a correr todos os dias, porque temos os nossos.', 'We know what it takes to keep an online business running every day, because we have our own.' ); ?></p>
        <div class="ah-g2">
            <?php foreach ( $atlas_own as $o ) : ?>
                <div>
                    <a href="<?php echo esc_url( 'https://' . $o[1] . '/' ); ?>" rel="noopener"><?php $atlas_frame( $o[1], $o[2], $o[0] ); ?></a>
                    <h3 class="ah-h3"><?php echo esc_html( $o[0] ); ?></h3>
                    <p><?php echo esc_html( $o[3] ); ?></p>
                    <?php if ( $o[4] ) : ?>
                        <p class="ah-own-links">
                            <?php foreach ( $o[4] as $l ) : ?>
                                <a href="<?php echo esc_url( $l[1] ); ?>" rel="noopener"><?php echo esc_html( $l[0] ); ?> &rarr;</a>
                            <?php endforeach; ?>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="ah-leme" id="leme">
            <div>
            <p class="ah-kind"><?php atlas_te( 'Produto da Atlas · gratuito', 'An Atlas product · free' ); ?></p>
            <h3>Leme</h3>
            <p><?php atlas_te( 'A nossa app de marketing para PME: ideias, textos e imagens para as suas publicações, a partir do seu negócio. Para quem ainda não precisa de nos contratar.', 'Our marketing app for small businesses: ideas, copy and images for your posts, based on your business. For those who do not need to hire us yet.' ); ?></p>
            <?php if ( $atlas_leme_url ) : ?>
                <a class="ah-btn ah-btn-line" href="<?php echo esc_url( $atlas_leme_url ); ?>" rel="noopener"><?php atlas_te( 'Experimentar o Leme grátis', 'Try Leme for free' ); ?> &rarr;</a>
            <?php endif; ?>
            </div>
            <?php $atlas_frame( 'leme.base44.app', 'leme.jpg', 'Leme' ); ?>
        </div>

        <p class="ah-also"><span><?php atlas_te( 'Também construímos', 'We also built' ); ?></span><?php
        foreach ( $atlas_also as $al ) :
            $atlas_logo = $al[2]
                ? '<img src="' . esc_url( $atlas_img . '/logos/' . $al[2] ) . '" alt="" width="28" height="28" loading="lazy">'
                : '<i aria-hidden="true">' . esc_html( mb_substr( $al[0], 0, 1 ) ) . '</i>';
            if ( $al[1] ) {
                printf( '<a href="%s" rel="noopener">%s%s</a>', esc_url( $al[1] ), $atlas_logo, esc_html( $al[0] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            } else {
                printf( '<b>%s%s</b>', $atlas_logo, esc_html( $al[0] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            }
        endforeach;
        ?></p>
    </div>
</section>

<section class="ah-sec" id="perguntas">
    <div class="ah-w ah-faq">
        <h2><?php atlas_te( 'O que nos perguntam antes de começar.', 'What people ask us before starting.' ); ?></h2>
        <div>
            <?php foreach ( $atlas_faq as $f ) : ?>
                <div class="ah-q"><h3><?php echo esc_html( $f[0] ); ?></h3><p><?php echo esc_html( $f[1] ); ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ( $atlas_posts ) : ?>
<section class="ah-sec" id="blog">
    <div class="ah-w">
        <div class="ah-sec-head">
            <h2><?php atlas_te( 'Do blog', 'From the blog' ); ?></h2>
            <?php if ( $atlas_blog_url ) : ?>
                <a href="<?php echo esc_url( $atlas_blog_url ); ?>"><?php atlas_te( 'Ver todos os artigos', 'See all articles' ); ?> &rarr;</a>
            <?php endif; ?>
        </div>
        <div class="ah-g3">
            <?php
            foreach ( $atlas_posts as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
                setup_postdata( $post );
                get_template_part( 'template-parts/post', 'card' );
            endforeach;
            wp_reset_postdata();
            ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="ah-contact" id="contacto">
    <div class="ah-w ah-contact-in">
        <?php
        // A mesma fotografia do tema anterior: a imagem escolhida nas opções do tema (biblioteca de média).
        $atlas_photo_id = get_option( 'atlas_about_image', get_option( 'atlas_hero_image' ) );
        $atlas_photo    = $atlas_photo_id ? wp_get_attachment_image_url( $atlas_photo_id, 'large' ) : '';
        $atlas_photo    = $atlas_photo ? $atlas_photo : $atlas_img . '/luis-marques.jpg';
        ?>
        <img src="<?php echo esc_url( $atlas_photo ); ?>" alt="<?php echo esc_attr( atlas_t( 'Luís Marques, fundador da Atlas Invencível', 'Luís Marques, founder of Atlas Invencível' ) ); ?>" width="300" height="375" loading="lazy" decoding="async">
        <div>
            <h2><?php atlas_te( 'Fale com quem vai construir.', 'Talk to the person who will build it.' ); ?></h2>
            <p class="ah-lead"><strong>Luís Marques</strong>, <?php atlas_te( 'fundador da Atlas Invencível. Webmaster há 16 anos: programação, WordPress, lojas online, SEO e publicidade digital.', 'founder of Atlas Invencível. Webmaster for 16 years: programming, WordPress, online stores, SEO and digital advertising.' ); ?></p>
            <p><?php atlas_te( 'Respondemos em 24 horas, marcamos uma primeira conversa sem compromisso e, 24 horas depois, tem a proposta escrita.', 'We reply within 24 hours, book a first conversation with no commitment and, 24 hours later, you have the written proposal.' ); ?></p>
            <div class="ah-contact-btns">
                <a class="ah-btn ah-btn-blue" href="<?php echo esc_url( $atlas_contact_page ); ?>"><?php atlas_te( 'Marcar uma primeira conversa', 'Book a first conversation' ); ?></a>
                <a class="ah-btn ah-btn-ghost" href="#analise"><?php atlas_te( 'Analisar o meu site grátis', 'Analyse my website for free' ); ?></a>
            </div>
            <p class="ah-hint"><?php atlas_te( 'Ou escreva para', 'Or write to' ); ?> <a href="<?php echo esc_url( 'mailto:' . $atlas_email ); ?>"><?php echo esc_html( $atlas_email ); ?></a></p>
        </div>
    </div>
</section>

</div>

<?php
get_footer();
