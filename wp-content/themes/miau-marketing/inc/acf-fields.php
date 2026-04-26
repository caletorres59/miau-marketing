<?php

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
    return;
}

// ============================================
// CONFIGURACIÓN GLOBAL DEL SITIO
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_site_settings',
    'title'  => 'Configuración Global',
    'fields' => [
        [ 'key' => 'field_site_whatsapp',  'label' => 'WhatsApp (ej: 573001234567)', 'name' => 'site_whatsapp',  'type' => 'text' ],
        [ 'key' => 'field_site_email',     'label' => 'Email de contacto',           'name' => 'site_email',     'type' => 'email' ],
        [ 'key' => 'field_site_instagram', 'label' => 'Instagram (@usuario)',         'name' => 'site_instagram', 'type' => 'text' ],
        [ 'key' => 'field_site_linkedin',  'label' => 'LinkedIn (URL completa)',      'name' => 'site_linkedin',  'type' => 'url' ],
        [ 'key' => 'field_site_address',   'label' => 'Dirección',                   'name' => 'site_address',   'type' => 'text' ],
        [ 'key' => 'field_site_cta_text',  'label' => 'CTA WhatsApp (texto botón)',  'name' => 'site_cta_text',  'type' => 'text', 'default_value' => 'Hablemos de tu proyecto' ],
        [ 'key' => 'field_site_cta_msg',   'label' => 'Mensaje predefinido WhatsApp','name' => 'site_cta_msg',   'type' => 'text', 'default_value' => 'Hola MiauMarketing, quiero información sobre sus servicios.' ],
    ],
    'location' => [
        [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/template-settings.php' ] ],
    ],
    'menu_order' => 0,
] );

// ============================================
// HOME — Hero
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_home_hero',
    'title'  => 'Hero — Inicio',
    'fields' => [
        [ 'key' => 'field_hero_tagline',      'label' => 'Tagline (texto pequeño arriba)', 'name' => 'hero_tagline',      'type' => 'text', 'default_value' => 'Agencia de marketing digital' ],
        [ 'key' => 'field_hero_headline',     'label' => 'Headline principal',             'name' => 'hero_headline',     'type' => 'text', 'default_value' => 'Hacemos crecer tu negocio. En serio.' ],
        [ 'key' => 'field_hero_subtext',      'label' => 'Subtexto',                       'name' => 'hero_subtext',      'type' => 'textarea', 'rows' => 2 ],
        [ 'key' => 'field_hero_cta_primary',  'label' => 'CTA primario (texto)',           'name' => 'hero_cta_primary',  'type' => 'text', 'default_value' => 'Conoce nuestros planes' ],
        [ 'key' => 'field_hero_cta_url',      'label' => 'CTA primario (URL)',             'name' => 'hero_cta_url',      'type' => 'url' ],
        [ 'key' => 'field_hero_cta_secondary','label' => 'CTA secundario (texto)',         'name' => 'hero_cta_secondary','type' => 'text', 'default_value' => 'Ver portafolio' ],
        [ 'key' => 'field_hero_cta_url_2',    'label' => 'CTA secundario (URL)',           'name' => 'hero_cta_url_2',    'type' => 'url' ],
        [ 'key' => 'field_hero_image',        'label' => 'Imagen de fondo (opcional)',     'name' => 'hero_image',        'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium' ],
    ],
    'location' => [
        [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ],
    ],
    'menu_order' => 0,
] );

// ============================================
// HOME — Stats / Contador de impacto
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_home_stats',
    'title'  => 'Stats — Contador de impacto',
    'fields' => [
        [
            'key'        => 'field_stats',
            'label'      => 'Estadísticas',
            'name'       => 'stats',
            'type'       => 'repeater',
            'min'        => 1,
            'max'        => 6,
            'layout'     => 'table',
            'sub_fields' => [
                [ 'key' => 'field_stat_number', 'label' => 'Número', 'name' => 'number', 'type' => 'text' ],
                [ 'key' => 'field_stat_suffix', 'label' => 'Sufijo (ej: +, %)', 'name' => 'suffix', 'type' => 'text' ],
                [ 'key' => 'field_stat_label',  'label' => 'Etiqueta', 'name' => 'label', 'type' => 'text' ],
            ],
        ],
    ],
    'location' => [
        [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ],
    ],
    'menu_order' => 1,
] );

