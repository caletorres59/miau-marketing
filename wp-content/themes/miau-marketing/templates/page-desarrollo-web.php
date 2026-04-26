<?php
/**
 * Template Name: Desarrollo Web
 */
get_header();
$plans = get_field( 'pricing_plans' );
?>

<main id="main-content" class="site-main service-page">

    <!-- Hero interno -->
    <section class="page-hero">
        <div class="container">
            <span class="label" data-animate><?php esc_html_e( 'Servicios', 'miau-marketing' ); ?></span>
            <h1 class="page-hero__title" data-animate data-delay="0.1">
                <?php esc_html_e( 'Desarrollo Web', 'miau-marketing' ); ?><br>
                <em><?php esc_html_e( 'que convierte visitas', 'miau-marketing' ); ?></em>
            </h1>
            <p class="page-hero__subtitle" data-animate data-delay="0.2">
                <?php esc_html_e( 'Sitios web rápidos, modernos y optimizados para convertir. Diseñamos y desarrollamos la presencia digital que tu negocio merece.', 'miau-marketing' ); ?>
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

            <?php
            $types = [
                [
                    'num'      => '01',
                    'title'    => __( 'Landing Page', 'miau-marketing' ),
                    'tag'      => __( 'Más rápido', 'miau-marketing' ),
                    'desc'     => __( 'Una sola página diseñada para convertir. Ideal para campañas de publicidad, lanzamientos o captación de leads. Rápida de ejecutar, fácil de medir.', 'miau-marketing' ),
                    'features' => [
                        __( 'Diseño enfocado en conversión', 'miau-marketing' ),
                        __( 'Formulario o CTA principal', 'miau-marketing' ),
                        __( 'Optimizada para Google Ads / Meta Ads', 'miau-marketing' ),
                        __( 'Pixel de seguimiento instalado', 'miau-marketing' ),
                        __( 'Entrega en 5–10 días hábiles', 'miau-marketing' ),
                    ],
                    'icon' => '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
                    'accent' => false,
                ],
                [
                    'num'      => '02',
                    'title'    => __( 'E-commerce', 'miau-marketing' ),
                    'tag'      => __( 'Vende 24/7', 'miau-marketing' ),
                    'desc'     => __( 'Tu tienda online completa. Catálogo de productos, carrito de compras, pasarela de pago y panel de administración para que gestiones todo sin depender de nadie.', 'miau-marketing' ),
                    'features' => [
                        __( 'Catálogo y fichas de producto', 'miau-marketing' ),
                        __( 'Pasarela de pago integrada', 'miau-marketing' ),
                        __( 'Gestión de inventario y pedidos', 'miau-marketing' ),
                        __( 'SEO para productos', 'miau-marketing' ),
                        __( 'Integración con redes sociales', 'miau-marketing' ),
                    ],
                    'icon' => '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>',
                    'accent' => true,
                ],
                [
                    'num'      => '03',
                    'title'    => __( 'Página Corporativa', 'miau-marketing' ),
                    'tag'      => __( 'Tu imagen online', 'miau-marketing' ),
                    'desc'     => __( 'El sitio institucional de tu empresa. Múltiples páginas, blog, portafolio y toda la información que tus clientes necesitan para confiar en ti antes de contactarte.', 'miau-marketing' ),
                    'features' => [
                        __( 'Diseño multi-página', 'miau-marketing' ),
                        __( 'Blog o sección de noticias', 'miau-marketing' ),
                        __( 'Formulario de contacto', 'miau-marketing' ),
                        __( 'SEO técnico completo', 'miau-marketing' ),
                        __( 'Panel WordPress fácil de editar', 'miau-marketing' ),
                    ],
                    'icon' => '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>',
                    'accent' => false,
                ],
                [
                    'num'      => '04',
                    'title'    => __( 'Desarrollo a Medida', 'miau-marketing' ),
                    'tag'      => __( 'Sin límites', 'miau-marketing' ),
                    'desc'     => __( 'Para proyectos que necesitan algo que no existe todavía. Plataformas, portales, integraciones con APIs, sistemas a medida. Si lo puedes imaginar, lo construimos.', 'miau-marketing' ),
                    'features' => [
                        __( 'Análisis y arquitectura del proyecto', 'miau-marketing' ),
                        __( 'Desarrollo frontend y backend', 'miau-marketing' ),
                        __( 'Integraciones con APIs externas', 'miau-marketing' ),
                        __( 'Panel de administración personalizado', 'miau-marketing' ),
                        __( 'Documentación y soporte post-lanzamiento', 'miau-marketing' ),
                    ],
                    'icon' => '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
                    'accent' => false,
                ],
                [
                    'num'      => '05',
                    'title'    => __( 'Reingeniería Web', 'miau-marketing' ),
                    'tag'      => __( 'Rescatamos tu sitio', 'miau-marketing' ),
                    'desc'     => __( 'Tu sitio ya existe pero está lento, desactualizado o no convierte. Lo analizamos, rediseñamos y reconstruimos sobre bases sólidas sin perder tu posicionamiento.', 'miau-marketing' ),
                    'features' => [
                        __( 'Auditoría técnica y de diseño', 'miau-marketing' ),
                        __( 'Migración de contenido existente', 'miau-marketing' ),
                        __( 'Mejora de velocidad y Core Web Vitals', 'miau-marketing' ),
                        __( 'Rediseño manteniendo el SEO acumulado', 'miau-marketing' ),
                        __( 'Actualización de plugins y seguridad', 'miau-marketing' ),
                    ],
                    'icon' => '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 4v6h-6"/><path d="M1 20v-6h6"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg>',
                    'accent' => false,
                ],
                [
                    'num'      => '06',
                    'title'    => __( 'Administración Mensual', 'miau-marketing' ),
                    'tag'      => __( 'Recurrente', 'miau-marketing' ),
                    'desc'     => __( 'Tu sitio en manos expertas mes a mes. Nos encargamos de las actualizaciones, backups, seguridad y pequeños cambios de contenido para que tú te concentres en tu negocio.', 'miau-marketing' ),
                    'features' => [
                        __( 'Actualizaciones de WordPress y plugins', 'miau-marketing' ),
                        __( 'Backups automáticos y monitoreo 24/7', 'miau-marketing' ),
                        __( 'Cambios de contenido (textos e imágenes)', 'miau-marketing' ),
                        __( 'Reporte mensual de rendimiento', 'miau-marketing' ),
                        __( 'Soporte por WhatsApp en horario hábil', 'miau-marketing' ),
                    ],
                    'icon' => '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
                    'accent' => false,
                ],
            ];
            ?>

            <div class="project-types">
                <?php foreach ( $types as $type ) : ?>
                <div class="project-type-card <?php echo $type['accent'] ? 'project-type-card--featured' : ''; ?>" data-animate>
                    <div class="project-type-card__header">
                        <span class="project-type-card__num"><?php echo esc_html( $type['num'] ); ?></span>
                        <div class="project-type-card__icon"><?php echo $type['icon']; ?></div>
                        <?php if ( $type['tag'] ) : ?>
                            <span class="project-type-card__tag"><?php echo esc_html( $type['tag'] ); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="project-type-card__body">
                        <h3 class="project-type-card__title"><?php echo esc_html( $type['title'] ); ?></h3>
                        <p class="project-type-card__desc"><?php echo esc_html( $type['desc'] ); ?></p>
                        <ul class="project-type-card__features">
                            <?php foreach ( $type['features'] as $feat ) : ?>
                                <li><?php echo esc_html( $feat ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="project-type-card__footer">
                        <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contacto' ) ) ); ?>" class="btn <?php echo $type['accent'] ? 'btn--accent' : 'btn--outline'; ?> btn--sm">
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
                <?php
                $steps = [
                    [ 'num' => '01', 'title' => __( 'Briefing', 'miau-marketing' ),      'desc' => __( 'Entendemos tu negocio, objetivos, público y referencias. Sin esto, no empezamos.', 'miau-marketing' ) ],
                    [ 'num' => '02', 'title' => __( 'Diseño UI', 'miau-marketing' ),     'desc' => __( 'Creamos mockups en Figma para que veas exactamente cómo lucirá tu sitio antes de escribir una sola línea de código.', 'miau-marketing' ) ],
                    [ 'num' => '03', 'title' => __( 'Desarrollo', 'miau-marketing' ),    'desc' => __( 'Construimos el sitio con código limpio, rápido y escalable. Te mostramos avances en cada etapa.', 'miau-marketing' ) ],
                    [ 'num' => '04', 'title' => __( 'Lanzamiento', 'miau-marketing' ),   'desc' => __( 'Revisión final, migración al hosting y capacitación para que administres tu sitio con autonomía.', 'miau-marketing' ) ],
                ];
                foreach ( $steps as $step ) : ?>
                <div class="process-step">
                    <span class="process-step__num"><?php echo esc_html( $step['num'] ); ?></span>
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
                    $features    = array_filter( array_map( 'trim', explode( "\n", $plan['features'] ?? '' ) ) );
                    $is_featured = ! empty( $plan['featured'] );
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
                    <?php if ( ! empty( $features ) ) : ?>
                    <ul class="pricing__features">
                        <?php foreach ( $features as $feat ) : ?>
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
                <?php
                $faqs = [
                    [ 'q' => __( '¿Cuánto tarda en estar listo mi sitio?', 'miau-marketing' ),         'a' => __( 'Un sitio estándar tarda entre 3 y 6 semanas desde el briefing hasta el lanzamiento. Un e-commerce o proyecto más complejo puede llevar entre 6 y 10 semanas.', 'miau-marketing' ) ],
                    [ 'q' => __( '¿Voy a poder editar el contenido yo mismo?', 'miau-marketing' ),     'a' => __( 'Sí. Todos nuestros sitios se entregan en WordPress con panel de administración. Además te damos una capacitación para que puedas actualizar textos, imágenes y más sin depender de nosotros.', 'miau-marketing' ) ],
                    [ 'q' => __( '¿El diseño es único o usan plantillas?', 'miau-marketing' ),         'a' => __( 'Cada proyecto se diseña desde cero en Figma. No usamos plantillas. El resultado es un sitio que realmente refleja tu marca.', 'miau-marketing' ) ],
                    [ 'q' => __( '¿El hosting está incluido?', 'miau-marketing' ),                     'a' => __( 'No está incluido en el precio del proyecto, pero te asesoramos en la elección de hosting y podemos gestionarlo por ti si prefieres un plan de mantenimiento mensual.', 'miau-marketing' ) ],
                    [ 'q' => __( '¿Qué pasa si necesito cambios después del lanzamiento?', 'miau-marketing' ), 'a' => __( 'Incluimos una ronda de ajustes menores dentro de los 30 días post-lanzamiento. Para cambios más grandes o soporte continuo contamos con planes de mantenimiento mensual.', 'miau-marketing' ) ],
                ];
                foreach ( $faqs as $i => $faq ) : ?>
                <div class="faq__item">
                    <button class="faq__question" aria-expanded="false" aria-controls="faq-dw-<?php echo $i; ?>">
                        <?php echo esc_html( $faq['q'] ); ?>
                        <svg class="faq__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq__answer" id="faq-dw-<?php echo $i; ?>" hidden>
                        <p><?php echo esc_html( $faq['a'] ); ?></p>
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
