<?php
/**
 * Caso: É Golo (projeto próprio).
 *
 * @package AtlasTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

return array(
    'name'    => 'É Golo',
    'url'     => 'egolo.pt',
    'kind'    => atlas_t( 'Site de futebol · dados em tempo real', 'Football site · real-time data' ),
    'title'   => atlas_t( 'Futebol português ao minuto, com um motor que serve vários sites.', 'Portuguese football by the minute, with an engine that serves several sites.' ),
    'lead'    => atlas_t( 'O É Golo é um projeto nosso: notícias, jogos, vídeos, capas dos jornais, competições e estatísticas do futebol português. Por baixo está um motor de dados e de conteúdo que construímos uma vez e que usamos em mais do que um site.', 'É Golo is a project of ours: news, matches, videos, newspaper front pages, competitions and statistics for Portuguese football. Underneath is a data and content engine that we built once and use on more than one site.' ),
    'cover'   => 'e-golo.jpg',
    'facts'   => array(
        array( atlas_t( 'Tipo', 'Type' ), atlas_t( 'Projeto próprio', 'Own project' ) ),
        array( atlas_t( 'O que fizemos', 'What we did' ), atlas_t( 'Site, motor de dados, cartões sociais', 'Website, data engine, social cards' ) ),
        array( atlas_t( 'Plataforma', 'Platform' ), 'WordPress' ),
    ),
    'stats'   => array(),
    'problem' => array(
        'title' => atlas_t( 'O ponto de partida', 'The starting point' ),
        'text'  => array(
            atlas_t( 'Um site de futebol é, em grande parte, dados: quem joga, quando, quanto ficou, como está a tabela. São milhares de páginas que mudam todas as semanas e que ninguém consegue manter à mão.', 'A football site is, to a large extent, data: who plays, when, what the score was, how the table stands. That is thousands of pages that change every week and that nobody can maintain by hand.' ),
            atlas_t( 'Os dados vêm de um serviço externo de dados desportivos. O nosso trabalho foi a camada por cima: transformá-los em páginas que se leem bem, em português, e que se atualizam sozinhas.', 'The data comes from an external sports data service. Our work was the layer on top: turning it into pages that read well, in Portuguese, and that update themselves.' ),
        ),
    ),
    'blocks'  => array(
        array(
            'title' => atlas_t( 'Dados em tempo real', 'Real-time data' ),
            'text'  => atlas_t( 'Classificações, jornadas, marcadores e resultados aparecem no site sem intervenção, à medida que os jogos acontecem.', 'Standings, rounds, scorers and results appear on the site with no intervention, as matches happen.' ),
            'list'  => array(
                atlas_t( 'Páginas de jogos, de competições e de estatísticas, sempre com os dados mais recentes.', 'Pages for matches, competitions and statistics, always with the latest data.' ),
                atlas_t( 'Os próximos jogos sempre à vista, com dia e hora.', 'Upcoming matches always in view, with day and time.' ),
                atlas_t( 'O adepto escolhe o seu clube e o site passa a mostrar-lhe primeiro o que é dele.', 'Fans choose their club and the site then shows them what is theirs first.' ),
                atlas_t( 'Um «número do dia» tirado das estatísticas, escrito em frase.', 'A "number of the day" drawn from the statistics, written as a sentence.' ),
            ),
        ),
        array(
            'title' => atlas_t( 'Um motor, vários sites', 'One engine, several sites' ),
            'text'  => atlas_t( 'A ligação aos dados, o tratamento das notícias e as páginas de jogo foram construídos como peças independentes. O mesmo motor serve mais do que um site de futebol, cada um com a sua marca e o seu público.', 'The data connection, the news processing and the match pages were built as independent pieces. The same engine serves more than one football site, each with its own brand and audience.' ),
            'list'  => array(
                atlas_t( 'Uma correção feita num sítio chega a todos.', 'A fix made in one place reaches all of them.' ),
                atlas_t( 'Cada site decide o que mostra: todas as equipas ou só um clube.', 'Each site decides what it shows: every team or a single club.' ),
                atlas_t( 'O que se aprende num site melhora os outros.', 'What is learned on one site improves the others.' ),
            ),
        ),
        array(
            'title' => atlas_t( 'Cartões sociais automáticos', 'Automatic social cards' ),
            'text'  => atlas_t( 'Para cada jogo, o motor gera as imagens para as redes sociais a partir dos dados: antes, durante e depois.', 'For each match, the engine generates the social media images from the data: before, during and after.' ),
            'list'  => array(
                atlas_t( 'Antes do jogo: equipas, dia e hora.', 'Before the match: teams, day and time.' ),
                atlas_t( 'No fim: o resultado.', 'At the end: the score.' ),
                atlas_t( 'Sempre com o mesmo desenho, sem ninguém abrir um editor de imagem.', 'Always with the same design, with nobody opening an image editor.' ),
            ),
        ),
    ),
    'think'   => array(
        'title' => atlas_t( 'Como pensamos', 'How we think about it' ),
        'items' => array(
            array( atlas_t( 'Comprar os dados, construir a experiência', 'Buy the data, build the experience' ), atlas_t( 'Recolher resultados de futebol não é o nosso negócio. Apresentá-los bem, em português e depressa, é.', 'Collecting football results is not our business. Presenting them well, in Portuguese and fast, is.' ) ),
            array( atlas_t( 'Construir uma vez', 'Build once' ), atlas_t( 'Se uma peça serve dois sites, é feita para servir os dois desde o início. Copiar código entre projetos é dívida.', 'If a piece serves two sites, it is built to serve both from the start. Copying code between projects is debt.' ) ),
            array( atlas_t( 'O dado em falta fica em branco', 'Missing data stays blank' ), atlas_t( 'Um resultado errado é pior do que um resultado que ainda não chegou. Onde não há dado, não se inventa.', 'A wrong result is worse than a result that has not arrived yet. Where there is no data, nothing is invented.' ) ),
            array( atlas_t( 'Pensar no telemóvel', 'Think of the phone' ), atlas_t( 'Quem consulta um resultado está, quase sempre, de telemóvel na mão. As tabelas e os jogos são desenhados para esse ecrã.', 'Someone checking a result almost always has a phone in hand. Tables and matches are designed for that screen.' ) ),
        ),
    ),
    'prompts' => array(
        'title' => atlas_t( 'Exemplos de instruções que demos à IA', 'Examples of instructions we gave the AI' ),
        'note'  => atlas_t( 'Adaptadas para publicar.', 'Adapted for publication.' ),
        'items' => array(
            array( atlas_t( 'Ler a documentação dos dados', 'Reading the data documentation' ), atlas_t( 'Lê a documentação deste serviço de dados e diz-me que pedidos preciso para mostrar uma classificação com forma recente. Indica o custo de cada pedido e o que pode ser guardado em cache.', 'Read this data service\'s documentation and tell me which requests I need to show standings with recent form. State the cost of each request and what can be cached.' ) ),
            array( atlas_t( 'O número do dia', 'The number of the day' ), atlas_t( 'A partir destas estatísticas, escolhe um número que seja verdadeiro hoje e escreve-o numa frase curta. Diz de que dado o tiraste. Se nenhum for interessante, diz que não há.', 'From these statistics, pick one number that is true today and write it in a short sentence. Say which data point you took it from. If none is interesting, say there is none.' ) ),
            array( atlas_t( 'Uma peça para dois sites', 'One piece for two sites' ), atlas_t( 'Este módulo vai ser usado em dois sites com marcas diferentes. Lista tudo o que nele está preso a uma marca (cores, nomes, textos) e propõe como passar isso para configuração.', 'This module will be used on two sites with different brands. List everything in it that is tied to a brand (colours, names, copy) and propose how to move that into configuration.' ) ),
        ),
    ),
    'result'  => array(
        'title' => atlas_t( 'O resultado', 'The result' ),
        'items' => array(
            array( atlas_t( 'Um site que se mantém sozinho', 'A site that maintains itself' ), atlas_t( 'Classificações, jogos e estatísticas atualizam-se sem ninguém lhes tocar.', 'Standings, matches and statistics update with nobody touching them.' ) ),
            array( atlas_t( 'Um motor reaproveitado', 'A reused engine' ), atlas_t( 'O que construímos para um site de futebol serve hoje mais do que um.', 'What we built for one football site now serves more than one.' ) ),
        ),
    ),
    'cta'     => atlas_t( 'Tem dados que deviam estar a trabalhar por si?', 'Have data that should be working for you?' ),
);
