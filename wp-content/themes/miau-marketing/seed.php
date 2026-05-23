<?php
/**
 * Seed script — contenido de demo para MiauMarketing
 * Uso: docker compose exec wordpress php /var/www/html/wp-content/themes/miau-marketing/seed.php
 */

function seed_log( $msg ) { echo $msg . PHP_EOL; }

// Bootstrap WordPress
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/';
require_once '/var/www/html/wp-load.php';

// ── Helpers ─────────────────────────────────────────────────────────────────

function seed_acf( $post_id, $field_name, $field_key, $value ) {
    update_post_meta( $post_id, $field_name, $value );
    update_post_meta( $post_id, '_' . $field_name, $field_key );
}

function seed_page( $title, $template = '' ) {
    $existing = get_page_by_title( $title, OBJECT, 'page' );
    if ( $existing ) return $existing->ID;

    $id = wp_insert_post([
        'post_title'    => $title,
        'post_status'   => 'publish',
        'post_type'     => 'page',
        'page_template' => $template,
    ]);
    seed_log( "  + Página creada: $title (ID $id)" );
    return $id;
}

// ════════════════════════════════════════════════════════════
// 1. PÁGINAS
// ════════════════════════════════════════════════════════════
seed_log( '' );
seed_log( 'MiauMarketing — cargando contenido de demo...' );
seed_log( '─────────────────────────────────────────────' );
seed_log( '' );
seed_log( 'Creando páginas...' );

$id_inicio     = seed_page( 'Inicio' );
$id_portafolio = seed_page( 'Portafolio',       'templates/page-portafolio.php' );
$id_nosotros   = seed_page( 'Nosotros',          'templates/page-nosotros.php' );
$id_contacto   = seed_page( 'Contacto',          'templates/page-contacto.php' );
$id_marketing  = seed_page( 'Marketing Digital', 'templates/page-marketing.php' );
$id_desarrollo = seed_page( 'Desarrollo Web',    'templates/page-desarrollo-web.php' );

// ════════════════════════════════════════════════════════════
// 2. PÁGINA FRONTAL
// ════════════════════════════════════════════════════════════
seed_log( '' );
seed_log( 'Configurando página frontal...' );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $id_inicio );
update_option( 'page_for_posts', 0 );
seed_log( "  Portada -> Inicio (ID $id_inicio)" );

// ════════════════════════════════════════════════════════════
// 3. CONFIGURACIÓN GLOBAL
// ════════════════════════════════════════════════════════════
seed_log( '' );
seed_log( 'Configuración global del sitio...' );

$id_settings = seed_page( 'Configuracion Global', 'templates/template-settings.php' );

seed_acf( $id_settings, 'site_whatsapp',  'field_site_whatsapp',  '573001234567' );
seed_acf( $id_settings, 'site_email',     'field_site_email',     'hola@miaumarketing.com' );
seed_acf( $id_settings, 'site_instagram', 'field_site_instagram', '@miaumarketing' );
seed_acf( $id_settings, 'site_linkedin',  'field_site_linkedin',  'https://linkedin.com/company/miaumarketing' );
seed_acf( $id_settings, 'site_address',   'field_site_address',   'Bogota, Colombia' );
seed_acf( $id_settings, 'site_cta_text',  'field_site_cta_text',  'Hablemos de tu proyecto' );
seed_acf( $id_settings, 'site_cta_msg',   'field_site_cta_msg',   'Hola MiauMarketing, quiero informacion sobre sus servicios.' );
seed_log( '  WhatsApp, email y redes configurados' );

// ════════════════════════════════════════════════════════════
// 4. HOME — Hero
// ════════════════════════════════════════════════════════════
seed_log( '' );
seed_log( 'Hero...' );

