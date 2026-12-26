<?php
/**
 * Caso: Super Portistas (projeto próprio) — site e comunidade.
 *
 * @package AtlasTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$atlas_app_case = function_exists( 'atlas_case_url' ) ? atlas_case_url( 'app-super-portistas' ) : '';

return array(
    'name'    => 'Super Portistas',
    'url'     => 'superportistas.pt',
    'kind'    => atlas_t( 'Site e comunidade de adeptos · WordPress', 'Fan site and community · WordPress' ),
    'title'   => atlas_t( 'Um site de adeptos que se atualiza sozinho, para uma comunidade de 88 mil.', 'A fan site that updates itself, for a community of 88 thousand.' ),
    'lead'    => atlas_t( 'O Super Portistas é um projeto nosso, de adeptos para adeptos, sem ligação ao clube. Junta notícias, jogos e resultados num site em WordPress que publica com a ajuda de IA, e tem por trás um grupo de Facebook com 88 mil membros.', 'Super Portistas is a project of ours, by fans for fans, with no connection to the club. It brings news, fixtures and results together in a WordPress site that publishes with the help of AI, and has a Facebook group of 88 thousand members behind it.' ),
    'cover'   => 'super-portistas.jpg',
    'facts'   => array(
        array( atlas_t( 'Tipo', 'Type' ), atlas_t( 'Projeto próprio', 'Own project' ) ),
        array( atlas_t( 'O que fizemos', 'What we did' ), atlas_t( 'Site, automação de conteúdo, comunidade', 'Website, content automation, community' ) ),
        array( atlas_t( 'Plataforma', 'Platform' ), 'WordPress' ),
    ),
    'stats'   => array(
        array( '88 mil', atlas_t( 'membros no grupo de Facebook', 'members in the Facebook group' ) ),
        array( '29', atlas_t( 'equipas do clube acompanhadas', 'club teams followed' ) ),
    ),
    'stats_note' => atlas_t( 'Dezembro de 2026.', 'December 2026.' ),
    'problem' => array(
        'title' => atlas_t( 'O ponto de partida', 'The starting point' ),
        'text'  => array(
            atlas_t( 'Um site de adeptos vive de estar em dia: a notícia de há uma hora, o resultado do jogo dos juniores, o calendário de todas as modalidades. Feito à mão, isso é trabalho para uma redação.', 'A fan site lives on being up to date: the news from an hour ago, the result of the youth team\'s match, the calendar for every sport. Done by hand, that is work for a newsroom.' ),
            atlas_t( 'Não temos uma redação. Temos uma comunidade grande e a vontade de lhe dar um sítio melhor do que um grupo de Facebook.', 'We do not have a newsroom. We have a large community and the wish to give it a better place than a Facebook group.' ),
        ),
    ),
    'blocks'  => array(
        array(
            'title' => atlas_t( 'Conteúdo automático com IA', 'Automatic content with AI' ),
            'text'  => atlas_t( 'O site reúne notícias de várias fontes, trata-as com IA e publica-as, sempre com a fonte original indicada.', 'The site gathers news from several sources, processes it with AI and publishes it, always stating the original source.' ),
            'list'  => array(
                atlas_t( 'As notícias entram ao longo do dia, sem ninguém a copiar e colar.', 'News comes in throughout the day, with nobody copying and pasting.' ),
                atlas_t( 'Os cartões para as redes sociais são gerados a partir dos dados do jogo.', 'Social media cards are generated from match data.' ),
                atlas_t( 'As imagens são de fontes com licença livre ou geradas por IA, com registo dos créditos.', 'Images come from freely licensed sources or are AI-generated, with credits recorded.' ),
            ),
        ),
        array(
            'title' => atlas_t( 'Jogos e resultados de todas as equipas', 'Fixtures and results for every team' ),
            'text'  => atlas_t( 'Os dados dos jogos chegam de um serviço de dados desportivos e alimentam calendários, resultados, classificações e a página de cada jogo.', 'Match data arrives from a sports data service and feeds calendars, results, standings and each match page.' ),
            'list'  => array(
                atlas_t( 'Calendário por equipa: principal, B, sub-19, sub-17 e modalidades.', 'Calendar by team: first team, B team, under-19, under-17 and other sports.' ),
                atlas_t( 'O adepto pode juntar os jogos ao calendário do telemóvel.', 'Fans can add the matches to their phone calendar.' ),
                atlas_t( 'Cada jogo tem resumo, estatísticas e confronto direto.', 'Each match has a summary, statistics and head-to-head.' ),
            ),
            'image' => array( 'super-portistas/jogos.jpg', atlas_t( 'Página de próximos jogos do Super Portistas, com filtros por equipa', 'The upcoming fixtures page of Super Portistas, with filters by team' ) ),
        ),
        array(
            'title' => atlas_t( 'WordPress preparado para os dias de jogo', 'WordPress ready for match days' ),
            'text'  => atlas_t( 'O tráfego de um site de futebol não é constante: concentra-se à volta dos jogos. O site corre em WordPress com plugins escritos por nós para cada função.', 'A football site\'s traffic is not constant: it concentrates around matches. The site runs on WordPress with plugins written by us for each function.' ),
            'list'  => array(
                atlas_t( 'Um plugin por função: notícias, dados dos jogos, fontes, cartões sociais.', 'One plugin per function: news, match data, sources, social cards.' ),
                atlas_t( 'Alterações testadas num ramo de desenvolvimento antes de irem para produção.', 'Changes tested on a development branch before going to production.' ),
                atlas_t( 'A mesma base alimenta a app para iPhone e Android.', 'The same base feeds the app for iPhone and Android.' ),
            ),
        ),
    ),
    'think'   => array(
        'title' => atlas_t( 'Como pensamos', 'How we think about it' ),
        'items' => array(
            array( atlas_t( 'A comunidade primeiro', 'Community first' ), atlas_t( 'O site existe porque já havia gente interessada. A tecnologia serve para lhe dar melhor informação, não para a substituir.', 'The site exists because there were already interested people. Technology is there to give them better information, not to replace them.' ) ),
            array( atlas_t( 'Automatizar o que se repete', 'Automate what repeats' ), atlas_t( 'Resultados, calendários e cartões são iguais todas as semanas. É aí que a automação poupa tempo sem custar qualidade.', 'Results, calendars and cards are the same every week. That is where automation saves time without costing quality.' ) ),
            array( atlas_t( 'Dizer sempre a fonte', 'Always state the source' ), atlas_t( 'Conteúdo tratado com IA não dispensa dizer de onde veio. Cada notícia indica a fonte original e a data.', 'Content processed with AI still has to say where it came from. Each news item states the original source and date.' ) ),
            array( atlas_t( 'Não oficial, e dito com clareza', 'Unofficial, and clearly said' ), atlas_t( 'É um projeto de adeptos, independente do clube. Dizemo-lo no site e na app.', 'It is a fan project, independent of the club. We say so on the site and in the app.' ) ),
        ),
    ),
    'prompts' => array(
        'title' => atlas_t( 'Exemplos de instruções que demos à IA', 'Examples of instructions we gave the AI' ),
        'note'  => atlas_t( 'Adaptadas para publicar.', 'Adapted for publication.' ),
        'items' => array(
            array( atlas_t( 'Tratar uma notícia', 'Processing a news item' ), atlas_t( 'Resume esta notícia em português de Portugal, sem acrescentar factos nem opinião. Mantém nomes, datas e números como estão na fonte e indica a fonte no fim.', 'Summarise this news item in European Portuguese, adding no facts or opinion. Keep names, dates and numbers as they are in the source and state the source at the end.' ) ),
            array( atlas_t( 'Cartão do jogo', 'Match card' ), atlas_t( 'Com estes dados do jogo, preenche o cartão: equipas, resultado, marcadores e minuto. Se faltar um dado, deixa o campo vazio; não o inventes.', 'With this match data, fill in the card: teams, score, scorers and minute. If a piece of data is missing, leave the field empty; do not invent it.' ) ),
            array( atlas_t( 'Rever antes de publicar', 'Review before publishing' ), atlas_t( 'Compara o texto final com a fonte e lista qualquer nome, número ou citação que não esteja lá. Não corrijas; mostra-me.', 'Compare the final text with the source and list any name, number or quote that is not there. Do not correct; show me.' ) ),
        ),
    ),
    'result'  => array(
        'title' => atlas_t( 'O resultado', 'The result' ),
        'items' => array_merge(
            array(
                array( atlas_t( 'Um site sempre em dia', 'A site that is always up to date' ), atlas_t( 'Notícias, jogos e resultados das 29 equipas, sem uma redação por trás.', 'News, fixtures and results for the 29 teams, with no newsroom behind it.' ) ),
                array( atlas_t( 'Uma casa para a comunidade', 'A home for the community' ), atlas_t( 'Os 88 mil membros do grupo têm agora um site e uma app para onde ir.', 'The 88 thousand group members now have a site and an app to go to.' ) ),
            ),
            array()
        ),
    ),
    'more'    => $atlas_app_case ? array( atlas_t( 'Ler também: o caso da app Super Portistas', 'Read also: the Super Portistas app case' ), $atlas_app_case ) : array(),
    'cta'     => atlas_t( 'Tem um site que precisa de se atualizar sozinho?', 'Have a website that needs to update itself?' ),
);
