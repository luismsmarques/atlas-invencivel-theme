<?php
/**
 * The front page template — Atlas Invencível 2027, direção "Cartografia"
 * (bilingue PT/EN, virada para PME).
 *
 * A página segue a rota do método: conversa → diagnóstico → proposta → entrega.
 * Os estilos vivem em assets/css/home.css e só são carregados na página inicial.
 *
 * @package AtlasTheme
 * @since 2.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$atlas_email = get_option( 'atlas_contact_email', 'lm@atlasinvencivel.pt' );

// Página de contacto na língua ativa; recai no email se não existir.
$atlas_contact_page = function_exists( 'atlas_page_url' )
    ? atlas_page_url( array( 'contacto', 'contact', 'contact-2', 'contactos' ) )
    : '';
if ( ! $atlas_contact_page || $atlas_contact_page === atlas_home_url( '/' ) ) {
    $atlas_contact_page = 'mailto:' . $atlas_email;
}

$atlas_img = get_template_directory_uri() . '/assets/images';

/* ---------- Conteúdo ---------- */

$atlas_stats = array(
    array( atlas_t( '16 anos', '16 years' ), atlas_t( 'a construir para a web', 'building for the web' ) ),
    array( atlas_t( '+100 mil', '100k+' ), atlas_t( 'visitas por mês nos sites que gerimos', 'monthly visits on the sites we run' ) ),
    array( atlas_t( '+5 lojas', '5+ stores' ), atlas_t( 'online desenvolvidas e a funcionar', 'online stores built and running' ) ),
    array( '24h', atlas_t( 'para responder e para enviar a proposta', 'to reply and to send the proposal' ) ),
);

$atlas_problems = array(
    array(
        atlas_t( '«O meu site não traz clientes.»', '“My website brings no customers.”' ),
        atlas_t( 'Site ou landing page pensados para gerar contactos, com SEO e campanhas a apontar para o mesmo objetivo.', 'A site or landing page built to generate leads, with SEO and campaigns pointing at the same goal.' ),
        'WordPress · SEO · Google Ads · Meta Ads',
    ),
    array(
        atlas_t( '«Quero vender online.»', '“I want to sell online.”' ),
        atlas_t( 'Loja pronta a faturar: catálogo, pagamentos, envios e ligação aos fornecedores, sem trabalho manual a dobrar.', 'A store ready to sell: catalogue, payments, shipping and supplier links, with no double manual work.' ),
        'Shopify · WooCommerce · Stripe',
    ),
    array(
        atlas_t( '«Perco horas em tarefas repetidas.»', '“I lose hours on repetitive tasks.”' ),
        atlas_t( 'Automações e IA à medida para tirar da equipa o que uma máquina faz melhor: encomendas, emails, relatórios.', 'Custom automation and AI to take off your team what a machine does better: orders, emails, reports.' ),
        atlas_t( 'Automação · IA · integrações', 'Automation · AI · integrations' ),
    ),
    array(
        atlas_t( '«Tenho uma ideia e quero testá-la.»', '“I have an idea and want to test it.”' ),
        atlas_t( 'Protótipo funcional em dias, para validar com clientes reais antes de investir numa versão final.', 'A working prototype in days, to validate with real customers before investing in a final version.' ),
        atlas_t( 'MVP · protótipo · validação', 'MVP · prototype · validation' ),
    ),
);

$atlas_proposal = array(
    array( atlas_t( 'O problema', 'The problem' ), atlas_t( 'O que percebemos do seu negócio e o que está realmente a travá-lo, pelas suas palavras.', 'What we understood about your business and what is really holding it back, in your own words.' ) ),
    array( atlas_t( 'A solução', 'The solution' ), atlas_t( 'O que vamos construir e porquê, sem jargão. Se uma página chega, não propomos um site inteiro.', 'What we will build and why, with no jargon. If one page is enough, we do not propose a whole site.' ) ),
    array( atlas_t( 'O prazo', 'The timeline' ), atlas_t( 'A data em que fica a funcionar, com as etapas pelo meio.', 'The date it goes live, with the steps in between.' ) ),
    array( atlas_t( 'O preço fechado', 'The fixed price' ), atlas_t( 'Um valor único, definido antes de começar, que não muda a meio do caminho.', 'One figure, set before we start, that does not change along the way.' ) ),
);