seed_acf( $id_inicio, 'hero_tagline',       'field_hero_tagline',      'Agencia de marketing digital' );
seed_acf( $id_inicio, 'hero_headline',      'field_hero_headline',     'Hacemos crecer tu negocio, en serio.' );
seed_acf( $id_inicio, 'hero_subtext',       'field_hero_subtext',      'Estrategia, creatividad y datos al servicio de tu marca. Convertimos tu presencia digital en resultados reales.' );
seed_acf( $id_inicio, 'hero_cta_primary',   'field_hero_cta_primary',  'Conoce nuestros planes' );
seed_acf( $id_inicio, 'hero_cta_url',       'field_hero_cta_url',      home_url('/marketing-digital') );
seed_acf( $id_inicio, 'hero_cta_secondary', 'field_hero_cta_secondary','Ver portafolio' );
seed_acf( $id_inicio, 'hero_cta_url_2',     'field_hero_cta_url_2',    home_url('/portafolio') );
seed_log( '  Tagline, headline, subtexto y CTAs' );

// ════════════════════════════════════════════════════════════
// 5. HOME — Stats
// ════════════════════════════════════════════════════════════
seed_log( '' );
seed_log( 'Stats...' );

$stats = [
    [ 'number' => '120', 'suffix' => '+', 'label' => 'Proyectos entregados' ],
    [ 'number' => '98',  'suffix' => '%', 'label' => 'Clientes satisfechos' ],
    [ 'number' => '5',   'suffix' => '',  'label' => 'Anos de experiencia'   ],
    [ 'number' => '40',  'suffix' => '+', 'label' => 'Marcas acompanadas'    ],
];
update_post_meta( $id_inicio, 'stats', $stats );
update_post_meta( $id_inicio, '_stats', 'field_stats' );
seed_log( '  4 estadisticas de impacto' );

// ════════════════════════════════════════════════════════════
// 6. HOME — CTA Final
// ════════════════════════════════════════════════════════════
seed_log( '' );
seed_log( 'CTA Final...' );

seed_acf( $id_inicio, 'cta_headline', 'field_cta_headline', '¿Listo para crecer?' );
seed_acf( $id_inicio, 'cta_subtext',  'field_cta_subtext',  'Cuentanos tu proyecto y en menos de 24 horas te respondemos con una propuesta personalizada.' );
seed_acf( $id_inicio, 'cta_btn',      'field_cta_btn',      'Hablemos hoy' );
seed_acf( $id_inicio, 'cta_btn_url',  'field_cta_btn_url',  home_url('/contacto') );
seed_log( '  Headline, subtexto y boton' );

// ════════════════════════════════════════════════════════════
// 7. PORTAFOLIO — Proyectos
// ════════════════════════════════════════════════════════════
seed_log( '' );
seed_log( 'Proyectos de portafolio...' );

$proyectos = [
    [
        'title'     => 'Rebrand y estrategia digital - Cafe Nomada',
        'client'    => 'Cafe Nomada',
        'year'      => '2024',
        'challenge' => '<p>Cafe Nomada tenia una identidad visual desactualizada y nula presencia en redes sociales. Sus ventas online eran practicamente inexistentes.</p>',
        'solution'  => '<p>Rediseñamos su identidad de marca, creamos una estrategia de contenido para Instagram y TikTok, y lanzamos una tienda online optimizada para conversion.</p>',
        'results'   => [
            [ 'metric' => '+340%', 'label' => 'Ventas online en 3 meses' ],
            [ 'metric' => '12K',   'label' => 'Nuevos seguidores en Instagram' ],
            [ 'metric' => '+28%',  'label' => 'Trafico al local fisico' ],
        ],
        'featured'  => 1,
    ],
    [
        'title'     => 'Campana Google Ads - Clinica Sana Vida',
        'client'    => 'Clinica Sana Vida',
        'year'      => '2024',
        'challenge' => '<p>La clinica tenia un alto costo por paciente adquirido y sus campanas de Google Ads no estaban segmentadas correctamente.</p>',
        'solution'  => '<p>Reestructuramos toda la cuenta de Google Ads, implementamos seguimiento de conversiones y creamos landing pages especificas para cada servicio.</p>',
        'results'   => [
            [ 'metric' => '-52%', 'label' => 'Costo por adquisicion' ],
            [ 'metric' => '+89%', 'label' => 'Tasa de conversion' ],
            [ 'metric' => '3.2x', 'label' => 'Retorno sobre inversion' ],
        ],
        'featured'  => 1,
    ],
    [
        'title'     => 'Tienda WooCommerce - Moda Raiz',
        'client'    => 'Moda Raiz',
        'year'      => '2023',
        'challenge' => '<p>Marca de ropa artesanal que vendia unicamente en ferias locales. Necesitaban llevar su tienda al mundo digital sin perder la esencia artesanal.</p>',
        'solution'  => '<p>Desarrollamos una tienda WooCommerce con diseno a medida, integramos pasarela de pagos y configuramos envios nacionales e internacionales.</p>',
        'results'   => [
            [ 'metric' => '180+', 'label' => 'Pedidos en el primer mes' ],
            [ 'metric' => '14',   'label' => 'Paises con ventas' ],
            [ 'metric' => '+210%','label' => 'Ingresos vs ano anterior' ],
        ],
        'featured'  => 0,
    ],
];