// ============================================
// HOME — Clientes (logos marquee)
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_home_clients',
    'title'  => 'Clientes — Logos',
    'fields' => [
        [
            'key'        => 'field_client_logos',
            'label'      => 'Logos de clientes',
            'name'       => 'client_logos',
            'type'       => 'repeater',
            'layout'     => 'table',
            'sub_fields' => [
                [ 'key' => 'field_client_logo', 'label' => 'Logo', 'name' => 'logo', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'thumbnail' ],
                [ 'key' => 'field_client_name', 'label' => 'Nombre', 'name' => 'name', 'type' => 'text' ],
                [ 'key' => 'field_client_url',  'label' => 'URL (opcional)', 'name' => 'url', 'type' => 'url' ],
            ],
        ],
    ],
    'location' => [
        [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ],
    ],
    'menu_order' => 2,
] );

// ============================================
// HOME — Testimonios
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_home_testimonials',
    'title'  => 'Testimonios',
    'fields' => [
        [
            'key'        => 'field_testimonials',
            'label'      => 'Testimonios',
            'name'       => 'testimonials',
            'type'       => 'repeater',
            'min'        => 1,
            'max'        => 8,
            'layout'     => 'block',
            'sub_fields' => [
                [ 'key' => 'field_testi_photo',   'label' => 'Foto',    'name' => 'photo',   'type' => 'image', 'return_format' => 'array', 'preview_size' => 'thumbnail' ],
                [ 'key' => 'field_testi_name',    'label' => 'Nombre',  'name' => 'name',    'type' => 'text' ],
                [ 'key' => 'field_testi_company', 'label' => 'Empresa', 'name' => 'company', 'type' => 'text' ],
                [ 'key' => 'field_testi_role',    'label' => 'Cargo',   'name' => 'role',    'type' => 'text' ],
                [ 'key' => 'field_testi_review',  'label' => 'Reseña',  'name' => 'review',  'type' => 'textarea', 'rows' => 3 ],
                [
                    'key'           => 'field_testi_rating',
                    'label'         => 'Calificación',
                    'name'          => 'rating',
                    'type'          => 'select',
                    'choices'       => [ '5' => '5 estrellas', '4' => '4 estrellas', '3' => '3 estrellas' ],
                    'default_value' => '5',
                ],
            ],
        ],
    ],
    'location' => [
        [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ],
    ],
    'menu_order' => 3,
] );

// ============================================
// HOME — CTA Final
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_home_cta',
    'title'  => 'CTA Final — Inicio',
    'fields' => [
        [ 'key' => 'field_cta_headline', 'label' => 'Headline', 'name' => 'cta_headline', 'type' => 'text', 'default_value' => '¿Listo para crecer?' ],
        [ 'key' => 'field_cta_subtext',  'label' => 'Subtexto', 'name' => 'cta_subtext',  'type' => 'textarea', 'rows' => 2 ],
        [ 'key' => 'field_cta_btn',      'label' => 'Texto del botón', 'name' => 'cta_btn', 'type' => 'text', 'default_value' => 'Hablemos hoy' ],
        [ 'key' => 'field_cta_btn_url',  'label' => 'URL del botón',   'name' => 'cta_btn_url', 'type' => 'url' ],
    ],
    'location' => [
        [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ],
    ],
    'menu_order' => 4,
] );