// Casos de clientes. 'quote' vazio = a citação não aparece.
$atlas_cases = array(
    array(
        'name'   => 'Expressions of Strength',
        'domain' => 'expressionsofstrength.com',
        'img'    => 'expressions-of-strength.jpg',
        'tag'    => atlas_t( 'Coaching de força · site', 'Strength coaching · website' ),
        'before' => atlas_t( 'sem site', 'no website' ),
        'after'  => atlas_t( 'no ar em 4 horas', 'live in 4 hours' ),
        'text'   => atlas_t( 'Um treinador com o serviço, os preços e os textos definidos, mas sem um site para vender o seu coaching de força 1:1.', 'A coach with his service, prices and copy defined, but no website to sell his 1:1 strength coaching.' ),
        'quote'  => '',
        'author' => atlas_t( 'Pedro Duarte, treinador', 'Pedro Duarte, coach' ),
    ),
    array(
        'name'   => 'Academia Longboard',
        'domain' => 'academialongboard.com',
        'img'    => 'academia-longboard.jpg',
        'tag'    => atlas_t( 'Academia de longboard · site', 'Longboard academy · website' ),
        'before' => atlas_t( 'sem site', 'no website' ),
        'after'  => atlas_t( 'contactos e inscrições', 'leads and sign-ups' ),
        'text'   => atlas_t( 'Uma academia em Vila do Conde que precisava de um sítio na internet para reunir a sua informação e receber novos contactos e inscrições.', 'An academy in Vila do Conde that needed a place online to gather its information and receive new leads and sign-ups.' ),
        'quote'  => '',
        'author' => atlas_t( 'Sérgio «Gaio» Rodrigues, guia', 'Sérgio “Gaio” Rodrigues, guide' ),
    ),
    array(
        'name'   => 'Attitude Waves',
        'domain' => 'attitudewaves.com',
        'img'    => 'attitude-waves.jpg',
        'tag'    => atlas_t( 'Surf shop · loja Shopify', 'Surf shop · Shopify store' ),
        'before' => atlas_t( 'só loja física', 'physical store only' ),
        'after'  => atlas_t( '+350 produtos online', '350+ products online' ),
        'text'   => atlas_t( 'Uma surf shop com produtos de cinco fornecedores, que agora vende online só o que tem stock real, verificado nos portais de cada um.', 'A surf shop with products from five suppliers that now sells online only what is really in stock, checked on each supplier portal.' ),
        'quote'  => '',
        'author' => 'Pedro Soares, Attitude Waves',
    ),
);

$atlas_faq = array(
    array( atlas_t( 'Quanto custa?', 'How much does it cost?' ), atlas_t( 'Depende do problema, por isso não temos tabela. Depois da primeira conversa recebe uma proposta com preço fechado, que não muda a meio.', 'It depends on the problem, so we have no price list. After the first conversation you get a proposal with a fixed price that does not change midway.' ) ),
    array( atlas_t( 'Quanto tempo demora?', 'How long does it take?' ), atlas_t( 'Depende do projeto. A proposta chega em 24 horas e traz a data de entrega, com as etapas pelo meio.', 'It depends on the project. The proposal arrives within 24 hours and includes the delivery date, with the steps in between.' ) ),
    array( atlas_t( 'Já tenho site. Tenho de começar do zero?', 'I already have a site. Do I have to start from scratch?' ), atlas_t( 'Nem sempre. O diagnóstico gratuito diz-lhe se compensa corrigir o que tem ou refazer.', 'Not always. The free diagnosis tells you whether it pays to fix what you have or rebuild.' ) ),
    array( atlas_t( 'Onde fica alojado o site?', 'Where is the site hosted?' ), atlas_t( 'Como preferir. Tratamos nós do alojamento, ou instalamos tudo no alojamento que já tem.', 'As you prefer. We take care of hosting, or we install everything on the hosting you already have.' ) ),
    array( atlas_t( 'Com quem vou falar?', 'Who will I be talking to?' ), atlas_t( 'Com quem constrói. Somos um estúdio pequeno, de propósito, sem intermediários.', 'With the person who builds. We are a small studio on purpose, with no middlemen.' ) ),
);