foreach ( $proyectos as $p ) {
    $existing = get_page_by_title( $p['title'], OBJECT, 'portfolio' );
    if ( $existing ) {
        seed_log( "  -> Ya existe: {$p['title']}" );
        continue;
    }

    $pid = wp_insert_post([
        'post_title'  => $p['title'],
        'post_status' => 'publish',
        'post_type'   => 'portfolio',
    ]);

    seed_acf( $pid, 'port_client',    'field_port_client',    $p['client'] );
    seed_acf( $pid, 'port_year',      'field_port_year',      $p['year'] );
    seed_acf( $pid, 'port_challenge', 'field_port_challenge', $p['challenge'] );
    seed_acf( $pid, 'port_solution',  'field_port_solution',  $p['solution'] );
    seed_acf( $pid, 'port_featured',  'field_port_featured',  $p['featured'] );
    update_post_meta( $pid, 'port_results',  $p['results'] );
    update_post_meta( $pid, '_port_results', 'field_port_results' );

    seed_log( "  + {$p['title']} (ID $pid)" );
}

// ════════════════════════════════════════════════════════════
// 8. MENU DE NAVEGACION
// ════════════════════════════════════════════════════════════
seed_log( '' );
seed_log( 'Menu de navegacion...' );

if ( ! wp_get_nav_menu_object( 'Menu principal' ) ) {
    $menu_id = wp_create_nav_menu( 'Menu principal' );

    $items = [
        [ 'Inicio',           $id_inicio ],
        [ 'Marketing Digital',$id_marketing ],
        [ 'Desarrollo Web',   $id_desarrollo ],
        [ 'Portafolio',       $id_portafolio ],
        [ 'Nosotros',         $id_nosotros ],
        [ 'Contacto',         $id_contacto ],
    ];

    foreach ( $items as [ $label, $pid ] ) {
        wp_update_nav_menu_item( $menu_id, 0, [
            'menu-item-title'     => $label,
            'menu-item-object-id' => $pid,
            'menu-item-object'    => 'page',
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
        ]);
    }

    $locations = get_theme_mod( 'nav_menu_locations', [] );
    $locations['primary'] = $menu_id;
    set_theme_mod( 'nav_menu_locations', $locations );

    seed_log( '  Menu creado con ' . count($items) . ' elementos' );
} else {
    seed_log( '  -> Menu ya existe, sin cambios' );
}

// ════════════════════════════════════════════════════════════
seed_log( '' );
seed_log( '─────────────────────────────────────────────' );
seed_log( 'Contenido de demo cargado correctamente!' );
seed_log( '  Sitio:  ' . home_url('/') );
seed_log( '  Admin:  ' . admin_url() );
seed_log( '' );
