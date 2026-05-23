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
        [ 'key' => 'field_hero_headline',     'label' => 'Headline principal',             'name' => 'hero_headline',     'type' => 'text', 'default_value' => 'Hacemos crecer tu negocio, en serio.' ],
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
// PORTAFOLIO — Hero de la página
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_portafolio_page',
    'title'  => 'Página — Portafolio',
    'fields' => [
        [ 'key' => 'field_port_hero_title',    'label' => 'Título (primera línea)',              'name' => 'port_hero_title',    'type' => 'text',     'default_value' => 'Proyectos que' ],
        [ 'key' => 'field_port_hero_title_em', 'label' => 'Título (cursiva, segunda línea)',     'name' => 'port_hero_title_em', 'type' => 'text',     'default_value' => 'hablan por sí solos' ],
        [ 'key' => 'field_port_hero_subtitle', 'label' => 'Subtítulo del hero',                  'name' => 'port_hero_subtitle', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Cada proyecto es una historia de crecimiento. Aquí te mostramos los resultados que hemos logrado con nuestros clientes.' ],
        [ 'key' => 'field_port_hero_label',    'label' => 'Label pequeño (encima del título)',   'name' => 'port_hero_label',    'type' => 'text',     'default_value' => 'Nuestro trabajo' ],
    ],
    'location' => [
        [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-portafolio.php' ] ],
    ],
    'menu_order' => 0,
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

// ============================================
// PÁGINA — MARKETING DIGITAL
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_marketing_page',
    'title'  => 'Página — Marketing Digital',
    'fields' => [
        // Hero
        [ 'key' => 'field_mkt_hero_title',    'label' => 'Título (primera línea)',  'name' => 'mkt_hero_title',    'type' => 'text',     'default_value' => 'Marketing Digital' ],
        [ 'key' => 'field_mkt_hero_title_em', 'label' => 'Título (cursiva, segunda línea)', 'name' => 'mkt_hero_title_em', 'type' => 'text', 'default_value' => 'que genera resultados' ],
        [ 'key' => 'field_mkt_hero_subtitle', 'label' => 'Subtítulo del hero',      'name' => 'mkt_hero_subtitle', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Planes mensuales de marketing adaptados al tamaño y objetivos de tu negocio. Sin contratos eternos, sin promesas vacías.' ],
        // Qué incluye
        [
            'key' => 'field_mkt_features', 'label' => 'Qué incluye el servicio (tarjetas)', 'name' => 'mkt_features',
            'type' => 'repeater', 'layout' => 'block', 'min' => 0, 'max' => 6,
            'button_label' => 'Agregar característica',
            'sub_fields' => [
                [ 'key' => 'field_mkt_feat_title', 'label' => 'Título',       'name' => 'title', 'type' => 'text' ],
                [ 'key' => 'field_mkt_feat_desc',  'label' => 'Descripción',  'name' => 'desc',  'type' => 'textarea', 'rows' => 2 ],
            ],
        ],
        // Proceso
        [
            'key' => 'field_mkt_steps', 'label' => 'Pasos del proceso', 'name' => 'mkt_steps',
            'type' => 'repeater', 'layout' => 'table', 'min' => 0, 'max' => 6,
            'button_label' => 'Agregar paso',
            'sub_fields' => [
                [ 'key' => 'field_mkt_step_title', 'label' => 'Nombre del paso', 'name' => 'title', 'type' => 'text' ],
                [ 'key' => 'field_mkt_step_desc',  'label' => 'Descripción',     'name' => 'desc',  'type' => 'textarea', 'rows' => 2 ],
            ],
        ],
        // FAQ
        [
            'key' => 'field_mkt_faq', 'label' => 'Preguntas frecuentes', 'name' => 'mkt_faq',
            'type' => 'repeater', 'layout' => 'block', 'min' => 0,
            'button_label' => 'Agregar pregunta',
            'sub_fields' => [
                [ 'key' => 'field_mkt_faq_q', 'label' => 'Pregunta', 'name' => 'question', 'type' => 'text' ],
                [ 'key' => 'field_mkt_faq_a', 'label' => 'Respuesta', 'name' => 'answer',  'type' => 'textarea', 'rows' => 3 ],
            ],
        ],
    ],
    'location' => [
        [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-marketing.php' ] ],
    ],
    'menu_order' => 0,
] );

// ============================================
// PÁGINA — DESARROLLO WEB
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_desarrollo_page',
    'title'  => 'Página — Desarrollo Web',
    'fields' => [
        // Hero
        [ 'key' => 'field_dev_hero_title',    'label' => 'Título (primera línea)',  'name' => 'dev_hero_title',    'type' => 'text',     'default_value' => 'Desarrollo Web' ],
        [ 'key' => 'field_dev_hero_title_em', 'label' => 'Título (cursiva, segunda línea)', 'name' => 'dev_hero_title_em', 'type' => 'text', 'default_value' => 'que convierte visitas' ],
        [ 'key' => 'field_dev_hero_subtitle', 'label' => 'Subtítulo del hero',      'name' => 'dev_hero_subtitle', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Sitios web rápidos, modernos y optimizados para convertir. Diseñamos y desarrollamos la presencia digital que tu negocio merece.' ],
        // Tipos de proyecto
        [
            'key' => 'field_dev_project_types', 'label' => 'Tipos de proyecto', 'name' => 'dev_project_types',
            'type' => 'repeater', 'layout' => 'block', 'min' => 0, 'max' => 8,
            'button_label' => 'Agregar tipo de proyecto',
            'sub_fields' => [
                [ 'key' => 'field_dev_pt_title',    'label' => 'Título',           'name' => 'title',    'type' => 'text' ],
                [ 'key' => 'field_dev_pt_tag',      'label' => 'Etiqueta (badge)', 'name' => 'tag',      'type' => 'text' ],
                [ 'key' => 'field_dev_pt_desc',     'label' => 'Descripción',      'name' => 'desc',     'type' => 'textarea', 'rows' => 3 ],
                [ 'key' => 'field_dev_pt_features', 'label' => 'Características (una por línea)', 'name' => 'features', 'type' => 'textarea', 'rows' => 5 ],
                [ 'key' => 'field_dev_pt_featured', 'label' => 'Destacar (fondo terracota)', 'name' => 'featured', 'type' => 'true_false', 'ui' => 1 ],
                [ 'key' => 'field_dev_pt_slug',     'label' => 'Slug (para URL de contacto, sin espacios)', 'name' => 'slug', 'type' => 'text' ],
            ],
        ],
        // Proceso
        [
            'key' => 'field_dev_steps', 'label' => 'Pasos del proceso', 'name' => 'dev_steps',
            'type' => 'repeater', 'layout' => 'table', 'min' => 0, 'max' => 6,
            'button_label' => 'Agregar paso',
            'sub_fields' => [
                [ 'key' => 'field_dev_step_title', 'label' => 'Nombre del paso', 'name' => 'title', 'type' => 'text' ],
                [ 'key' => 'field_dev_step_desc',  'label' => 'Descripción',     'name' => 'desc',  'type' => 'textarea', 'rows' => 2 ],
            ],
        ],
        // FAQ
        [
            'key' => 'field_dev_faq', 'label' => 'Preguntas frecuentes', 'name' => 'dev_faq',
            'type' => 'repeater', 'layout' => 'block', 'min' => 0,
            'button_label' => 'Agregar pregunta',
            'sub_fields' => [
                [ 'key' => 'field_dev_faq_q', 'label' => 'Pregunta', 'name' => 'question', 'type' => 'text' ],
                [ 'key' => 'field_dev_faq_a', 'label' => 'Respuesta', 'name' => 'answer',  'type' => 'textarea', 'rows' => 3 ],
            ],
        ],
    ],
    'location' => [
        [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-desarrollo-web.php' ] ],
    ],
    'menu_order' => 0,
] );

// ============================================
// PÁGINA — NOSOTROS
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_nosotros_page',
    'title'  => 'Página — Nosotros',
    'fields' => [
        // Hero
        [ 'key' => 'field_nos_hero_title',    'label' => 'Título (primera línea)',  'name' => 'nos_hero_title',    'type' => 'text',     'default_value' => 'Emprendedores que' ],
        [ 'key' => 'field_nos_hero_title_em', 'label' => 'Título (cursiva, segunda línea)', 'name' => 'nos_hero_title_em', 'type' => 'text', 'default_value' => 'sienten cada proyecto' ],
        [ 'key' => 'field_nos_hero_subtitle', 'label' => 'Subtítulo del hero',      'name' => 'nos_hero_subtitle', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'Somos un equipo colombiano que nació con una convicción: cada negocio merece una agencia que se comprometa de verdad, que celebre sus logros y que nunca deje de empujar.' ],
        // Historia
        [ 'key' => 'field_nos_story_title', 'label' => 'Historia — Título',      'name' => 'nos_story_title', 'type' => 'text',     'default_value' => 'Nacimos del inconformismo' ],
        [ 'key' => 'field_nos_story_p1',    'label' => 'Historia — Párrafo 1',   'name' => 'nos_story_p1',    'type' => 'textarea', 'rows' => 4, 'default_value' => 'Somos un grupo de emprendedores colombianos que en algún momento estuvimos del otro lado: contratando agencias que desaparecían después de cobrar, recibiendo informes llenos de números bonitos pero sin resultados reales, y sintiendo que nuestro negocio era solo un número más en una cartera enorme.' ],
        [ 'key' => 'field_nos_story_p2',    'label' => 'Historia — Párrafo 2',   'name' => 'nos_story_p2',    'type' => 'textarea', 'rows' => 2, 'default_value' => 'Esa experiencia nos marcó. Y fue exactamente lo que nos motivó a construir algo diferente.' ],
        [ 'key' => 'field_nos_story_p3',    'label' => 'Historia — Párrafo 3',   'name' => 'nos_story_p3',    'type' => 'textarea', 'rows' => 4, 'default_value' => 'Miau Marketing nació con una promesa simple: tratar cada proyecto como si fuera nuestro. Porque entendemos lo que está en juego. Entendemos el esfuerzo detrás de cada peso invertido. Y sobre todo, entendemos lo que se siente cuando algo funciona de verdad.' ],
        [ 'key' => 'field_nos_story_quote', 'label' => 'Historia — Cita destacada', 'name' => 'nos_story_quote', 'type' => 'text', 'default_value' => '"Cuando tu negocio crece, nosotros lo sentimos como propio. Ese es nuestro combustible."' ],
        // Manifiesto
        [ 'key' => 'field_nos_manifesto',   'label' => 'Texto del manifiesto (frase grande)', 'name' => 'nos_manifesto', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'No somos una agencia que te vende humo. Somos personas reales que trabajan con honestidad total y que sienten en la piel cada acierto de sus clientes.' ],
        // Compromisos
        [
            'key' => 'field_nos_commitments', 'label' => 'Compromisos (tarjetas)', 'name' => 'nos_commitments',
            'type' => 'repeater', 'layout' => 'block', 'min' => 0, 'max' => 8,
            'button_label' => 'Agregar compromiso',
            'sub_fields' => [
                [ 'key' => 'field_nos_com_title', 'label' => 'Título',       'name' => 'title', 'type' => 'text' ],
                [ 'key' => 'field_nos_com_desc',  'label' => 'Descripción',  'name' => 'desc',  'type' => 'textarea', 'rows' => 3 ],
            ],
        ],
    ],
    'location' => [
        [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-nosotros.php' ] ],
    ],
    'menu_order' => 0,
] );

// ============================================
// PÁGINA — CONTACTO
// ============================================
acf_add_local_field_group( [
    'key'    => 'group_contacto_page',
    'title'  => 'Página — Contacto',
    'fields' => [
        // Hero
        [ 'key' => 'field_con_hero_title',    'label' => 'Título (primera línea)',  'name' => 'con_hero_title',    'type' => 'text',     'default_value' => 'Cuéntanos sobre' ],
        [ 'key' => 'field_con_hero_title_em', 'label' => 'Título (cursiva, segunda línea)', 'name' => 'con_hero_title_em', 'type' => 'text', 'default_value' => 'tu proyecto' ],
        [ 'key' => 'field_con_hero_subtitle', 'label' => 'Subtítulo del hero',      'name' => 'con_hero_subtitle', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Sin tecnicismos ni compromisos. Solo una conversación honesta sobre cómo podemos ayudarte a crecer.' ],
        // Formulario
        [ 'key' => 'field_con_form_title', 'label' => 'Formulario — Título',       'name' => 'con_form_title', 'type' => 'text',     'default_value' => 'Envíanos un mensaje' ],
        [ 'key' => 'field_con_form_desc',  'label' => 'Formulario — Descripción',  'name' => 'con_form_desc',  'type' => 'text',     'default_value' => 'Te respondemos en menos de 24 horas.' ],
        // Trust badges
        [ 'key' => 'field_con_trust_1', 'label' => 'Garantía 1', 'name' => 'con_trust_1', 'type' => 'text', 'default_value' => 'Respuesta en menos de 24 horas' ],
        [ 'key' => 'field_con_trust_2', 'label' => 'Garantía 2', 'name' => 'con_trust_2', 'type' => 'text', 'default_value' => 'Primera consulta sin costo' ],
        [ 'key' => 'field_con_trust_3', 'label' => 'Garantía 3', 'name' => 'con_trust_3', 'type' => 'text', 'default_value' => 'Sin contratos de permanencia' ],
    ],
    'location' => [
        [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-contacto.php' ] ],
    ],
    'menu_order' => 0,
] );
