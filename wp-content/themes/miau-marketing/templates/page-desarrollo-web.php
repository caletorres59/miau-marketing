<?php
/**
 * Template Name: Desarrollo Web
 */
get_header();

$plans = get_field( 'pricing_plans' );

// Hero
$hero_title    = get_field( 'dev_hero_title' )    ?: 'Desarrollo Web';
$hero_title_em = get_field( 'dev_hero_title_em' ) ?: 'que convierte visitas';
$hero_subtitle = get_field( 'dev_hero_subtitle' ) ?: 'Sitios web rápidos, modernos y optimizados para convertir. Diseñamos y desarrollamos la presencia digital que tu negocio merece.';

// Iconos para tipos de proyecto (mapeados por índice)
$type_icons = [
    '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
    '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>',
    '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>',
    '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
    '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 4v6h-6"/><path d="M1 20v-6h6"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg>',
    '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
];

// Tipos de proyecto
$acf_types = get_field( 'dev_project_types' );
$types = ! empty( $acf_types ) ? $acf_types : [
    [ 'title' => 'Landing Page',         'tag' => 'Más rápido',       'desc' => 'Una sola página diseñada para convertir. Ideal para campañas de publicidad, lanzamientos o captación de leads. Rápida de ejecutar, fácil de medir.',                                                                                                        'features' => "Diseño enfocado en conversión\nFormulario o CTA principal\nOptimizada para Google Ads / Meta Ads\nPixel de seguimiento instalado\nEntrega en 5–10 días hábiles",          'featured' => false, 'slug' => 'landing-page' ],
    [ 'title' => 'E-commerce',           'tag' => 'Vende 24/7',       'desc' => 'Tu tienda online completa. Catálogo de productos, carrito de compras, pasarela de pago y panel de administración para que gestiones todo sin depender de nadie.',                                                                                              'features' => "Catálogo y fichas de producto\nPasarela de pago integrada\nGestión de inventario y pedidos\nSEO para productos\nIntegración con redes sociales",                         'featured' => true,  'slug' => 'ecommerce' ],
    [ 'title' => 'Página Corporativa',   'tag' => 'Tu imagen online', 'desc' => 'El sitio institucional de tu empresa. Múltiples páginas, blog, portafolio y toda la información que tus clientes necesitan para confiar en ti antes de contactarte.',                                                                                          'features' => "Diseño multi-página\nBlog o sección de noticias\nFormulario de contacto\nSEO técnico completo\nPanel WordPress fácil de editar",                                          'featured' => false, 'slug' => 'corporativa' ],
    [ 'title' => 'Desarrollo a Medida',  'tag' => 'Sin límites',      'desc' => 'Para proyectos que necesitan algo que no existe todavía. Plataformas, portales, integraciones con APIs, sistemas a medida. Si lo puedes imaginar, lo construimos.',                                                                                            'features' => "Análisis y arquitectura del proyecto\nDesarrollo frontend y backend\nIntegraciones con APIs externas\nPanel de administración personalizado\nDocumentación y soporte post-lanzamiento", 'featured' => false, 'slug' => 'desarrollo-medida' ],
    [ 'title' => 'Reingeniería Web',     'tag' => 'Rescatamos tu sitio', 'desc' => 'Tu sitio ya existe pero está lento, desactualizado o no convierte. Lo analizamos, rediseñamos y reconstruimos sobre bases sólidas sin perder tu posicionamiento.',                                                                                      'features' => "Auditoría técnica y de diseño\nMigración de contenido existente\nMejora de velocidad y Core Web Vitals\nRediseño manteniendo el SEO acumulado\nActualización de plugins y seguridad",  'featured' => false, 'slug' => 'reingenieria' ],
    [ 'title' => 'Administración Mensual', 'tag' => 'Recurrente',     'desc' => 'Tu sitio en manos expertas mes a mes. Nos encargamos de las actualizaciones, backups, seguridad y pequeños cambios de contenido para que tú te concentres en tu negocio.',                                                                                 'features' => "Actualizaciones de WordPress y plugins\nBackups automáticos y monitoreo 24/7\nCambios de contenido (textos e imágenes)\nReporte mensual de rendimiento\nSoporte por WhatsApp en horario hábil", 'featured' => false, 'slug' => 'mantenimiento' ],
];

