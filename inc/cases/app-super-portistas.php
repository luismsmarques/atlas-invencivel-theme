<?php
/**
 * Caso: app Super Portistas (projeto próprio).
 * Dados da ficha na App Store em dezembro de 2026.
 *
 * @package AtlasTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

return array(
    'name'    => atlas_t( 'App Super Portistas', 'Super Portistas app' ),
    'url'     => 'apps.apple.com/pt/app/super-portistas-adeptos/id6819623796',
    'kind'    => atlas_t( 'App nativa · iPhone e Android', 'Native app · iPhone and Android' ),
    'title'   => atlas_t( 'A comunidade no bolso: uma app nativa nas duas lojas.', 'The community in your pocket: a native app in both stores.' ),
    'lead'    => atlas_t( 'A app Super Portistas leva o site para o telemóvel: notícias, jogos ao minuto das 29 equipas, golos em vídeo e um espaço para os adeptos conversarem. É gratuita, está na App Store e no Google Play e foi publicada com a conta de programador da Atlas Invencível.', 'The Super Portistas app takes the site to the phone: news, live matches for the 29 teams, goals on video and a space for fans to talk. It is free, available on the App Store and Google Play, and was published under Atlas Invencível\'s developer account.' ),
    'cover'   => 'app-super-portistas/app-store.jpg',
    'facts'   => array(
        array( atlas_t( 'Tipo', 'Type' ), atlas_t( 'Projeto próprio', 'Own project' ) ),
        array( atlas_t( 'O que fizemos', 'What we did' ), atlas_t( 'App, publicação nas lojas, ligação ao site', 'App, store publishing, link to the site' ) ),
        array( 'Google Play', 'pt.superportistas.app' ),
    ),
    'stats'   => array(
        array( '4,9', atlas_t( 'em 21 classificações na App Store', 'from 21 ratings on the App Store' ) ),
        array( '29', atlas_t( 'equipas com jogos ao minuto', 'teams with live matches' ) ),
        array( '2', atlas_t( 'lojas: App Store e Google Play', 'stores: App Store and Google Play' ) ),
    ),
    'stats_note' => atlas_t( 'Ficha da App Store em dezembro de 2026.', 'App Store listing in December 2026.' ),
    'problem' => array(
        'title' => atlas_t( 'O ponto de partida', 'The starting point' ),
        'text'  => array(
            atlas_t( 'Quem segue um clube quer saber do golo no momento, não quando abrir o site. Isso pede notificações, e as notificações pedem uma app.', 'Someone who follows a club wants to know about the goal as it happens, not when they open the site. That calls for notifications, and notifications call for an app.' ),
            atlas_t( 'O site já tinha as notícias e os dados dos jogos. Faltava levá-los para o telemóvel sem construir tudo outra vez.', 'The site already had the news and the match data. What was missing was taking them to the phone without building everything again.' ),
        ),
    ),
    'blocks'  => array(
        array(
            'title' => atlas_t( 'O que a app faz', 'What the app does' ),
            'text'  => atlas_t( 'Quatro coisas, todas à distância de um toque.', 'Four things, all one tap away.' ),
            'list'  => array(
                atlas_t( 'Início: um feed só com notícias do clube, com a fonte e a data de cada uma.', 'Home: a feed with club news only, with the source and date of each item.' ),
                atlas_t( 'Jogos: calendário e resultados ao minuto, com onze inicial, estatísticas e tabela.', 'Matches: calendar and live results, with line-ups, statistics and table.' ),
                atlas_t( 'Equipas: o adepto escolhe as que quer seguir, do futebol às modalidades.', 'Teams: fans choose which ones to follow, from football to other sports.' ),
                atlas_t( 'Café: um espaço para conversar com outros adeptos.', 'Café: a space to talk with other fans.' ),
            ),
        ),
        array(
            'title' => atlas_t( 'Uma base, três ecrãs', 'One base, three screens' ),
            'text'  => atlas_t( 'A app não tem conteúdo próprio para manter. Lê o mesmo que o site, por isso o que é publicado uma vez aparece no computador, no telemóvel e na app.', 'The app has no content of its own to maintain. It reads the same as the site, so what is published once appears on the computer, the phone and the app.' ),
            'list'  => array(
                atlas_t( 'Um só sítio para corrigir um erro.', 'A single place to fix an error.' ),
                atlas_t( 'Notícias e jogos novos aparecem na app sem ser preciso publicar uma versão nova.', 'New news and matches appear in the app with no need to publish a new version.' ),
            ),
        ),
        array(
            'title' => atlas_t( 'Passar na revisão das duas lojas', 'Getting through review in both stores' ),
            'text'  => atlas_t( 'Publicar uma app sobre um clube sem ser o clube obriga a cuidados que as lojas verificam.', 'Publishing an app about a club without being the club requires care that the stores check.' ),
            'list'  => array(
                atlas_t( 'A ficha diz que a app não é oficial e não tem ligação ao clube.', 'The listing states that the app is unofficial and has no connection to the club.' ),
                atlas_t( 'Classificação etária e política de privacidade declaradas.', 'Age rating and privacy policy declared.' ),
                atlas_t( 'Conta de programador da empresa, não de uma pessoa.', 'A company developer account, not a personal one.' ),
            ),
        ),
    ),
    'think'   => array(
        'title' => atlas_t( 'Como pensamos', 'How we think about it' ),
        'items' => array(
            array( atlas_t( 'Uma app só quando há razão', 'An app only when there is a reason' ), atlas_t( 'A maioria dos negócios não precisa de app. Este precisava, por causa das notificações e do uso diário.', 'Most businesses do not need an app. This one did, because of notifications and daily use.' ) ),
            array( atlas_t( 'Não duplicar o conteúdo', 'Do not duplicate content' ), atlas_t( 'Uma app com conteúdo próprio é um segundo site para manter. Esta lê o primeiro.', 'An app with its own content is a second site to maintain. This one reads the first.' ) ),
            array( atlas_t( 'A loja de apps é um cliente exigente', 'The app store is a demanding client' ), atlas_t( 'Vale a pena ler as regras antes de desenhar. Uma rejeição custa semanas.', 'It pays to read the rules before designing. A rejection costs weeks.' ) ),
            array( atlas_t( 'Medir pelo uso, não pelas instalações', 'Measure by use, not installs' ), atlas_t( 'Interessa quem volta no dia de jogo. É para isso que a app existe.', 'What matters is who comes back on match day. That is what the app is for.' ) ),
        ),
    ),
    'prompts' => array(
        'title' => atlas_t( 'Exemplos de instruções que demos à IA', 'Examples of instructions we gave the AI' ),
        'note'  => atlas_t( 'Adaptadas para publicar.', 'Adapted for publication.' ),
        'items' => array(
            array( atlas_t( 'Do site para a app', 'From the site to the app' ), atlas_t( 'Lista o que o site já fornece em dados (notícias, jogos, equipas) e o que a app precisa a mais. Não proponhas nada que obrigue a manter conteúdo em dois sítios.', 'List what the site already provides as data (news, matches, teams) and what the app needs on top. Do not propose anything that requires maintaining content in two places.' ) ),
            array( atlas_t( 'Ficha da loja', 'Store listing' ), atlas_t( 'Escreve a descrição da app em português de Portugal: o que faz em quatro pontos e, no topo, que não é oficial nem tem ligação ao clube. Sem superlativos.', 'Write the app description in European Portuguese: what it does in four points and, at the top, that it is unofficial and has no connection to the club. No superlatives.' ) ),
            array( atlas_t( 'Antes de submeter', 'Before submitting' ), atlas_t( 'Percorre as regras de revisão da loja e diz-me, ponto a ponto, o que esta app cumpre, o que não cumpre e o que não consegues confirmar.', 'Go through the store\'s review rules and tell me, point by point, what this app meets, what it does not and what you cannot confirm.' ) ),
        ),
    ),
    'result'  => array(
        'title' => atlas_t( 'O resultado', 'The result' ),
        'items' => array(
            array( atlas_t( 'Aprovada nas duas lojas', 'Approved in both stores' ), atlas_t( 'Disponível para iPhone e Android, gratuita.', 'Available for iPhone and Android, free.' ) ),
            array( atlas_t( 'Bem recebida por quem a usa', 'Well received by those who use it' ), atlas_t( '4,9 em 21 classificações na App Store, em dezembro de 2026.', '4.9 from 21 ratings on the App Store, in December 2026.' ) ),
        ),
    ),
    'links'   => array(
        array( 'App Store', 'https://apps.apple.com/pt/app/super-portistas-adeptos/id6819623796' ),
        array( 'Google Play', 'https://play.google.com/store/apps/details?id=pt.superportistas.app' ),
    ),
    'cta'     => atlas_t( 'Está a pensar numa app para o seu negócio?', 'Thinking about an app for your business?' ),
);
