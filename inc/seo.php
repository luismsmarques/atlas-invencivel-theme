<?php
/**
 * SEO de base por cima do Yoast: descrições, imagem de partilha, títulos,
 * artigos indexáveis, arquivo de autor desligado e utilizadores fora da API pública.
 *
 * @package AtlasTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Artigos e categorias indexáveis; arquivo de autor desligado (revelava o nome de utilizador).
add_filter(
    'option_wpseo_titles',
    function ( $o ) {
        if ( is_array( $o ) ) {
            $o['noindex-post']         = false;
            $o['noindex-tax-category'] = false;
            $o['disable-author']       = true;
        }
        return $o;
    }
);

// Salvaguarda própria: o arquivo de autor e ?author=N vão para a página inicial.
add_action(
    'template_redirect',
    function () {
        if ( is_author() || ( isset( $_GET['author'] ) && ! is_admin() ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            wp_safe_redirect( home_url( '/' ), 301 );
            exit;
        }
    },
    1
);

// Lista de utilizadores fora da API para quem não tem sessão.
add_filter(
    'rest_endpoints',
    function ( $endpoints ) {
        if ( ! is_user_logged_in() ) {
            unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
        }
        return $endpoints;
    }
);

/**
 * Corta um texto para descrição, sem partir palavras.
 */
function atlas_seo_trim( $text, $max = 155 ) {
    $text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) );
    if ( mb_strlen( $text ) <= $max ) {
        return $text;
    }
    $cut = mb_substr( $text, 0, $max );
    $sp  = mb_strrpos( $cut, ' ' );
    return rtrim( $sp ? mb_substr( $cut, 0, $sp ) : $cut, ' ,;:.' ) . '…';
}

/**
 * Descrição da página atual quando o Yoast não tem nenhuma.
 */
function atlas_seo_description() {
    if ( is_front_page() ) {
        return atlas_t( 'Sites, lojas online e automação para PME, feitos por quem constrói. Analise o seu site grátis ou marque uma primeira conversa.', 'Websites, online stores and automation for small businesses, built by the people you talk to. Analyse your website for free or book a first conversation.' );
    }
    if ( is_post_type_archive( 'atlas_project' ) ) {
        return atlas_t( 'Casos e projetos da Atlas Invencível: sites, lojas online, apps e automação, para clientes e nos nossos próprios negócios.', 'Cases and projects by Atlas Invencível: websites, online stores, apps and automation, for clients and in our own businesses.' );
    }
    if ( is_home() || is_page_template( 'page-blog.php' ) ) {
        return atlas_t( 'Guias práticos, diário de construção e notas sobre IA e automação para pequenas empresas.', 'Practical guides, a build diary and notes on AI and automation for small businesses.' );
    }
    if ( is_category() ) {
        /* translators: %s: nome da categoria */
        return sprintf( atlas_t( 'Artigos da Atlas Invencível sobre %s.', 'Articles by Atlas Invencível on %s.' ), mb_strtolower( single_cat_title( '', false ) ) );
    }
    if ( function_exists( 'atlas_is_contact_page' ) && atlas_is_contact_page() ) {
        return atlas_t( 'Marque uma primeira conversa de 30 minutos ou envie uma mensagem. Respondemos em 24 horas.', 'Book a 30-minute first conversation or send a message. We reply within 24 hours.' );
    }
    if ( is_singular() ) {
        $post = get_queried_object();
        if ( $post && in_array( $post->post_name, array( 'privacy-policy', 'privacy-policy-2' ), true ) ) {
            return atlas_t( 'Que dados pessoais o site atlasinvencivel.pt recolhe, para quê e durante quanto tempo.', 'Which personal data the website atlasinvencivel.pt collects, what for and for how long.' );
        }
        if ( $post && in_array( $post->post_name, array( 'terms-and-conditions', 'terms-and-conditions-2' ), true ) ) {
            return atlas_t( 'Termos de utilização do site atlasinvencivel.pt, da análise gratuita e da marcação de conversas.', 'Terms of use for the website atlasinvencivel.pt, the free analysis and conversation booking.' );
        }
        if ( is_singular( 'atlas_project' ) && function_exists( 'atlas_case_current' ) ) {
            $case = atlas_case_current();
            if ( $case && ! empty( $case['lead'] ) ) {
                return atlas_seo_trim( $case['lead'] );
            }
        }
        if ( $post && has_excerpt( $post ) ) {
            return atlas_seo_trim( get_the_excerpt( $post ) );
        }
        if ( $post ) {
            return atlas_seo_trim( $post->post_content );
        }
    }
    return '';
}

/**
 * Imagem de partilha da página atual.
 */
function atlas_seo_image() {
    $base = ATLAS_THEME_URI . '/assets/images';
    if ( is_singular( 'atlas_project' ) && function_exists( 'atlas_case_current' ) ) {
        $case = atlas_case_current();
        if ( $case && ! empty( $case['cover'] ) ) {
            return $base . '/cases/' . $case['cover'];
        }
    }
    return $base . '/share.jpg';
}

$atlas_seo_desc = function ( $desc ) {
    return $desc ? $desc : atlas_seo_description();
};
add_filter( 'wpseo_metadesc', $atlas_seo_desc );
add_filter( 'wpseo_opengraph_desc', $atlas_seo_desc );
add_filter( 'wpseo_twitter_description', $atlas_seo_desc );

add_action(
    'wpseo_add_opengraph_images',
    function ( $images ) {
        if ( is_object( $images ) && method_exists( $images, 'has_images' ) && ! $images->has_images() ) {
            $images->add_image( atlas_seo_image() );
        }
    }
);
add_filter(
    'wpseo_twitter_image',
    function ( $img ) {
        return $img ? $img : atlas_seo_image();
    }
);

// Títulos: página inicial na língua certa e arquivo de projetos com nome próprio.
$atlas_seo_title = function ( $title ) {
    if ( is_front_page() ) {
        return atlas_t( 'Atlas Invencível — sites, lojas online e automação para PME', 'Atlas Invencível — websites, online stores and automation for small businesses' );
    }
    if ( is_post_type_archive( 'atlas_project' ) ) {
        return atlas_t( 'Trabalho — Atlas Invencível', 'Work — Atlas Invencível' );
    }
    return $title;
};
add_filter( 'wpseo_title', $atlas_seo_title );
add_filter( 'wpseo_opengraph_title', $atlas_seo_title );
add_filter( 'wpseo_twitter_title', $atlas_seo_title );

add_filter(
    'get_the_archive_title',
    function ( $title ) {
        return is_post_type_archive( 'atlas_project' ) ? atlas_t( 'Trabalho', 'Work' ) : $title;
    }
);

// A página inicial em inglês entra no mapa do site.
add_filter(
    'wpseo_sitemap_page_content',
    function ( $xml ) {
        return $xml . '<url><loc>' . esc_url( home_url( '/en/' ) ) . '</loc></url>';
    }
);
