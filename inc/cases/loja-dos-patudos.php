<?php
/**
 * Caso: Loja dos Patudos (projeto próprio).
 *
 * @package AtlasTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

return array(
    'name'    => 'Loja dos Patudos',
    'url'     => 'lojadospatudos.com',
    'kind'    => atlas_t( 'Prendas personalizadas para cães e gatos · loja Shopify', 'Personalised gifts for dogs and cats · Shopify store' ),
    'title'   => atlas_t( 'Uma loja montada e gerida com IA: nós decidimos, a IA executa.', 'A store built and run with AI: we decide, the AI executes.' ),
    'lead'    => atlas_t( 'A Loja dos Patudos vende prendas com a foto do cão ou do gato de cada cliente. Nasceu como um teste: é possível montar e pôr a funcionar um negócio de ponta a ponta com IA, com uma pessoa a decidir? Está aberta, a vender, e é onde experimentamos primeiro o que depois fazemos para clientes.', 'Loja dos Patudos sells gifts with the photo of each customer\'s dog or cat. It started as a test: can a business be built and run end to end with AI, with one person deciding? It is open, selling, and it is where we first try what we later do for clients.' ),
    'cover'   => 'loja-dos-patudos.jpg',
    'facts'   => array(
        array( atlas_t( 'Tipo', 'Type' ), atlas_t( 'Projeto próprio', 'Own project' ) ),
        array( atlas_t( 'O que fizemos', 'What we did' ), atlas_t( 'Loja, estúdio de personalização, operação', 'Store, personalisation studio, operations' ) ),
        array( atlas_t( 'Plataforma', 'Platform' ), 'Shopify' ),
    ),
    'stats'   => array(
        array( '31', atlas_t( 'produtos na loja', 'products in the store' ) ),
        array( '3', atlas_t( 'estilos de pintura no estúdio', 'painting styles in the studio' ) ),
        array( '9', atlas_t( 'áreas da loja com um agente de IA', 'areas of the store with an AI agent' ) ),
    ),
    'stats_note' => atlas_t( 'Dezembro de 2026.', 'December 2026.' ),
    'problem' => array(
        'title' => atlas_t( 'O ponto de partida', 'The starting point' ),
        'text'  => array(
            atlas_t( 'Queríamos saber, com um negócio real e não com uma demonstração, até onde a IA consegue ir: montar a loja, ligar a produção, responder a clientes, fazer as contas. E queríamos saber onde é que uma pessoa continua a ser indispensável.', 'We wanted to know, with a real business and not a demo, how far AI can go: building the store, connecting production, answering customers, doing the accounts. And we wanted to know where a person remains indispensable.' ),
            atlas_t( 'A regra desde o primeiro dia: a IA prepara e executa, uma pessoa decide. Nada sai para um cliente sem aprovação.', 'The rule from day one: the AI prepares and executes, a person decides. Nothing goes out to a customer without approval.' ),
        ),
    ),
    'blocks'  => array(
        array(
            'title' => atlas_t( 'O estúdio de personalização', 'The personalisation studio' ),
            'text'  => atlas_t( 'É o centro da loja. O cliente vê o seu patudo na prenda antes de pagar, sem registo e sem custo.', 'It is the centre of the store. The customer sees their pet on the gift before paying, with no sign-up and no cost.' ),
            'list'  => array(
                atlas_t( 'Escolhe o estilo: aguarela, desenho ou Natal, ou a foto como está.', 'Choose the style: watercolour, drawing or Christmas, or the photo as it is.' ),
                atlas_t( 'Carrega a foto, do telemóvel ou do computador.', 'Upload the photo, from a phone or a computer.' ),
                atlas_t( 'Vê o resultado na caneca, na roupa, na manta ou no poster.', 'See the result on the mug, the clothing, the blanket or the poster.' ),
                atlas_t( 'O mesmo motor funciona dentro da ficha de cada produto.', 'The same engine runs inside each product page.' ),
            ),
            'image' => array( 'loja-dos-patudos/estudio.jpg', atlas_t( 'Primeiro passo do estúdio da Loja dos Patudos, com os estilos de pintura', 'The first step of the Loja dos Patudos studio, with the painting styles' ) ),
        ),
        array(
            'title' => atlas_t( 'Da encomenda à produção, sem copiar e colar', 'From order to production, with no copy and paste' ),
            'text'  => atlas_t( 'Quando o cliente paga, a encomenda gera o ficheiro de impressão e fica pronta para seguir para produção. Ninguém redesenha nada à mão.', 'When the customer pays, the order generates the print file and is ready to go to production. Nobody redraws anything by hand.' ),
            'list'  => array(
                atlas_t( 'O ficheiro é conferido antes de seguir: margens, caras cortadas, resolução.', 'The file is checked before it goes: margins, cropped faces, resolution.' ),
                atlas_t( 'Se algo não está bem, a correção é mostrada ao cliente para ele aprovar.', 'If something is not right, the correction is shown to the customer for approval.' ),
                atlas_t( 'O cliente recebe o seguimento do envio por email.', 'The customer receives shipment tracking by email.' ),
            ),
        ),
        array(
            'title' => atlas_t( 'Uma operação com um agente por área', 'An operation with one agent per area' ),
            'text'  => atlas_t( 'A loja está organizada como uma empresa pequena, em que cada área tem um agente de IA com a sua função, as suas regras e a sua memória. Uma pessoa coordena todos.', 'The store is organised like a small company, where each area has an AI agent with its role, its rules and its memory. One person coordinates them all.' ),
            'list'  => array(
                atlas_t( 'Apoio ao cliente: lê as mensagens e prepara as respostas.', 'Customer support: reads messages and prepares replies.' ),
                atlas_t( 'Produção e qualidade: acompanha encomendas e confere ficheiros.', 'Production and quality: tracks orders and checks files.' ),
                atlas_t( 'Finanças: prepara faturas e faz as contas da semana.', 'Finance: prepares invoices and does the weekly accounts.' ),
                atlas_t( 'Redes e crescimento: planeia publicações, lê anúncios e pesquisas.', 'Social and growth: plans posts, reads ads and searches.' ),
                atlas_t( 'Oficina: acompanha as peças feitas por um parceiro local.', 'Workshop: tracks the pieces made by a local partner.' ),
                atlas_t( 'Desenvolvimento e direção: muda a loja e faz o ponto do dia.', 'Development and direction: changes the store and gives the daily briefing.' ),
            ),
        ),
        array(
            'title' => atlas_t( 'A prova à vista de quem chega', 'Proof in plain sight' ),
            'text'  => atlas_t( 'As criações reais feitas no estúdio aparecem na própria loja, sem o nome de quem as fez. Quem chega vê o que vai receber.', 'Real creations made in the studio appear in the store itself, without the name of whoever made them. Whoever arrives sees what they will receive.' ),
            'list'  => array(
                atlas_t( 'Cada exemplo diz o estilo e o produto.', 'Each example states the style and the product.' ),
                atlas_t( 'Um toque leva o visitante a experimentar o mesmo estilo.', 'One tap takes the visitor to try the same style.' ),
            ),
            'image' => array( 'loja-dos-patudos/feitos.jpg', atlas_t( 'Secção «Feitos no Estúdio» da loja, com criações de clientes', 'The "Made in the Studio" section of the store, with customer creations' ) ),
        ),
    ),
    'think'   => array(
        'title' => atlas_t( 'Como pensamos', 'How we think about it' ),
        'items' => array(
            array( atlas_t( 'Nós decidimos, a IA executa', 'We decide, the AI executes' ), atlas_t( 'A IA faz o trabalho repetitivo e propõe. As decisões, os preços e tudo o que chega a um cliente passam por uma pessoa.', 'The AI does the repetitive work and proposes. Decisions, prices and everything that reaches a customer go through a person.' ) ),
            array( atlas_t( 'Uma área, um agente', 'One area, one agent' ), atlas_t( 'Um agente que faz tudo engana-se em tudo. Separar por área, com regras próprias, é o que torna o trabalho conferível.', 'An agent that does everything gets everything wrong. Splitting by area, with its own rules, is what makes the work checkable.' ) ),
            array( atlas_t( 'Mostrar antes de vender', 'Show before selling' ), atlas_t( 'Numa prenda personalizada a dúvida é «como vai ficar?». O estúdio responde a isso antes do pagamento.', 'With a personalised gift the doubt is "how will it look?". The studio answers that before payment.' ) ),
            array( atlas_t( 'Testar no caminho real', 'Test on the real path' ), atlas_t( 'Experimentamos na loja aberta, com encomendas verdadeiras. Um ambiente de testes esconde os problemas que os clientes encontram.', 'We test in the open store, with real orders. A test environment hides the problems customers run into.' ) ),
        ),
    ),
    'prompts' => array(
        'title' => atlas_t( 'Exemplos de instruções que damos aos agentes', 'Examples of instructions we give the agents' ),
        'note'  => atlas_t( 'Adaptadas para publicar, sem dados internos nem de clientes.', 'Adapted for publication, with no internal or customer data.' ),
        'items' => array(
            array( atlas_t( 'Apoio ao cliente', 'Customer support' ), atlas_t( 'Lê as conversas por responder em todos os canais e devolve-as por ordem de urgência, com um rascunho de resposta para cada uma. Não envies nada: quem envia sou eu.', 'Read the unanswered conversations on every channel and return them in order of urgency, with a draft reply for each. Do not send anything: I am the one who sends.' ) ),
            array( atlas_t( 'Qualidade do ficheiro', 'File quality' ), atlas_t( 'Abre o ficheiro de impressão desta encomenda a 100% e verifica as margens de segurança, caras ou nomes cortados e a resolução real. Devolve um veredicto por ponto, com a imagem da margem por cima.', 'Open this order\'s print file at 100% and check the safety margins, cropped faces or names and the real resolution. Return a verdict per point, with the margin drawn over the image.' ) ),
            array( atlas_t( 'Ponto do dia', 'Daily briefing' ), atlas_t( 'Diz-me o que precisa de mim hoje em cada área da loja, por ordem de urgência, com a frase a dizer ao agente certo. Não alteres nada.', 'Tell me what needs me today in each area of the store, in order of urgency, with the sentence to say to the right agent. Do not change anything.' ) ),
        ),
    ),
    'result'  => array(
        'title' => atlas_t( 'O resultado', 'The result' ),
        'items' => array(
            array( atlas_t( 'A primeira venda veio do Google', 'The first sale came from Google' ), atlas_t( 'Uma encomenda inesperada chegou por um artigo do blog da loja, sem anúncios.', 'An unexpected order arrived through an article on the store\'s blog, with no ads.' ) ),
            array( atlas_t( 'Um convite que não pedimos', 'An invitation we did not ask for' ), atlas_t( 'Uma grande empresa portuguesa convidou a loja para o seu mercado de Natal.', 'A large Portuguese company invited the store to its Christmas market.' ) ),
            array( atlas_t( 'O teste respondeu', 'The test gave its answer' ), atlas_t( 'Dá para pôr um negócio a funcionar com IA e uma pessoa a decidir. O que não dá é tirar a pessoa.', 'A business can be run with AI and one person deciding. What cannot be done is removing the person.' ) ),
            array( atlas_t( 'O que aprendemos serve os clientes', 'What we learn serves clients' ), atlas_t( 'O estúdio, a ligação à produção e os agentes por área são hoje o que propomos a quem nos procura.', 'The studio, the link to production and the agents per area are now what we propose to those who come to us.' ) ),
        ),
    ),
    'cta'     => atlas_t( 'Quer pôr a IA a trabalhar no seu negócio, sem perder o controlo?', 'Want to put AI to work in your business, without losing control?' ),
);