$atlas_own = array( 'Loja dos Patudos', 'Desejos Personalizados', 'Super Portistas', 'Lotarias.pt', 'How To Invest', 'ReadyCV' );

// Fotografia (mesma lógica do tema anterior).
$atlas_about_img_id = get_option( 'atlas_about_image', get_option( 'atlas_hero_image' ) );
$atlas_about_img    = $atlas_about_img_id
    ? wp_get_attachment_image_url( $atlas_about_img_id, 'atlas-hero' )
    : $atlas_img . '/luis-marques-profile.png';

// Estado do pedido de diagnóstico quando o formulário é enviado sem JavaScript.
$atlas_diag_state = isset( $_GET['diagnostico'] ) ? sanitize_key( wp_unslash( $_GET['diagnostico'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$atlas_privacy    = function_exists( 'atlas_page_url' ) ? atlas_page_url( array( 'privacy-policy', 'politica-de-privacidade', 'privacy-policy-2' ) ) : '';
?>

<div class="ah">

<!-- ============ ABERTURA ============ -->
<section class="ah-hero ah-wrap" id="home">
    <div class="ah-hero-text">
        <div class="ah-coords">41.1496° N · 8.6110° W · PORTO</div>
        <h1 class="ah-h1"><?php atlas_te( 'Do problema à solução, com mapa.', 'From problem to solution, with a map.' ); ?></h1>
        <p class="ah-lead"><?php atlas_te( 'Sites, lojas online e automações para PME portuguesas. Sabe sempre onde está, quanto custa e o que vem a seguir.', 'Websites, online stores and automation for small and medium businesses. You always know where you are, what it costs and what comes next.' ); ?></p>
        <div class="ah-actions">
            <a href="#contacto" class="ah-btn ah-btn-primary"><?php atlas_te( 'Marcar uma primeira conversa', 'Book a first conversation' ); ?> &rarr;</a>
            <a href="#diagnostico" class="ah-btn ah-btn-ghost"><?php atlas_te( 'Diagnóstico gratuito do meu site', 'Free diagnosis of my website' ); ?></a>
        </div>
        <ul class="ah-guarantees">
            <li><?php atlas_te( 'Preço fechado', 'Fixed price' ); ?></li>
            <li><?php atlas_te( 'Proposta em 24 horas', 'Proposal in 24 hours' ); ?></li>
            <li><?php atlas_te( 'Resposta em 24 horas', 'Reply within 24 hours' ); ?></li>
        </ul>
    </div>

    <svg class="ah-map" role="img" aria-label="<?php echo esc_attr( atlas_t( 'Mapa da rota: do seu pedido à entrega em quatro paragens — conversa, diagnóstico, proposta e entrega', 'Route map: from your request to delivery in four stops — conversation, diagnosis, proposal and delivery' ) ); ?>" viewBox="0 0 620 520" fill="none">
        <g stroke="#2D5BFF" stroke-width="1.1" opacity="0.4">
            <ellipse cx="330" cy="250" rx="70" ry="52" transform="rotate(-28 330 250)"/>
            <ellipse cx="326" cy="252" rx="130" ry="98" transform="rotate(-28 326 252)"/>
            <ellipse cx="320" cy="256" rx="192" ry="146" transform="rotate(-28 320 256)"/>
            <ellipse cx="314" cy="260" rx="256" ry="196" transform="rotate(-28 314 260)"/>
            <ellipse cx="308" cy="264" rx="322" ry="248" transform="rotate(-28 308 264)"/>
        </g>
        <path d="M0 130 H620 M0 260 H620 M0 390 H620 M155 0 V520 M310 0 V520 M465 0 V520" stroke="#9A9484" stroke-dasharray="2 8" opacity="0.7"/>
        <path d="M60 462 C92 430 116 396 150 372 S250 340 300 300 S370 232 400 196 S480 112 540 88" stroke="#0A0E17" stroke-width="2.2" stroke-dasharray="8 7"/>
        <circle cx="60" cy="462" r="6" fill="#F2EEE4" stroke="#0A0E17" stroke-width="2"/>
        <g font-family="IBM Plex Mono, monospace" font-size="13" font-weight="600" text-anchor="middle">
            <circle cx="150" cy="372" r="16" fill="#F2EEE4" stroke="#0A0E17" stroke-width="2"/><text x="150" y="377" fill="#0A0E17">1</text>
            <circle cx="300" cy="300" r="16" fill="#F2EEE4" stroke="#0A0E17" stroke-width="2"/><text x="300" y="305" fill="#0A0E17">2</text>
            <circle cx="400" cy="196" r="16" fill="#F2EEE4" stroke="#0A0E17" stroke-width="2"/><text x="400" y="201" fill="#0A0E17">3</text>
            <circle cx="540" cy="88" r="16" fill="#2D5BFF"/><circle cx="540" cy="88" r="27" stroke="#2D5BFF" stroke-width="1.5"/><text x="540" y="93" fill="#FFFFFF">4</text>
        </g>
        <g font-family="IBM Plex Sans, sans-serif" fill="#0A0E17">
            <text x="74" y="490" font-family="IBM Plex Mono, monospace" font-size="12" fill="#5A5648"><?php atlas_te( 'o seu pedido', 'your request' ); ?></text>
            <text x="176" y="392" font-size="17" font-weight="600"><?php atlas_te( 'Conversa', 'Conversation' ); ?></text><text x="176" y="412" font-size="14" fill="#3C465A"><?php atlas_te( 'sem compromisso', 'no commitment' ); ?></text>
            <text x="326" y="320" font-size="17" font-weight="600"><?php atlas_te( 'Diagnóstico', 'Diagnosis' ); ?></text><text x="326" y="340" font-size="14" fill="#3C465A"><?php atlas_te( 'o problema real', 'the real problem' ); ?></text>
            <text x="426" y="216" font-size="17" font-weight="600"><?php atlas_te( 'Proposta', 'Proposal' ); ?></text><text x="426" y="236" font-size="14" fill="#3C465A"><?php atlas_te( 'em 24 h, preço fechado', 'in 24 h, fixed price' ); ?></text>
            <text x="504" y="80" font-size="17" font-weight="600" text-anchor="end"><?php atlas_te( 'Entrega', 'Delivery' ); ?></text><text x="504" y="100" font-size="14" fill="#3C465A" text-anchor="end"><?php atlas_te( 'a funcionar', 'up and running' ); ?></text>
        </g>
    </svg>
</section>

<!-- ============ NÚMEROS ============ -->
<section class="ah-band" aria-label="<?php echo esc_attr( atlas_t( 'Em números', 'In numbers' ) ); ?>">
    <div class="ah-wrap ah-grid4">
        <?php foreach ( $atlas_stats as $atlas_stat ) : ?>
            <div>
                <div class="ah-stat"><?php echo esc_html( $atlas_stat[0] ); ?></div>
                <div class="ah-stat-label"><?php echo esc_html( $atlas_stat[1] ); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============ PARAGEM 1 · CONVERSA ============ -->
<section id="servicos" class="ah-section ah-wrap">
    <div class="ah-stop"><span class="ah-pin">1</span><?php atlas_te( 'PARAGEM 1 · PRIMEIRA CONVERSA', 'STOP 1 · FIRST CONVERSATION' ); ?></div>
    <h2 class="ah-h2 ah-h2-narrow"><?php atlas_te( 'Diga-nos o problema. A tecnologia escolhemos nós.', 'Tell us the problem. We pick the technology.' ); ?></h2>
    <div class="ah-grid2">
        <?php foreach ( $atlas_problems as $atlas_problem ) : ?>
            <div class="ah-card">
                <h3 class="ah-h3"><?php echo esc_html( $atlas_problem[0] ); ?></h3>
                <p><?php echo esc_html( $atlas_problem[1] ); ?></p>
                <div class="ah-tech"><?php echo esc_html( $atlas_problem[2] ); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============ PARAGEM 2 · DIAGNÓSTICO ============ -->
<section id="diagnostico" class="ah-section ah-wrap">
    <div class="ah-stop"><span class="ah-pin">2</span><?php atlas_te( 'PARAGEM 2 · DIAGNÓSTICO', 'STOP 2 · DIAGNOSIS' ); ?></div>
    <div class="ah-diag">
        <div class="ah-diag-text">
            <h2 class="ah-h2 ah-h2-diag"><?php atlas_te( 'Diagnóstico gratuito do seu site, em 24 horas.', 'A free diagnosis of your website, in 24 hours.' ); ?></h2>
            <p><?php atlas_te( 'Antes de falar em orçamentos, dizemos-lhe o que está a impedir o seu site de trazer clientes. Uma página, em português claro.', 'Before talking about budgets, we tell you what is stopping your site from bringing customers. One page, in plain language.' ); ?></p>
            <ul class="ah-diag-list">
                <li><?php atlas_te( 'Velocidade e funcionamento no telemóvel', 'Speed and behaviour on mobile' ); ?></li>
                <li><?php atlas_te( 'Como aparece no Google', 'How it shows up on Google' ); ?></li>
                <li><?php atlas_te( 'Onde se perdem os contactos', 'Where leads are being lost' ); ?></li>
                <li><?php atlas_te( 'As três correções com mais retorno', 'The three fixes with the best return' ); ?></li>
            </ul>
        </div>

        <form class="ah-diag-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-atlas-diagnostico>
            <input type="hidden" name="action" value="atlas_diagnostico">
            <input type="hidden" name="lang" value="<?php echo esc_attr( atlas_lang() ); ?>">
            <?php wp_nonce_field( 'atlas_theme_nonce', 'nonce', false ); ?>
            <div class="ah-hp" aria-hidden="true">
                <label><?php esc_html_e( 'Empresa', 'atlas-theme' ); ?> <input type="text" name="empresa" tabindex="-1" autocomplete="off"></label>
            </div>
            <label class="ah-field"><?php atlas_te( 'Endereço do seu site', 'Your website address' ); ?>
                <input type="text" name="site" inputmode="url" autocomplete="url" placeholder="www.oseunegocio.pt" required>
            </label>
            <label class="ah-field"><?php atlas_te( 'O seu email', 'Your email' ); ?>
                <input type="email" name="email" autocomplete="email" placeholder="nome@empresa.pt" required>
            </label>
            <button type="submit" class="ah-btn ah-btn-primary ah-btn-block"><?php atlas_te( 'Pedir diagnóstico gratuito', 'Request a free diagnosis' ); ?> &rarr;</button>
            <p class="ah-form-status" role="status" aria-live="polite" data-atlas-status><?php
                if ( 'ok' === $atlas_diag_state ) {
                    atlas_te( 'Pedido recebido. Respondemos em 24 horas.', 'Request received. We will reply within 24 hours.' );
                } elseif ( 'erro' === $atlas_diag_state ) {
                    atlas_te( 'Não foi possível enviar. Confirme o endereço e o email, ou escreva-nos diretamente.', 'We could not send it. Check the address and email, or write to us directly.' );
                }
            ?></p>
            <p class="ah-form-note">
                <?php atlas_te( 'Sem compromisso. Usamos o seu email só para lhe responder.', 'No commitment. We only use your email to reply to you.' ); ?>
                <?php if ( $atlas_privacy && $atlas_privacy !== atlas_home_url( '/' ) ) : ?>
                    <a href="<?php echo esc_url( $atlas_privacy ); ?>"><?php atlas_te( 'Política de privacidade', 'Privacy policy' ); ?></a>
                <?php endif; ?>
            </p>
        </form>
    </div>
</section>

<!-- ============ PARAGEM 3 · PROPOSTA ============ -->
<section id="proposta" class="ah-section ah-wrap">
    <div class="ah-stop"><span class="ah-pin">3</span><?php atlas_te( 'PARAGEM 3 · PROPOSTA', 'STOP 3 · PROPOSAL' ); ?></div>
    <h2 class="ah-h2 ah-h2-narrow"><?php atlas_te( 'Uma proposta escrita em 24 horas, sem letras pequenas.', 'A written proposal in 24 hours, with no small print.' ); ?></h2>
    <div class="ah-grid4">
        <?php foreach ( $atlas_proposal as $atlas_item ) : ?>
            <div class="ah-card ah-card-sm">
                <h3 class="ah-h3 ah-h3-sm"><?php echo esc_html( $atlas_item[0] ); ?></h3>
                <p><?php echo esc_html( $atlas_item[1] ); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    <p class="ah-note"><?php atlas_te( 'Cada negócio é um caso, por isso não temos tabela de preços. Tem a sua proposta 24 horas depois da conversa.', 'Every business is different, so we have no price list. You get your proposal 24 hours after the conversation.' ); ?></p>
</section>

<!-- ============ PARAGEM 4 · ENTREGA ============ -->
<section id="trabalho" class="ah-section ah-wrap">
    <div class="ah-stop"><span class="ah-pin ah-pin-final">4</span><?php atlas_te( 'PARAGEM 4 · ENTREGA', 'STOP 4 · DELIVERY' ); ?></div>
    <h2 class="ah-h2"><?php atlas_te( 'Negócios reais, problemas resolvidos.', 'Real businesses, problems solved.' ); ?></h2>
    <div class="ah-grid3">
        <?php foreach ( $atlas_cases as $atlas_case ) : ?>
            <article class="ah-card ah-case">
                <div class="ah-shot">
                    <div class="ah-browser">
                        <div class="ah-browser-bar" aria-hidden="true"><span></span><span></span><span></span><em><?php echo esc_html( $atlas_case['domain'] ); ?></em></div>
                        <img src="<?php echo esc_url( $atlas_img . '/cases/' . $atlas_case['img'] ); ?>" width="1135" height="709" loading="lazy" decoding="async" alt="<?php echo esc_attr( sprintf( atlas_t( 'Captura do site %s', 'Screenshot of the %s website' ), $atlas_case['name'] ) ); ?>">
                    </div>
                </div>
                <div class="ah-case-body">
                    <div class="ah-case-tag"><?php echo esc_html( $atlas_case['tag'] ); ?></div>
                    <h3 class="ah-h3"><?php echo esc_html( $atlas_case['name'] ); ?></h3>
                    <div class="ah-change"><span class="ah-pill"><?php echo esc_html( $atlas_case['before'] ); ?></span><span aria-hidden="true">&rarr;</span><span class="ah-pill ah-pill-after"><?php echo esc_html( $atlas_case['after'] ); ?></span></div>
                    <p><?php echo esc_html( $atlas_case['text'] ); ?></p>
                    <?php if ( ! empty( $atlas_case['quote'] ) ) : ?>
                        <blockquote class="ah-quote">«<?php echo esc_html( $atlas_case['quote'] ); ?>»<cite>— <?php echo esc_html( $atlas_case['author'] ); ?></cite></blockquote>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============ PERGUNTAS ============ -->
<section id="perguntas" class="ah-section ah-wrap">
    <div class="ah-label"><?php atlas_te( 'PERGUNTAS FREQUENTES', 'FREQUENTLY ASKED QUESTIONS' ); ?></div>
    <h2 class="ah-h2"><?php atlas_te( 'O que nos perguntam antes de começar.', 'What people ask us before starting.' ); ?></h2>
    <div class="ah-faq">
        <?php foreach ( $atlas_faq as $atlas_q ) : ?>
            <div class="ah-faq-item">
                <h3 class="ah-h3 ah-h3-sm"><?php echo esc_html( $atlas_q[0] ); ?></h3>
                <p><?php echo esc_html( $atlas_q[1] ); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============ QUEM ESTÁ POR TRÁS ============ -->
<section id="sobre" class="ah-section ah-wrap">
    <div class="ah-label"><?php atlas_te( 'QUEM ESTÁ POR TRÁS', 'WHO IS BEHIND IT' ); ?></div>
    <div class="ah-about">
        <img class="ah-about-photo profile-image" src="<?php echo esc_url( $atlas_about_img ); ?>" alt="<?php echo esc_attr( atlas_t( 'Luís Marques, fundador da Atlas Invencível', 'Luís Marques, founder of Atlas Invencível' ) ); ?>">
        <div class="ah-about-text">
            <h2 class="ah-h2 ah-h2-about">Atlas Invencível, Lda · Porto</h2>
            <p><strong>Luís Marques</strong>, <?php atlas_te( 'fundador. Webmaster há 16 anos: programação, WordPress, lojas online, SEO e publicidade digital. Antes da Atlas, CTO na MADS Network e webmaster na Clever Advertising Group. Vencedor dos Prémios Novos com a Musical Covers.', 'founder. A webmaster for 16 years: programming, WordPress, online stores, SEO and digital advertising. Before Atlas, CTO at MADS Network and webmaster at Clever Advertising Group. Winner of the Prémios Novos with Musical Covers.' ); ?></p>
            <p><?php atlas_te( 'Também operamos os nossos próprios negócios online, por isso sabemos o que é ter um a correr todos os dias:', 'We also run our own online businesses, so we know what it takes to keep one going every day:' ); ?></p>
            <ul class="ah-chips">
                <?php foreach ( $atlas_own as $atlas_own_name ) : ?>
                    <li><?php echo esc_html( $atlas_own_name ); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<!-- ============ CONTACTO ============ -->
<section id="contacto" class="ah-section ah-wrap ah-section-last">
    <div class="ah-cta">
        <svg class="ah-cta-map" aria-hidden="true" viewBox="0 0 500 400" preserveAspectRatio="xMaxYMid slice" fill="none" stroke="#FFFFFF" stroke-width="1.2" opacity="0.3"><ellipse cx="330" cy="200" rx="60" ry="46"/><ellipse cx="326" cy="202" rx="110" ry="88"/><ellipse cx="320" cy="205" rx="165" ry="132"/><ellipse cx="312" cy="208" rx="222" ry="178"/><ellipse cx="304" cy="212" rx="282" ry="226"/></svg>
        <div class="ah-cta-inner">
            <h2 class="ah-cta-title"><?php atlas_te( 'Vamos construir algo invencível.', "Let's build something invincible." ); ?></h2>
            <div class="ah-next">
                <div class="ah-next-label"><?php atlas_te( 'O QUE ACONTECE A SEGUIR', 'WHAT HAPPENS NEXT' ); ?></div>
                <div><strong>1.</strong> <?php atlas_te( 'Respondemos em 24 horas.', 'We reply within 24 hours.' ); ?></div>
                <div><strong>2.</strong> <?php atlas_te( 'Marcamos uma primeira conversa, sem compromisso.', 'We book a first conversation, with no commitment.' ); ?></div>
                <div><strong>3.</strong> <?php atlas_te( 'Recebe a proposta escrita 24 horas depois.', 'You get the written proposal 24 hours later.' ); ?></div>
            </div>
            <div class="ah-actions">
                <a href="<?php echo esc_url( $atlas_contact_page ); ?>" class="ah-btn ah-btn-light"><?php atlas_te( 'Marcar uma primeira conversa', 'Book a first conversation' ); ?> &rarr;</a>
                <a href="mailto:<?php echo esc_attr( $atlas_email ); ?>" class="ah-cta-mail"><?php echo esc_html( $atlas_email ); ?></a>
            </div>
        </div>
    </div>
</section>

</div><!-- .ah -->

<?php get_footer(); ?>
