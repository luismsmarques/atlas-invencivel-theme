<?php
/**
 * Caso: Attitude Waves.
 * Números conferidos na loja pública em dezembro de 2026.
 *
 * @package AtlasTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

return array(
    'name'    => 'Attitude Waves',
    'url'     => 'attitudewaves.com',
    'kind'    => atlas_t( 'Surf shop · loja Shopify', 'Surf shop · Shopify store' ),
    'title'   => atlas_t( 'Um catálogo de vários fornecedores, posto online produto a produto.', 'A catalogue from several suppliers, put online product by product.' ),
    'lead'    => atlas_t( 'A Attitude Waves é a surf shop do Pedro Soares. Tinha loja física e produtos espalhados por cinco fornecedores. Hoje tem uma loja online com tema próprio, onde cada produto entrou com tamanhos, ficha técnica, fotos e textos conferidos.', 'Attitude Waves is Pedro Soares\'s surf shop. It had a physical shop and products spread across five suppliers. Today it has an online store with its own theme, where every product went in with checked sizes, specifications, photos and copy.' ),
    'cover'   => 'attitude-waves.jpg',
    'facts'   => array(
        array( atlas_t( 'Cliente', 'Client' ), 'Pedro Soares' ),
        array( atlas_t( 'O que fizemos', 'What we did' ), atlas_t( 'Tema, catálogo, configuração da loja', 'Theme, catalogue, store setup' ) ),
        array( atlas_t( 'No ar desde', 'Live since' ), atlas_t( 'setembro de 2026', 'September 2026' ) ),
    ),
    'stats'   => array(
        array( '369', atlas_t( 'produtos online', 'products online' ) ),
        array( '780', atlas_t( 'tamanhos e combinações', 'sizes and combinations' ) ),
        array( '+790', atlas_t( 'fotos de produto', 'product photos' ) ),
        array( '+30', atlas_t( 'marcas', 'brands' ) ),
    ),
    'stats_note' => atlas_t( 'Números da loja em dezembro de 2026.', 'Store figures in December 2026.' ),
    'problem' => array(
        'title' => atlas_t( 'O ponto de partida', 'The starting point' ),
        'text'  => array(
            atlas_t( 'O Pedro vendia na loja física e a revendedores. O catálogo existia numa folha de cálculo com cerca de duzentas linhas, sem stock nem referências, e a informação de cada produto estava no portal de cada fornecedor, cada um com a sua forma de mostrar tamanhos, preços e disponibilidade.', 'Pedro sold in the physical shop and to resellers. The catalogue lived in a spreadsheet of about two hundred rows, with no stock or references, and each product\'s information sat in its supplier\'s portal, each with its own way of showing sizes, prices and availability.' ),
            atlas_t( 'Copiar tudo à mão levaria semanas e deixaria erros. E uma loja que vende o que não tem perde o cliente à primeira encomenda.', 'Copying everything by hand would take weeks and leave errors. And a store that sells what it does not have loses the customer on the first order.' ),
        ),
    ),
    'blocks'  => array(
        array(
            'title' => atlas_t( 'Um tema feito de raiz', 'A theme built from scratch' ),
            'text'  => atlas_t( 'Em vez de um tema comprado e de uma pilha de apps pagas, a loja tem um tema escrito para ela, em português, com o que este negócio precisa e mais nada.', 'Instead of a bought theme and a stack of paid apps, the store has a theme written for it, in Portuguese, with what this business needs and nothing else.' ),
            'list'  => array(
                atlas_t( 'Loja e serviços do Pedro lado a lado, logo no topo da página inicial.', 'The store and Pedro\'s services side by side, right at the top of the home page.' ),
                atlas_t( 'Produtos «por encomenda»: em vez do botão de compra, um pedido que o Pedro confirma.', '"On request" products: instead of the buy button, a request that Pedro confirms.' ),
                atlas_t( 'Pranchas «só levantamento», com o aviso na ficha e sem portes calculados.', '"Pickup only" boards, with the notice on the product page and no shipping calculated.' ),
                atlas_t( 'Campo de NIF no carrinho, para a fatura sair certa à primeira.', 'A tax number field in the cart, so the invoice is right first time.' ),
                atlas_t( 'Código de atleta na ficha do produto, com desconto para quem compra.', 'An athlete code on the product page, with a discount for the buyer.' ),
            ),
            'image' => array( 'attitude-waves/produto.jpg', atlas_t( 'Ficha de um fato de surf na loja, com tamanhos e código de atleta', 'A wetsuit product page in the store, with sizes and athlete code' ) ),
        ),
        array(
            'title' => atlas_t( 'A importação do catálogo', 'Importing the catalogue' ),
            'text'  => atlas_t( 'Foi a parte maior do trabalho. Lemos os portais B2B dos cinco fornecedores, produto a produto, e só depois criámos cada ficha na loja.', 'This was the biggest part of the work. We read the B2B portals of the five suppliers, product by product, and only then created each product in the store.' ),
            'list'  => array(
                atlas_t( 'Tamanhos como opções do mesmo produto, cada um com o seu stock.', 'Sizes as options of the same product, each with its own stock.' ),
                atlas_t( 'Ficha técnica só com dados do fornecedor: medidas, litragem, materiais.', 'Specifications only with supplier data: dimensions, volume, materials.' ),
                atlas_t( 'Descrição em português, escrita para quem compra e não copiada do catálogo.', 'A description in Portuguese, written for the buyer and not copied from the catalogue.' ),
                atlas_t( 'Título e descrição para o Google em todos os produtos e coleções.', 'Title and description for Google on every product and collection.' ),
                atlas_t( 'Todas as fotos que o fornecedor tem, com texto alternativo.', 'Every photo the supplier has, with alternative text.' ),
                atlas_t( 'Classe de portes atribuída pelo tipo de produto.', 'Shipping class assigned by product type.' ),
            ),
            'image' => array( 'attitude-waves/colecao.jpg', atlas_t( 'Coleção de bodyboard na loja, com filtros e 175 artigos', 'Bodyboard collection in the store, with filters and 175 items' ) ),
        ),
    ),
    'think'   => array(
        'title' => atlas_t( 'Como pensámos', 'How we thought about it' ),
        'items' => array(
            array( atlas_t( 'Só entra o que existe', 'Only what exists goes in' ), atlas_t( 'Um produto sem stock confirmado ou sem foto fica em rascunho. Preferimos uma loja mais pequena e certa a uma loja cheia de promessas.', 'A product with no confirmed stock or no photo stays as a draft. We prefer a smaller, correct store to one full of promises.' ) ),
            array( atlas_t( 'Cada número tem origem', 'Every number has a source' ), atlas_t( 'Nenhuma medida ou litragem é estimada. Se o fornecedor não publica o valor, a ficha não o mostra.', 'No dimension or volume is estimated. If the supplier does not publish the value, the product page does not show it.' ) ),
            array( atlas_t( 'O cliente decide, nós aplicamos', 'The client decides, we apply' ), atlas_t( 'O Pedro tem uma folha partilhada onde só mexe nos campos de decisão: preço novo, retirar, destacar. Cada alteração fica registada com data.', 'Pedro has a shared sheet where he only touches the decision fields: new price, remove, feature. Every change is logged with a date.' ) ),
            array( atlas_t( 'Conferir antes de escrever', 'Check before writing' ), atlas_t( 'Textos, ligações e nomes de marcas são conferidos com o que está realmente publicado na loja, não com o que nos lembramos.', 'Copy, links and brand names are checked against what is actually published in the store, not against what we remember.' ) ),
        ),
    ),
    'prompts' => array(
        'title' => atlas_t( 'Exemplos de instruções que demos à IA', 'Examples of instructions we gave the AI' ),
        'note'  => atlas_t( 'Adaptadas para publicar. A IA faz o trabalho repetitivo; as regras e a conferência final são nossas.', 'Adapted for publication. The AI does the repetitive work; the rules and the final check are ours.' ),
        'items' => array(
            array( atlas_t( 'Ler a ficha no portal do fornecedor', 'Reading the product in the supplier portal' ), atlas_t( 'Abre a ficha deste produto no portal e devolve a referência, a cor, os tamanhos com stock e o preço de venda recomendado. Se um valor não estiver na página, escreve «não indicado». Não estimes nem completes de memória.', 'Open this product in the portal and return the reference, the colour, the sizes in stock and the recommended retail price. If a value is not on the page, write "not stated". Do not estimate or fill in from memory.' ) ),
            array( atlas_t( 'Escrever a descrição', 'Writing the description' ), atlas_t( 'Escreve em português de Portugal, a tratar o cliente por tu. Um parágrafo a dizer para quem é o produto e quando faz sentido, e a seguir a ficha técnica só com os dados que te dei. Sem promessas de entrega e sem adjetivos de catálogo.', 'Write in European Portuguese, addressing the customer informally. One paragraph saying who the product is for and when it makes sense, followed by the specifications using only the data I gave you. No delivery promises and no catalogue adjectives.' ) ),
            array( atlas_t( 'Conferir antes de publicar', 'Checking before publishing' ), atlas_t( 'Compara o nome, o preço, os tamanhos e o stock de cada produto da loja com o portal do fornecedor. Mostra só as diferenças, com a origem de cada número. Não corrijas nada sem eu confirmar.', 'Compare the name, price, sizes and stock of each product in the store with the supplier portal. Show only the differences, with the source of each number. Do not correct anything until I confirm.' ) ),
        ),
    ),
    'result'  => array(
        'title' => atlas_t( 'O resultado', 'The result' ),
        'items' => array(
            array( atlas_t( 'Loja no ar e a vender', 'Store live and selling' ), atlas_t( 'Desde setembro de 2026, com envio para o continente e ilhas, levantamento na loja e os meios de pagamento habituais.', 'Since September 2026, shipping to mainland Portugal and the islands, in-store pickup and the usual payment methods.' ) ),
            array( atlas_t( 'Menos trabalho manual', 'Less manual work' ), atlas_t( 'O stock é conferido connosco nos portais dos fornecedores e corrigido na loja. O Pedro decide; não copia nem cola.', 'Stock is checked with us against the supplier portals and corrected in the store. Pedro decides; he does not copy and paste.' ) ),
        ),
    ),
    'quote_option' => 'atlas_case_attitude_quote',
    'quote_by'     => 'Pedro Soares, Attitude Waves',
    'cta'     => atlas_t( 'Tem um catálogo grande para pôr online?', 'Have a large catalogue to put online?' ),
);
