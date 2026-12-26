<?php
/**
 * Caso: Academia Longboard.
 *
 * @package AtlasTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

return array(
    'name'    => 'Academia Longboard',
    'url'     => 'academialongboard.com',
    'kind'    => atlas_t( 'Academia de longboard · site', 'Longboard academy · website' ),
    'title'   => atlas_t( 'De não ter site a explicar tudo numa página.', 'From no website to explaining everything on one page.' ),
    'lead'    => atlas_t( 'A Academia Longboard acompanha surfistas no mar, em Vila do Conde, com o guia Sérgio «Gaio» Rodrigues. Não tinha site. Precisava de um sítio na internet para reunir a sua informação e receber novos contactos e inscrições.', 'Academia Longboard accompanies surfers in the water, in Vila do Conde, with the guide Sérgio "Gaio" Rodrigues. It had no website. It needed a place online to gather its information and receive new contacts and sign-ups.' ),
    'cover'   => 'academia-longboard.jpg',
    'facts'   => array(
        array( atlas_t( 'Cliente', 'Client' ), 'Academia Longboard' ),
        array( atlas_t( 'O que fizemos', 'What we did' ), atlas_t( 'Site, textos, domínio, alojamento e email', 'Website, copy, domain, hosting and email' ) ),
        array( atlas_t( 'Onde', 'Where' ), 'Vila do Conde' ),
    ),
    'stats'   => array(),
    'problem' => array(
        'title' => atlas_t( 'O ponto de partida', 'The starting point' ),
        'text'  => array(
            atlas_t( 'A academia existia no mar e nas redes sociais, mas não tinha um sítio seu. Quem ouvia falar dela não encontrava, num só lugar, como funciona o acompanhamento, quem é o guia e o que é preciso para entrar.', 'The academy existed in the water and on social media, but had no place of its own. Anyone who heard about it could not find, in one place, how the sessions work, who the guide is and what it takes to join.' ),
            atlas_t( 'O pedido era simples: uma presença online que explicasse tudo e levasse os interessados até à inscrição.', 'The request was simple: an online presence that explained everything and took interested people to sign-up.' ),
        ),
    ),
    'blocks'  => array(
        array(
            'title' => atlas_t( 'Uma página que explica', 'A page that explains' ),
            'text'  => atlas_t( 'O site é uma página única, pensada para ser lida no telemóvel, em que cada secção responde a uma pergunta de quem está a pensar inscrever-se.', 'The site is a single page, designed to be read on a phone, where each section answers a question from someone thinking of signing up.' ),
            'list'  => array(
                atlas_t( 'Como funciona, em quatro pontos: guia, leitura de mar, presença na água e vídeo-análise.', 'How it works, in four points: guide, reading the sea, presence in the water and video analysis.' ),
                atlas_t( 'O que acontece nos dias sem ondas.', 'What happens on days with no waves.' ),
                atlas_t( 'Quem é o guia e o que o move.', 'Who the guide is and what drives him.' ),
                atlas_t( 'Os atletas da academia, cada um com a sua página.', 'The academy\'s athletes, each with their own page.' ),
                atlas_t( 'As dúvidas mais comuns, respondidas sem rodeios.', 'The most common questions, answered plainly.' ),
            ),
            'image' => array( 'academia-longboard/como-funciona.jpg', atlas_t( 'Secção «Como funciona» do site da Academia Longboard', 'The "How it works" section of the Academia Longboard website' ) ),
        ),
        array(
            'title' => atlas_t( 'Uma inscrição simples', 'A simple sign-up' ),
            'text'  => atlas_t( 'A inscrição está explicada em quatro passos e termina num só botão, que abre uma conversa com o guia.', 'Sign-up is explained in four steps and ends in a single button, which opens a conversation with the guide.' ),
            'list'  => array(
                atlas_t( 'O interessado diz o seu nível e a sua disponibilidade.', 'The person says their level and their availability.' ),
                atlas_t( 'Fica a saber o que está incluído antes de perguntar.', 'They learn what is included before asking.' ),
                atlas_t( 'A conversa acontece onde o guia já fala com os alunos, sem mais uma caixa de entrada para vigiar.', 'The conversation happens where the guide already talks to students, with no extra inbox to watch.' ),
            ),
            'image' => array( 'academia-longboard/inscricao.jpg', atlas_t( 'Secção de inscrição do site, com os quatro passos e o botão', 'The sign-up section of the site, with the four steps and the button' ) ),
        ),
        array(
            'title' => atlas_t( 'Tudo o resto, tratado por nós', 'Everything else, handled by us' ),
            'text'  => atlas_t( 'O cliente não teve de aprender nada de técnico. Explicou-nos a academia; nós tratámos do que faltava para ela existir online.', 'The client did not have to learn anything technical. He explained the academy to us; we handled what was missing for it to exist online.' ),
            'list'  => array(
                atlas_t( 'Domínio e alojamento.', 'Domain and hosting.' ),
                atlas_t( 'Email próprio da academia.', 'The academy\'s own email address.' ),
                atlas_t( 'Textos escritos por nós a partir das conversas com o guia.', 'Copy written by us from the conversations with the guide.' ),
                atlas_t( 'Títulos, descrições e dados para o Google, a pensar em quem procura longboard em Vila do Conde.', 'Titles, descriptions and data for Google, with people searching for longboard in Vila do Conde in mind.' ),
            ),
        ),
    ),
    'think'   => array(
        'title' => atlas_t( 'Como pensámos', 'How we thought about it' ),
        'items' => array(
            array( atlas_t( 'Começar pela pergunta do visitante', 'Start with the visitor\'s question' ), atlas_t( 'Antes de desenhar, listámos o que alguém quer saber: como funciona, e se não houver ondas, quem me acompanha, como entro. As secções são as respostas.', 'Before designing, we listed what someone wants to know: how it works, what if there are no waves, who is with me, how do I join. The sections are the answers.' ) ),
            array( atlas_t( 'O contacto onde o cliente já está', 'Contact where the client already is' ), atlas_t( 'Um formulário novo seria mais um sítio para o guia vigiar. O site leva as pessoas até à conversa que ele já usa todos os dias.', 'A new form would be one more place for the guide to watch. The site takes people to the conversation he already uses every day.' ) ),
            array( atlas_t( 'As palavras de quem vive o mar', 'The words of someone who lives the sea' ), atlas_t( 'Os textos saíram das explicações do guia. Escrevemos nós, mas quem lê reconhece a forma como ele fala.', 'The copy came from the guide\'s explanations. We wrote it, but readers recognise the way he speaks.' ) ),
            array( atlas_t( 'A IA no rascunho, nós na decisão', 'AI on the draft, us on the decision' ), atlas_t( 'A IA acelerou a estrutura, as primeiras versões dos textos e a montagem. As conversas com o cliente, as escolhas e a revisão foram nossas.', 'AI sped up the structure, the first drafts of the copy and the build. The conversations with the client, the choices and the review were ours.' ) ),
        ),
    ),
    'prompts' => array(
        'title' => atlas_t( 'Exemplos de instruções que demos à IA', 'Examples of instructions we gave the AI' ),
        'note'  => atlas_t( 'Adaptadas para publicar. Servem para chegar mais depressa a um rascunho; nenhuma substitui a conversa com o cliente.', 'Adapted for publication. They get us to a draft faster; none replaces the conversation with the client.' ),
        'items' => array(
            array( atlas_t( 'Estruturar a página', 'Structuring the page' ), atlas_t( 'Com base nestas notas da conversa com o cliente, propõe a ordem das secções de uma página única. Cada secção responde a uma pergunta que alguém faria antes de se inscrever. Não acrescentes serviços que não estejam nas notas.', 'Based on these notes from the conversation with the client, propose the order of the sections of a single page. Each section answers a question someone would ask before signing up. Do not add services that are not in the notes.' ) ),
            array( atlas_t( 'Escrever com a voz do cliente', 'Writing in the client\'s voice' ), atlas_t( 'Reescreve este parágrafo em português de Portugal, a tratar por tu, em frases curtas. Mantém as expressões do cliente. Sem adjetivos de publicidade.', 'Rewrite this paragraph in European Portuguese, informal, in short sentences. Keep the client\'s expressions. No advertising adjectives.' ) ),
            array( atlas_t( 'Encontrar o que falta', 'Finding what is missing' ), atlas_t( 'Lista as dúvidas que esta página deixa por responder a quem nunca falou com o guia. Responde só com o que está nas notas. Onde faltar informação, escreve a pergunta para eu fazer ao cliente.', 'List the questions this page leaves unanswered for someone who has never spoken to the guide. Answer only with what is in the notes. Where information is missing, write the question for me to ask the client.' ) ),
        ),
    ),
    'result'  => array(
        'title' => atlas_t( 'O resultado', 'The result' ),
        'items' => array(
            array( atlas_t( 'Presença online onde não havia', 'An online presence where there was none' ), atlas_t( 'A academia tem agora um endereço seu, que pode partilhar e que aparece a quem a procura.', 'The academy now has an address of its own, which it can share and which shows up for people looking for it.' ) ),
            array( atlas_t( 'Um caminho curto até à inscrição', 'A short path to sign-up' ), atlas_t( 'Quem chega percebe o que é a academia e, se quiser, está a um botão de falar com o guia.', 'Whoever arrives understands what the academy is and, if they want, is one button away from talking to the guide.' ) ),
        ),
    ),
    'quote_option' => 'atlas_case_longboard_quote',
    'quote_by'     => 'Sérgio «Gaio» Rodrigues, Academia Longboard',
    'cta'     => atlas_t( 'O seu negócio ainda não tem site?', 'Does your business not have a website yet?' ),
);