// ============================================
// PORTAFOLIO — Campos del proyecto
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_portfolio',
    'title'  => 'Datos del Proyecto',
    'fields' => [
        [ 'key' => 'field_port_client',      'label' => 'Nombre del cliente',   'name' => 'port_client',    'type' => 'text' ],
        [ 'key' => 'field_port_year',        'label' => 'Año',                  'name' => 'port_year',      'type' => 'text' ],
        [ 'key' => 'field_port_url',         'label' => 'URL del proyecto (si aplica)', 'name' => 'port_url', 'type' => 'url' ],
        [ 'key' => 'field_port_challenge',   'label' => 'El reto',              'name' => 'port_challenge', 'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0 ],
        [ 'key' => 'field_port_solution',    'label' => 'La solución',          'name' => 'port_solution',  'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0 ],
        [
            'key'        => 'field_port_results',
            'label'      => 'Resultados',
            'name'       => 'port_results',
            'type'       => 'repeater',
            'layout'     => 'table',
            'sub_fields' => [
                [ 'key' => 'field_port_result_metric', 'label' => 'Métrica (ej: +40%)', 'name' => 'metric', 'type' => 'text' ],
                [ 'key' => 'field_port_result_label',  'label' => 'Etiqueta',            'name' => 'label',  'type' => 'text' ],
            ],
        ],
        [
            'key'           => 'field_port_gallery',
            'label'         => 'Galería del proyecto',
            'name'          => 'port_gallery',
            'type'          => 'gallery',
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'insert'        => 'append',
        ],
        [
            'key'     => 'field_port_featured',
            'label'   => 'Destacar en Home',
            'name'    => 'port_featured',
            'type'    => 'true_false',
            'ui'      => 1,
            'default_value' => 0,
        ],
    ],
    'location' => [
        [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'portfolio' ] ],
    ],
    'menu_order' => 0,
] );

// ============================================
// NOSOTROS — Equipo
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_team',
    'title'  => 'Equipo',
    'fields' => [
        [
            'key'        => 'field_team_members',
            'label'      => 'Miembros del equipo',
            'name'       => 'team_members',
            'type'       => 'repeater',
            'layout'     => 'block',
            'sub_fields' => [
                [ 'key' => 'field_team_photo',    'label' => 'Foto',     'name' => 'photo',    'type' => 'image', 'return_format' => 'array', 'preview_size' => 'thumbnail' ],
                [ 'key' => 'field_team_name',     'label' => 'Nombre',   'name' => 'name',     'type' => 'text' ],
                [ 'key' => 'field_team_role',     'label' => 'Cargo',    'name' => 'role',     'type' => 'text' ],
                [ 'key' => 'field_team_linkedin', 'label' => 'LinkedIn', 'name' => 'linkedin', 'type' => 'url' ],
                [ 'key' => 'field_team_bio',      'label' => 'Bio corta','name' => 'bio',      'type' => 'textarea', 'rows' => 2 ],
            ],
        ],
    ],
    'location' => [
        [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-nosotros.php' ] ],
    ],
    'menu_order' => 0,
] );

// ============================================
// SERVICIOS — Planes de precios
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_pricing',
    'title'  => 'Planes y Precios',
    'fields' => [
        [
            'key'        => 'field_pricing_plans',
            'label'      => 'Planes',
            'name'       => 'pricing_plans',
            'type'       => 'repeater',
            'min'        => 1,
            'max'        => 4,
            'layout'     => 'block',
            'sub_fields' => [
                [ 'key' => 'field_plan_name',      'label' => 'Nombre del plan', 'name' => 'name',      'type' => 'text' ],
                [ 'key' => 'field_plan_price',     'label' => 'Precio',          'name' => 'price',     'type' => 'text' ],
                [ 'key' => 'field_plan_period',    'label' => 'Periodo (ej: /mes)', 'name' => 'period', 'type' => 'text', 'default_value' => '/mes' ],
                [ 'key' => 'field_plan_desc',      'label' => 'Descripción corta', 'name' => 'desc',   'type' => 'textarea', 'rows' => 2 ],
                [ 'key' => 'field_plan_features',  'label' => 'Características (una por línea)', 'name' => 'features', 'type' => 'textarea', 'rows' => 6 ],
                [ 'key' => 'field_plan_cta',       'label' => 'Texto del CTA',   'name' => 'cta',       'type' => 'text', 'default_value' => 'Empezar ahora' ],
                [ 'key' => 'field_plan_cta_url',   'label' => 'URL del CTA',     'name' => 'cta_url',   'type' => 'url' ],
                [ 'key' => 'field_plan_featured',  'label' => 'Plan destacado',  'name' => 'featured',  'type' => 'true_false', 'ui' => 1 ],
            ],
        ],
    ],
    'location' => [
        [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-marketing.php' ] ],
        [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-desarrollo.php' ] ],
    ],
    'menu_order' => 0,
] );
