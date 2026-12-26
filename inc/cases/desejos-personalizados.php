<?php
/**
 * Caso: Desejos Personalizados (projeto próprio).
 *
 * @package AtlasTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

return array(
    'name'    => 'Desejos Personalizados',
    'url'     => 'desejos-personalizados.pt',
    'kind'    => atlas_t( 'Prendas personalizadas · loja Shopify', 'Personalised gifts · Shopify store' ),
    'title'   => atlas_t( 'Uma marca que vendia só pelo Facebook, relançada em loja própria.', 'A brand that sold only through Facebook, relaunched in its own store.' ),
    'lead'    => atlas_t( 'A Desejos Personalizados faz prendas com as fotos de quem se gosta. Vendia apenas pela página de Facebook e tinha uma loja em WordPress feita mas nunca lançada. Relançámo-la em Shopify, com identidade nova e com o mesmo estúdio de personalização que já usávamos noutra loja nossa.', 'Desejos Personalizados makes gifts with photos of the people you love. It sold only through its Facebook page and had a WordPress store built but never launched. We relaunched it on Shopify, with a new identity and the same personalisation studio we already used in another store of ours.' ),
    'cover'   => 'desejos-personalizados.jpg',
    'facts'   => array(
        array( atlas_t( 'Tipo', 'Type' ), atlas_t( 'Projeto próprio', 'Own project' ) ),
        array( atlas_t( 'O que fizemos', 'What we did' ), atlas_t( 'Identidade, loja, estúdio de personalização', 'Identity, store, personalisation studio' ) ),
        array( atlas_t( 'Plataforma', 'Platform' ), 'Shopify' ),
    ),
    'stats'   => array(),
    'problem' => array(
        'title' => atlas_t( 'O ponto de partida', 'The starting point' ),
        'text'  => array(
            atlas_t( 'A marca tinha o mais difícil de conseguir: clientes satisfeitos. A página de Facebook reunia centenas de boas avaliações. Faltava-lhe uma loja. Cada encomenda era combinada por mensagem, e o cliente só via a prenda quando ela chegava.', 'The brand had the hardest thing to get: satisfied customers. Its Facebook page had hundreds of good reviews. What it lacked was a store. Every order was arranged by message, and the customer only saw the gift when it arrived.' ),
            atlas_t( 'Havia uma loja em WordPress e WooCommerce já construída, mas por lançar. A pergunta deixou de ser «como acabamos esta loja» e passou a ser «qual é o caminho mais curto para a marca vender bem».', 'There was a WordPress and WooCommerce store already built, but unlaunched. The question stopped being "how do we finish this store" and became "what is the shortest path for the brand to sell well".' ),
        ),
    ),
    'blocks'  => array(
        array(
            'title' => atlas_t( 'Mudar de plataforma antes de abrir', 'Changing platform before opening' ),
            'text'  => atlas_t( 'A nossa outra loja de prendas personalizadas já vendia em Shopify, com o estúdio a funcionar. Em vez de manter duas tecnologias para fazer a mesma coisa, pusemos a Desejos na mesma base.', 'Our other personalised gift store already sold on Shopify, with the studio working. Instead of maintaining two technologies to do the same thing, we put Desejos on the same base.' ),
            'list'  => array(
                atlas_t( 'O que já estava provado numa loja não foi construído outra vez.', 'What was already proven in one store was not built again.' ),
                atlas_t( 'A loja em WordPress ficou de lado, apesar do trabalho que tinha.', 'The WordPress store was set aside, despite the work it held.' ),
                atlas_t( 'Pagamentos, envios e textos legais seguiram um modelo já testado.', 'Payments, shipping and legal texts followed an already tested model.' ),
            ),
        ),
        array(
            'title' => atlas_t( 'Uma tecnologia, duas marcas', 'One technology, two brands' ),
            'text'  => atlas_t( 'O motor é o mesmo nas duas lojas. O que o cliente vê e lê é de cada marca.', 'The engine is the same in both stores. What the customer sees and reads belongs to each brand.' ),
            'list'  => array(
                atlas_t( 'Uma fala de animais e trata por tu; a outra fala de família e trata por você.', 'One talks about pets and speaks informally; the other talks about family and speaks formally.' ),
                atlas_t( 'Coleções por ocasião: Dia dos Namorados, Dia do Pai, Dia da Mãe, família e amigos.', 'Collections by occasion: Valentine\'s Day, Father\'s Day, Mother\'s Day, family and friends.' ),
                atlas_t( 'Fichas de produto reescritas para a marca, com a mesma informação técnica.', 'Product pages rewritten for the brand, with the same technical information.' ),
                atlas_t( 'Identidade própria: logótipo, cores e tipos de letra novos.', 'Its own identity: new logo, colours and typefaces.' ),
            ),
            'image' => array( 'desejos-personalizados/produto.jpg', atlas_t( 'Ficha da caneca com foto na loja Desejos Personalizados', 'The photo mug product page in the Desejos Personalizados store' ) ),
        ),
        array(
            'title' => atlas_t( 'Ver a prenda antes de pagar', 'Seeing the gift before paying' ),
            'text'  => atlas_t( 'O estúdio foi pensado primeiro para o telemóvel, em passos curtos. O cliente escolhe a foto, vê a prenda pronta no ecrã e só depois a junta ao carrinho.', 'The studio was designed for the phone first, in short steps. The customer chooses the photo, sees the finished gift on screen and only then adds it to the cart.' ),
            'list'  => array(
                atlas_t( 'Três passos, um ecrã de cada vez.', 'Three steps, one screen at a time.' ),
                atlas_t( 'Experimentar é grátis e não obriga a comprar.', 'Trying is free and does not commit you to buying.' ),
                atlas_t( 'Por ser uma peça feita por encomenda, o cliente aprova o que vê antes de pagar.', 'Because each piece is made to order, the customer approves what they see before paying.' ),
            ),
            'image' => array( 'desejos-personalizados/estudio.jpg', atlas_t( 'Primeiro passo do estúdio de personalização', 'The first step of the personalisation studio' ) ),
        ),
    ),
    'think'   => array(
        'title' => atlas_t( 'Como pensámos', 'How we thought about it' ),
        'items' => array(
            array( atlas_t( 'O trabalho feito não decide o caminho', 'Work already done does not decide the path' ), atlas_t( 'Havia uma loja pronta noutra tecnologia. Acabá-la seria mais confortável; não seria melhor para a marca. Preferimos perder esse trabalho a manter dois sistemas.', 'There was a finished store in another technology. Finishing it would have been more comfortable; it would not have been better for the brand. We chose to lose that work rather than maintain two systems.' ) ),
            array( atlas_t( 'A confiança já existia', 'The trust already existed' ), atlas_t( 'Uma marca com centenas de avaliações não começa do zero. A loja nova mostra-as, em vez de pedir ao cliente que acredite em promessas.', 'A brand with hundreds of reviews does not start from zero. The new store shows them, instead of asking the customer to believe promises.' ) ),
            array( atlas_t( 'Partilhar o motor, não a voz', 'Share the engine, not the voice' ), atlas_t( 'Duas lojas com o mesmo texto seriam uma loja repetida. O que é técnico é comum; tudo o que o cliente lê foi escrito para cada marca.', 'Two stores with the same copy would be one store repeated. What is technical is shared; everything the customer reads was written for each brand.' ) ),
            array( atlas_t( 'Mostrar antes de vender', 'Show before selling' ), atlas_t( 'Numa prenda personalizada, a dúvida é sempre «como vai ficar?». Responder a isso no ecrã vale mais do que qualquer descrição.', 'With a personalised gift, the doubt is always "how will it look?". Answering that on screen is worth more than any description.' ) ),
        ),
    ),
    'prompts' => array(
        'title' => atlas_t( 'Exemplos de instruções que demos à IA', 'Examples of instructions we gave the AI' ),
        'note'  => atlas_t( 'Adaptadas para publicar, sem dados internos nem de clientes.', 'Adapted for publication, with no internal or customer data.' ),
        'items' => array(
            array( atlas_t( 'A mesma ficha, outra voz', 'The same product page, another voice' ), atlas_t( 'Reescreve esta ficha de produto para a outra marca. Mantém medidas, materiais e cuidados tal como estão. Muda a voz: trata por você, fala de família e de ocasiões. Não acrescentes características.', 'Rewrite this product page for the other brand. Keep dimensions, materials and care exactly as they are. Change the voice: formal address, talk about family and occasions. Do not add features.' ) ),
            array( atlas_t( 'Aprender o tom da marca', 'Learning the brand\'s tone' ), atlas_t( 'Lê estas respostas antigas de apoio ao cliente, já sem nomes nem contactos, e descreve o tom em cinco regras com um exemplo cada. Não inventes regras que os exemplos não mostrem.', 'Read these old customer support replies, already stripped of names and contacts, and describe the tone in five rules with one example each. Do not invent rules the examples do not show.' ) ),
            array( atlas_t( 'Comum ou de cada marca', 'Shared or per brand' ), atlas_t( 'Compara as duas lojas e faz duas listas: o que deve ser igual nas duas (passos, regras, textos legais) e o que tem de ser próprio de cada uma (nome, voz, cores, ocasiões). Assinala os casos em dúvida.', 'Compare the two stores and make two lists: what should be the same in both (steps, rules, legal texts) and what must belong to each (name, voice, colours, occasions). Flag the doubtful cases.' ) ),
        ),
    ),
    'result'  => array(
        'title' => atlas_t( 'O resultado', 'The result' ),
        'items' => array(
            array( atlas_t( 'Uma loja onde antes havia mensagens', 'A store where there used to be messages' ), atlas_t( 'A marca tem agora loja própria, com 15 prendas, coleções por ocasião e a possibilidade de ver cada peça antes de a encomendar.', 'The brand now has its own store, with 15 gifts, collections by occasion and the ability to see each piece before ordering it.' ) ),
            array( atlas_t( 'Uma base para as duas marcas', 'One base for both brands' ), atlas_t( 'O que melhorarmos no estúdio de uma loja chega à outra, sem trabalho a dobrar.', 'Whatever we improve in one store\'s studio reaches the other, without double the work.' ) ),
        ),
    ),
    'cta'     => atlas_t( 'Vende pelas redes sociais e quer uma loja própria?', 'Selling on social media and want a store of your own?' ),
);