// Proceso
$acf_steps = get_field( 'dev_steps' );
$steps = ! empty( $acf_steps ) ? $acf_steps : [
    [ 'title' => 'Briefing',    'desc' => 'Entendemos tu negocio, objetivos, público y referencias. Sin esto, no empezamos.' ],
    [ 'title' => 'Diseño UI',   'desc' => 'Creamos mockups en Figma para que veas exactamente cómo lucirá tu sitio antes de escribir una sola línea de código.' ],
    [ 'title' => 'Desarrollo',  'desc' => 'Construimos el sitio con código limpio, rápido y escalable. Te mostramos avances en cada etapa.' ],
    [ 'title' => 'Lanzamiento', 'desc' => 'Revisión final, migración al hosting y capacitación para que administres tu sitio con autonomía.' ],
];

// FAQ
$acf_faq = get_field( 'dev_faq' );
$faqs = ! empty( $acf_faq ) ? $acf_faq : [
    [ 'question' => '¿Cuánto tarda en estar listo mi sitio?',              'answer' => 'Un sitio estándar tarda entre 3 y 6 semanas desde el briefing hasta el lanzamiento. Un e-commerce o proyecto más complejo puede llevar entre 6 y 10 semanas.' ],
    [ 'question' => '¿Voy a poder editar el contenido yo mismo?',          'answer' => 'Sí. Todos nuestros sitios se entregan en WordPress con panel de administración. Además te damos una capacitación para que puedas actualizar textos, imágenes y más sin depender de nosotros.' ],
    [ 'question' => '¿El diseño es único o usan plantillas?',              'answer' => 'Cada proyecto se diseña desde cero en Figma. No usamos plantillas. El resultado es un sitio que realmente refleja tu marca.' ],
    [ 'question' => '¿El hosting está incluido?',                          'answer' => 'No está incluido en el precio del proyecto, pero te asesoramos en la elección de hosting y podemos gestionarlo por ti si prefieres un plan de mantenimiento mensual.' ],
    [ 'question' => '¿Qué pasa si necesito cambios después del lanzamiento?', 'answer' => 'Incluimos una ronda de ajustes menores dentro de los 30 días post-lanzamiento. Para cambios más grandes o soporte continuo contamos con planes de mantenimiento mensual.' ],
];
?>

