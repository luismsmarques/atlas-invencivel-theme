<?php
/**
 * Caso: Expressions of Strength.
 *
 * @package AtlasTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

return array(
    'name'    => 'Expressions of Strength',
    'url'     => 'expressionsofstrength.com',
    'kind'    => atlas_t( 'Coaching de força online · site', 'Online strength coaching · website' ),
    'title'   => atlas_t( 'Do pedido ao site no ar, no próprio dia.', 'From request to live website, on the same day.' ),
    'lead'    => atlas_t( 'O Pedro Duarte é treinador e dá coaching de força 1:1, online e em inglês. Chegou com tudo pensado num documento. Com o conteúdo pronto, o site ficou no ar no domínio dele no mesmo dia.', 'Pedro Duarte is a coach offering 1:1 strength coaching, online and in English. He arrived with everything thought through in a document. With the content ready, the site went live on his domain the same day.' ),
    'cover'   => 'expressions-of-strength.jpg',
    'facts'   => array(
        array( atlas_t( 'Cliente', 'Client' ), 'Pedro Duarte' ),
        array( atlas_t( 'O que fizemos', 'What we did' ), atlas_t( 'Desenho, montagem e publicação do site', 'Design, build and launch of the website' ) ),
        array( atlas_t( 'Ferramentas', 'Tools' ), 'Claude Design, Claude' ),
    ),
    'stats'   => array(),
    'problem' => array(
        'title' => atlas_t( 'O ponto de partida', 'The starting point' ),
        'text'  => array(
            atlas_t( 'A maior parte dos sites atrasa-se pelo mesmo motivo: o conteúdo não existe. Faltam os textos, os preços estão por decidir, a identidade muda a meio.', 'Most websites are delayed for the same reason: the content does not exist. The copy is missing, the prices are undecided, the identity changes halfway.' ),
            atlas_t( 'Aqui foi o contrário. O Pedro tinha preparado, com ajuda de IA, um documento com o estilo de escrita, o conteúdo, os preços do serviço e a identidade visual. O nosso trabalho foi transformar esse documento num site, sem o estragar.', 'Here it was the opposite. Pedro had prepared, with AI help, a document with the writing style, the content, the service prices and the visual identity. Our job was to turn that document into a website without spoiling it.' ),
        ),
    ),
    'blocks'  => array(
        array(
            'title' => atlas_t( 'O briefing perfeito', 'The perfect brief' ),
            'text'  => atlas_t( 'O documento do cliente trazia o que normalmente levamos semanas a reunir. Serve de modelo a qualquer negócio que queira um site depressa.', 'The client\'s document had what usually takes us weeks to gather. It is a model for any business that wants a website quickly.' ),
            'list'  => array(
                atlas_t( 'Estilo de escrita: como a marca fala e como não fala.', 'Writing style: how the brand speaks and how it does not.' ),
                atlas_t( 'Conteúdo: o texto de cada secção, já escrito.', 'Content: the copy for each section, already written.' ),
                atlas_t( 'Oferta: os programas e os preços, decididos.', 'Offer: the programmes and prices, decided.' ),
                atlas_t( 'Identidade visual: cores, tipos de letra e tom.', 'Visual identity: colours, typefaces and tone.' ),
            ),
        ),
        array(
            'title' => atlas_t( 'Uma página que seleciona', 'A page that selects' ),
            'text'  => atlas_t( 'O coaching tem vagas limitadas e entra-se por candidatura. O site não tenta convencer toda a gente: diz para quem é e deixa cada pessoa decidir se se reconhece.', 'The coaching has limited places and entry is by application. The site does not try to convince everyone: it says who it is for and lets each person decide whether they recognise themselves.' ),
            'list'  => array(
                atlas_t( 'A filosofia primeiro, antes de qualquer oferta.', 'The philosophy first, before any offer.' ),
                atlas_t( '«Para quem é», em quatro frases diretas.', '"Who this is for", in four direct sentences.' ),
                atlas_t( 'Um só botão em todo o site: candidatar-se.', 'A single button across the whole site: apply.' ),
            ),
            'image' => array( 'expressions-of-strength/para-quem.jpg', atlas_t( 'Secção «Who this is for» do site Expressions of Strength', 'The "Who this is for" section of the Expressions of Strength website' ) ),
        ),
        array(
            'title' => atlas_t( 'O processo à vista', 'The process in plain sight' ),
            'text'  => atlas_t( 'Quem se candidata sabe o que acontece a seguir. O site mostra os quatro passos, o que está incluído e os programas, pela ordem em que as dúvidas aparecem.', 'Anyone who applies knows what happens next. The site shows the four steps, what is included and the programmes, in the order the questions come up.' ),
            'list'  => array(
                atlas_t( 'Candidatura, conversa, plano e acompanhamento.', 'Application, call, plan and follow-up.' ),
                atlas_t( 'O que está incluído, sem letras pequenas.', 'What is included, with no small print.' ),
                atlas_t( 'Quem é o treinador, só depois de explicado o método.', 'Who the coach is, only after the method is explained.' ),
            ),
            'image' => array( 'expressions-of-strength/processo.jpg', atlas_t( 'Secção do processo em quatro passos no site', 'The four-step process section on the website' ) ),
        ),
    ),
    'think'   => array(
        'title' => atlas_t( 'Como pensámos', 'How we thought about it' ),
        'items' => array(
            array( atlas_t( 'A rapidez vem do conteúdo', 'Speed comes from content' ), atlas_t( 'O site ficou pronto no próprio dia porque não houve nada para decidir a meio. Não é o prazo normal de um site; é o que acontece quando o cliente chega preparado.', 'The site was ready the same day because there was nothing to decide halfway. It is not the normal timeline for a website; it is what happens when the client arrives prepared.' ) ),
            array( atlas_t( 'Respeitar o que o cliente escreveu', 'Respecting what the client wrote' ), atlas_t( 'O texto era dele e era bom. Não o reescrevemos para parecer nosso; arrumámo-lo para se ler bem num ecrã.', 'The copy was his and it was good. We did not rewrite it to sound like ours; we arranged it to read well on a screen.' ) ),
            array( atlas_t( 'Do documento ao desenho, do desenho ao site', 'From document to design, from design to site' ), atlas_t( 'O documento foi para o Claude Design, que propôs o desenho. Aprovado o desenho, o Claude montou e publicou o site. Em cada passo, a decisão foi de uma pessoa.', 'The document went to Claude Design, which proposed the design. Once the design was approved, Claude built and published the site. At each step, the decision was a person\'s.' ) ),
            array( atlas_t( 'Um site para escolher clientes', 'A website to choose clients' ), atlas_t( 'Nem todos os sites querem mais contactos. Este quer os contactos certos, e por isso diz com clareza para quem não é.', 'Not every website wants more contacts. This one wants the right ones, so it says clearly who it is not for.' ) ),
        ),
    ),
    'prompts' => array(
        'title' => atlas_t( 'Exemplos de instruções que demos à IA', 'Examples of instructions we gave the AI' ),
        'note'  => atlas_t( 'Adaptadas para publicar. Com um bom documento de partida, as instruções podem ser curtas.', 'Adapted for publication. With a good starting document, the instructions can be short.' ),
        'items' => array(
            array( atlas_t( 'Do documento ao desenho', 'From document to design' ), atlas_t( 'Este documento tem o estilo de escrita, o conteúdo, a oferta e a identidade visual do cliente. Desenha uma página única que os respeite. Não alteres o texto; propõe só a ordem das secções e a hierarquia.', 'This document has the client\'s writing style, content, offer and visual identity. Design a single page that respects them. Do not change the copy; only propose the order of sections and the hierarchy.' ) ),
            array( atlas_t( 'Conferir o site contra o documento', 'Checking the site against the document' ), atlas_t( 'Compara o site publicado com o documento do cliente, secção a secção. Lista tudo o que falta, que mudou de sentido ou que foi acrescentado sem estar no documento.', 'Compare the published site with the client\'s document, section by section. List everything that is missing, changed in meaning or was added without being in the document.' ) ),
            array( atlas_t( 'O briefing que pedimos a outros clientes', 'The brief we ask other clients for' ), atlas_t( 'Faz-me as perguntas necessárias para escrever um documento com quatro partes: como a marca fala, o texto de cada secção, a oferta com preços e a identidade visual. Uma pergunta de cada vez.', 'Ask me the questions needed to write a document with four parts: how the brand speaks, the copy for each section, the offer with prices and the visual identity. One question at a time.' ) ),
        ),
    ),
    'result'  => array(
        'title' => atlas_t( 'O resultado', 'The result' ),
        'items' => array(
            array( atlas_t( 'No ar no próprio dia', 'Live on the same day' ), atlas_t( 'Do pedido do cliente ao site publicado no domínio dele, sem rondas de correções.', 'From the client\'s request to the site published on his domain, with no rounds of corrections.' ) ),
            array( atlas_t( 'Um site que faz a primeira triagem', 'A website that does the first screening' ), atlas_t( 'Quem chega à candidatura já leu a filosofia, o processo e para quem é o coaching.', 'Anyone who reaches the application has already read the philosophy, the process and who the coaching is for.' ) ),
        ),
    ),
    'quote_option' => 'atlas_case_expressions_quote',
    'quote_by'     => 'Pedro Duarte, Expressions of Strength',
);
