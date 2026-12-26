<?php
/**
 * Caso: Up and Go SUP.
 * Números do Search Console (12 meses até dezembro de 2026) e da caixa de email do site.
 *
 * @package AtlasTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

return array(
    'name'    => 'Up and Go SUP',
    'url'     => 'upandgosup.com',
    'kind'    => atlas_t( 'Escola de surf e SUP · site e SEO', 'Surf and SUP school · website and SEO' ),
    'title'   => atlas_t( 'Aparecer no Google a quem procura aulas de surf em Vila do Conde.', 'Showing up on Google for people looking for surf lessons in Vila do Conde.' ),
    'lead'    => atlas_t( 'A Up and Go é uma escola de surf e stand up paddle na praia de Azurara. Trabalhamos o site há um ano: quem pesquisa pela zona encontra a escola nos primeiros resultados e os pedidos chegam pelo próprio site.', 'Up and Go is a surf and stand up paddle school on Azurara beach. We have worked on the site for a year: people searching the area find the school in the top results and requests arrive through the site itself.' ),
    'cover'   => 'up-and-go-sup.jpg',
    'facts'   => array(
        array( atlas_t( 'Cliente', 'Client' ), 'Up and Go Sup & Surf' ),
        array( atlas_t( 'O que fazemos', 'What we do' ), atlas_t( 'Site, SEO local, manutenção', 'Website, local SEO, maintenance' ) ),
        array( atlas_t( 'Onde', 'Where' ), 'Azurara, Vila do Conde' ),
    ),
    'stats'   => array(
        array( '784', atlas_t( 'cliques vindos do Google', 'clicks from Google' ) ),
        array( '18,7 mil', atlas_t( 'vezes mostrado nas pesquisas', 'times shown in searches' ) ),
        array( '6,3', atlas_t( 'posição média', 'average position' ) ),
        array( '~40', atlas_t( 'pedidos pelo site, março a outubro', 'requests through the site, March to October' ) ),
    ),
    'stats_note' => atlas_t( 'Pesquisa Google nos 12 meses até dezembro de 2026. Pedidos contados na caixa de email do site em 2026.', 'Google Search in the 12 months to December 2026. Requests counted in the site\'s mailbox in 2026.' ),
    'problem' => array(
        'title' => atlas_t( 'O ponto de partida', 'The starting point' ),
        'text'  => array(
            atlas_t( 'Uma escola de surf vive de quem está perto e de quem vem de férias. Uns e outros fazem a mesma coisa antes de reservar: pesquisam «surf» e o nome da terra.', 'A surf school lives on people nearby and people on holiday. Both do the same thing before booking: they search for "surf" and the name of the town.' ),
            atlas_t( 'O trabalho é garantir que a escola aparece nessas pesquisas, que a página responde ao que a pessoa quer saber e que reservar ou perguntar demora um minuto.', 'The job is to make sure the school shows up in those searches, that the page answers what the person wants to know, and that booking or asking takes a minute.' ),
        ),
    ),
    'blocks'  => array(
        array(
            'title' => atlas_t( 'Uma página por intenção de pesquisa', 'One page per search intent' ),
            'text'  => atlas_t( 'Quem procura aulas de surf e quem procura stand up paddle não quer a mesma página. Cada atividade tem a sua, escrita para a zona.', 'Someone looking for surf lessons and someone looking for stand up paddle do not want the same page. Each activity has its own, written for the area.' ),
            'list'  => array(
                atlas_t( '«surf vila do conde»: posição média 2,1.', '"surf vila do conde": average position 2.1.' ),
                atlas_t( '«stand up paddle vila do conde»: posição média 1,9.', '"stand up paddle vila do conde": average position 1.9.' ),
                atlas_t( '«aulas de surf vila do conde»: posição média 2,3.', '"aulas de surf vila do conde": average position 2.3.' ),
                atlas_t( '«escola de surf azurara»: posição média 3,7.', '"escola de surf azurara": average position 3.7.' ),
            ),
            'image' => array( 'up-and-go-sup/surf.jpg', atlas_t( 'Página de surf do site da Up and Go, com o botão de reserva', 'The surf page of the Up and Go website, with the booking button' ) ),
        ),
        array(
            'title' => atlas_t( 'Reservar e perguntar sem sair do site', 'Booking and asking without leaving the site' ),
            'text'  => atlas_t( 'O botão de reserva está sempre à vista e leva a uma página só para isso, separada por surf e SUP. Os pedidos chegam à caixa de email da escola.', 'The booking button is always in view and leads to a page just for that, split between surf and SUP. Requests arrive in the school\'s mailbox.' ),
            'list'  => array(
                atlas_t( 'Cerca de 40 pedidos pelos formulários do site entre março e outubro de 2026.', 'About 40 requests through the site\'s forms between March and October 2026.' ),
                atlas_t( 'Julho foi o mês mais forte, com 14.', 'July was the strongest month, with 14.' ),
                atlas_t( 'Os cliques em reservar passaram a ser medidos, para sabermos o que funciona.', 'Clicks on booking are now measured, so we know what works.' ),
            ),
            'image' => array( 'up-and-go-sup/reservas.jpg', atlas_t( 'Página de reservas do site, com aulas de surf e de SUP', 'The booking page of the site, with surf and SUP lessons' ) ),
        ),
        array(
            'title' => atlas_t( 'As melhorias técnicas', 'The technical improvements' ),
            'text'  => atlas_t( 'Em dezembro de 2026 fizemos uma revisão completa, com cópia de segurança antes de tocar em qualquer coisa. Os números desta página são anteriores a esta revisão.', 'In December 2026 we did a full review, with a backup before touching anything. The figures on this page predate this review.' ),
            'list'  => array(
                atlas_t( 'Título, descrição e um só título principal em cada página.', 'Title, description and a single main heading on every page.' ),
                atlas_t( 'Dados de negócio local para o Google: morada, contactos, horário.', 'Local business data for Google: address, contacts, opening hours.' ),
                atlas_t( 'Texto alternativo nas imagens e um endereço antigo redirecionado.', 'Alternative text on images and an old address redirected.' ),
                atlas_t( 'Plugins e temas atualizados.', 'Plugins and themes updated.' ),
                atlas_t( 'Aviso de cookies e políticas de privacidade e de cookies.', 'Cookie notice and privacy and cookie policies.' ),
                atlas_t( 'Tipos de letra servidos pelo próprio site.', 'Fonts served by the site itself.' ),
                atlas_t( 'Primeiro teste de como a escola aparece nas respostas de assistentes de IA.', 'A first test of how the school appears in AI assistant answers.' ),
            ),
        ),
    ),
    'think'   => array(
        'title' => atlas_t( 'Como pensamos', 'How we think about it' ),
        'items' => array(
            array( atlas_t( 'Local primeiro', 'Local first' ), atlas_t( 'Uma escola de praia não precisa de aparecer em todo o país. Precisa de ser a resposta óbvia para a sua terra e as terras vizinhas.', 'A beach school does not need to show up across the country. It needs to be the obvious answer for its town and the neighbouring ones.' ) ),
            array( atlas_t( 'Medir antes de mexer', 'Measure before changing' ), atlas_t( 'Partimos das pesquisas reais das pessoas, não de palpites. O que já traz visitas protege-se; o que está na segunda página trabalha-se.', 'We start from people\'s real searches, not hunches. What already brings visits is protected; what sits on page two gets worked on.' ) ),
            array( atlas_t( 'Cópia de segurança, sempre', 'Backup, always' ), atlas_t( 'Num site que recebe reservas, nenhuma atualização vale um dia em baixo. Primeiro guarda-se tudo, depois muda-se, depois confirma-se.', 'On a site that takes bookings, no update is worth a day offline. First save everything, then change, then confirm.' ) ),
            array( atlas_t( 'Dizer o que ainda não sabemos', 'Saying what we do not yet know' ), atlas_t( 'A revisão técnica é recente e o efeito dela ainda não se vê nos números. Voltamos a medir e atualizamos este caso.', 'The technical review is recent and its effect does not yet show in the numbers. We will measure again and update this case.' ) ),
        ),
    ),
    'prompts' => array(
        'title' => atlas_t( 'Exemplos de instruções que demos à IA', 'Examples of instructions we gave the AI' ),
        'note'  => atlas_t( 'Adaptadas para publicar. A IA lê e compara depressa; o que muda no site é decidido e conferido por nós.', 'Adapted for publication. The AI reads and compares quickly; what changes on the site is decided and checked by us.' ),
        'items' => array(
            array( atlas_t( 'Auditar uma página', 'Auditing a page' ), atlas_t( 'Lê esta página como a veria o Google: título, descrição, títulos de secção, texto e dados estruturados. Lista o que falta ou está repetido, por ordem de impacto. Não proponhas texto novo ainda.', 'Read this page as Google would see it: title, description, headings, copy and structured data. List what is missing or duplicated, in order of impact. Do not propose new copy yet.' ) ),
            array( atlas_t( 'Escrever para a pesquisa local', 'Writing for local search' ), atlas_t( 'Propõe o título e a descrição desta página para quem pesquisa a atividade e o nome da terra. Usa as palavras que as pessoas escrevem, sem as repetir à força. Diz o que a escola oferece e onde.', 'Propose the title and description of this page for someone searching the activity and the name of the town. Use the words people type, without forcing repetition. Say what the school offers and where.' ) ),
            array( atlas_t( 'Testar a visibilidade em IA', 'Testing AI visibility' ), atlas_t( 'Faz estas perguntas como um turista faria e regista, para cada uma, se a escola é mencionada, em que posição e com que informação. Não corrijas as respostas; só regista.', 'Ask these questions as a tourist would and record, for each, whether the school is mentioned, in what position and with what information. Do not correct the answers; just record.' ) ),
        ),
    ),
    'result'  => array(
        'title' => atlas_t( 'O resultado', 'The result' ),
        'items' => array(
            array( atlas_t( 'Nos primeiros resultados da zona', 'In the top results for the area' ), atlas_t( 'Para surf e stand up paddle em Vila do Conde, a escola aparece em média entre a primeira e a terceira posição.', 'For surf and stand up paddle in Vila do Conde, the school appears on average between first and third position.' ) ),
            array( atlas_t( 'Pedidos que chegam pelo site', 'Requests that arrive through the site' ), atlas_t( 'Cerca de 40 em oito meses, concentrados no verão, sem contar quem telefonou ou escreveu por outras vias.', 'About 40 in eight months, concentrated in summer, not counting those who phoned or wrote through other channels.' ) ),
        ),
    ),
    'quote_option' => 'atlas_case_upandgo_quote',
    'quote_by'     => 'Up and Go Sup & Surf',
    'cta'     => atlas_t( 'Quer ser encontrado no Google na sua zona?', 'Want to be found on Google in your area?' ),
);