<main id="main-content" class="site-main service-page">

    <!-- Hero interno -->
    <section class="page-hero">
        <div class="container">
            <span class="label" data-animate><?php esc_html_e( 'Servicios', 'miau-marketing' ); ?></span>
            <h1 class="page-hero__title" data-animate data-delay="0.1">
                <?php echo esc_html( $hero_title ); ?><br>
                <em><?php echo esc_html( $hero_title_em ); ?></em>
            </h1>
            <p class="page-hero__subtitle" data-animate data-delay="0.2">
                <?php echo esc_html( $hero_subtitle ); ?>
            </p>
        </div>
    </section>

    <!-- Tipos de proyecto -->
    <section class="section project-types-section">
        <div class="container">
            <div class="section-header" data-animate>
                <span class="label"><?php esc_html_e( 'Lo que construimos', 'miau-marketing' ); ?></span>
                <h2 class="section-title"><?php esc_html_e( '¿Qué tipo de sitio necesitas?', 'miau-marketing' ); ?></h2>
            </div>
            <div class="project-types">
                <?php foreach ( $types as $i => $type ) :
                    $is_featured   = ! empty( $type['featured'] );
                    $type_features = array_filter( array_map( 'trim', explode( "\n", $type['features'] ?? '' ) ) );
                    $slug          = ! empty( $type['slug'] ) ? sanitize_title( $type['slug'] ) : sanitize_title( $type['title'] );
                    $icon          = $type_icons[ $i % count( $type_icons ) ];
                ?>
                <div class="project-type-card <?php echo $is_featured ? 'project-type-card--featured' : ''; ?>" data-animate>
                    <div class="project-type-card__header">
                        <span class="project-type-card__num"><?php echo esc_html( str_pad( $i + 1, 2, '0', STR_PAD_LEFT ) ); ?></span>
                        <div class="project-type-card__icon"><?php echo $icon; ?></div>
                        <?php if ( ! empty( $type['tag'] ) ) : ?>
                            <span class="project-type-card__tag"><?php echo esc_html( $type['tag'] ); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="project-type-card__body">
                        <h3 class="project-type-card__title"><?php echo esc_html( $type['title'] ); ?></h3>
                        <p class="project-type-card__desc"><?php echo esc_html( $type['desc'] ); ?></p>
                        <?php if ( ! empty( $type_features ) ) : ?>
                        <ul class="project-type-card__features">
                            <?php foreach ( $type_features as $feat ) : ?>
                                <li><?php echo esc_html( $feat ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                    <div class="project-type-card__footer">
                        <a href="<?php echo esc_url( add_query_arg( 'servicio', $slug, get_permalink( get_page_by_path( 'contacto' ) ) ) ); ?>" class="btn <?php echo $is_featured ? 'btn--accent' : 'btn--outline'; ?> btn--sm">
                            <?php esc_html_e( 'Cotizar este proyecto', 'miau-marketing' ); ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Proceso -->
    <section class="section process-section">
        <div class="container">
            <div class="section-header" data-animate>
                <span class="label"><?php esc_html_e( 'Cómo trabajamos', 'miau-marketing' ); ?></span>
                <h2 class="section-title"><?php esc_html_e( 'Nuestro proceso', 'miau-marketing' ); ?></h2>
            </div>
            <div class="process-steps" data-animate-group>
                <?php foreach ( $steps as $i => $step ) : ?>
                <div class="process-step">
                    <span class="process-step__num"><?php echo esc_html( str_pad( $i + 1, 2, '0', STR_PAD_LEFT ) ); ?></span>
                    <h3 class="process-step__title"><?php echo esc_html( $step['title'] ); ?></h3>
                    <p class="process-step__desc"><?php echo esc_html( $step['desc'] ); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Planes de precios -->
    <?php if ( ! empty( $plans ) ) : ?>
    <section class="section pricing-section" id="planes">
        <div class="container">
            <div class="section-header" data-animate>
                <span class="label"><?php esc_html_e( 'Inversión', 'miau-marketing' ); ?></span>
                <h2 class="section-title"><?php esc_html_e( 'Planes de desarrollo web', 'miau-marketing' ); ?></h2>
                <p><?php esc_html_e( 'Elige el plan que mejor se adapte a las necesidades de tu proyecto.', 'miau-marketing' ); ?></p>
            </div>
            <div class="pricing" data-animate-group>
                <?php foreach ( $plans as $plan ) :
                    $plan_features = array_filter( array_map( 'trim', explode( "\n", $plan['features'] ?? '' ) ) );
                    $is_featured   = ! empty( $plan['featured'] );
                ?>
                <div class="pricing__card <?php echo $is_featured ? 'pricing__card--featured' : ''; ?>">
                    <p class="pricing__name"><?php echo esc_html( $plan['name'] ); ?></p>
                    <div class="pricing__price">
                        <?php echo esc_html( $plan['price'] ); ?>
                        <span><?php echo esc_html( $plan['period'] ?? '' ); ?></span>
                    </div>
                    <?php if ( ! empty( $plan['desc'] ) ) : ?>
                        <p class="pricing__desc"><?php echo esc_html( $plan['desc'] ); ?></p>
                    <?php endif; ?>
                    <?php if ( ! empty( $plan_features ) ) : ?>
                    <ul class="pricing__features">
                        <?php foreach ( $plan_features as $feat ) : ?>
                            <li><?php echo esc_html( $feat ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                    <?php if ( ! empty( $plan['cta'] ) && ! empty( $plan['cta_url'] ) ) : ?>
                        <a href="<?php echo esc_url( $plan['cta_url'] ); ?>" class="btn <?php echo $is_featured ? 'btn--accent' : 'btn--outline'; ?> btn--lg btn--full">
                            <?php echo esc_html( $plan['cta'] ); ?>
                        </a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- FAQ -->
    <section class="section faq-section">
        <div class="container">
            <div class="section-header" data-animate>
                <span class="label"><?php esc_html_e( 'FAQ', 'miau-marketing' ); ?></span>
                <h2 class="section-title"><?php esc_html_e( 'Preguntas frecuentes', 'miau-marketing' ); ?></h2>
            </div>
            <div class="faq" data-animate>
                <?php foreach ( $faqs as $i => $faq ) : ?>
                <div class="faq__item">
                    <button class="faq__question" aria-expanded="false" aria-controls="faq-dw-<?php echo $i; ?>">
                        <?php echo esc_html( $faq['question'] ); ?>
                        <svg class="faq__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq__answer" id="faq-dw-<?php echo $i; ?>" hidden>
                        <p><?php echo esc_html( $faq['answer'] ); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <?php get_template_part( 'template-parts/sections/cta-final' ); ?>

</main>

<?php get_footer(); ?>
