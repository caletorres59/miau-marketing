<?php
/**
 * Template Name: Marketing Digital
 */
get_header();

$plans = get_field( 'pricing_plans' );

// Hero
$hero_title    = get_field( 'mkt_hero_title' )    ?: 'Marketing Digital';
$hero_title_em = get_field( 'mkt_hero_title_em' ) ?: 'que genera resultados';
$hero_subtitle = get_field( 'mkt_hero_subtitle' ) ?: 'Planes mensuales de marketing adaptados al tamaño y objetivos de tu negocio. Sin contratos eternos, sin promesas vacías.';

// Características
$acf_features = get_field( 'mkt_features' );
$features_icons = [
    '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>',
    '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
    '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
    '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
    '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>',
    '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>',
];
$features = ! empty( $acf_features ) ? $acf_features : [
    [ 'title' => 'SEO y posicionamiento',  'desc' => 'Optimizamos tu sitio para que aparezca primero en Google cuando busquen lo que vendes. Porque no basta con estar presentes: se trata de marcar tu territorio en la jungla de internet.' ],
    [ 'title' => 'Redes sociales',         'desc' => 'Creamos, gestionamos y seguimos el rastro de lo que tu cliente desea en Instagram, Facebook, TikTok y demás territorios digitales.' ],
    [ 'title' => 'Publicidad paga',        'desc' => 'Con nuestras campañas de pauta, tu marca se lanza directamente al campo visual de tu audiencia. En el mundo digital las oportunidades pasan en un parpadeo.' ],
    [ 'title' => 'Email marketing',        'desc' => 'Colocamos tu marca bajo el foco de las miradas más relevantes y las posibles ventas a través del e-mail marketing.' ],
    [ 'title' => 'Creación de contenido',  'desc' => 'La belleza está en los detalles. Pulimos cada palabra y cada imagen con la minuciosidad de un gato acicalándose frente al sol. Creamos contenido brillante y único.' ],
    [ 'title' => 'Reportes mensuales',     'desc' => 'Cada mes, dilatamos nuestras pupilas para analizar cada rastro, cada clic y cada movimiento. No entregamos simples gráficos: te entregamos una mirada clara sobre la salud de tu marca para seguir trazando la ruta al próximo nivel.' ],
];

// Proceso
$acf_steps = get_field( 'mkt_steps' );
$steps = ! empty( $acf_steps ) ? $acf_steps : [
    [ 'title' => 'Diagnóstico',  'desc' => 'En el caos de la información nosotros vemos con nitidez. La intuición nos dice a dónde vamos en el análisis de tu negocio.' ],
    [ 'title' => 'Estrategia',   'desc' => 'Encontrar tu propia voz o maullido es el primer paso para dominar el mercado. Ayudamos a tu marca a encontrar ese tono único, esa vibración especial.' ],
    [ 'title' => 'Ejecución',    'desc' => 'Nos aseguramos de que no seas un rastro más en la sombra. No desperdiciamos energía: conocemos el momento exacto donde tu cliente se mueve.' ],
    [ 'title' => 'Optimización', 'desc' => 'Nosotros optimizamos tu presencia para que dejes de perseguir al algoritmo y empieces a ser quien lo domina.' ],
];

// FAQ
$acf_faq = get_field( 'mkt_faq' );
$faqs = ! empty( $acf_faq ) ? $acf_faq : [
    [ 'question' => '¿Cuánto tiempo toma ver resultados?',        'answer' => 'Los primeros resultados se ven entre 30 y 90 días dependiendo del canal. SEO puede tardar 3-6 meses en mostrar impacto significativo, mientras que publicidad paga genera resultados desde la primera semana.' ],
    [ 'question' => '¿Hay contrato de permanencia?',              'answer' => 'No. Trabajamos mes a mes. Creemos que la mejor forma de retenerte como cliente es dando resultados, no atándote a un contrato.' ],
    [ 'question' => '¿Puedo cambiar de plan?',                    'answer' => 'Sí. Puedes subir o bajar de plan según tus necesidades. El cambio aplica desde el siguiente mes de facturación.' ],
    [ 'question' => '¿El presupuesto de pauta está incluido?',    'answer' => 'No. El presupuesto de pauta (Google Ads, Meta Ads) es adicional y va directamente a las plataformas. Nosotros gestionamos ese presupuesto por ti.' ],
    [ 'question' => '¿Cómo me entregan los reportes?',            'answer' => 'Cada mes recibes un informe detallado con métricas, resultados y recomendaciones. También tenemos reuniones mensuales para revisarlos juntos.' ],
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

    <!-- Qué incluye -->
    <section class="section service-includes">
        <div class="container">
            <div class="section-header" data-animate>
                <span class="label"><?php esc_html_e( 'Lo que hacemos', 'miau-marketing' ); ?></span>
                <h2 class="section-title"><?php esc_html_e( '¿Qué incluye el servicio?', 'miau-marketing' ); ?></h2>
            </div>
            <div class="service-features" data-animate-group>
                <?php foreach ( $features as $i => $f ) : ?>
                <div class="service-feature-card">
                    <div class="service-feature-card__icon"><?php echo $features_icons[ $i % count( $features_icons ) ]; ?></div>
                    <h3 class="service-feature-card__title"><?php echo esc_html( $f['title'] ); ?></h3>
                    <p class="service-feature-card__desc"><?php echo esc_html( $f['desc'] ); ?></p>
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
                <h2 class="section-title"><?php esc_html_e( 'Planes de marketing', 'miau-marketing' ); ?></h2>
                <p><?php esc_html_e( 'Elige el plan que mejor se adapte al tamaño y objetivos de tu negocio.', 'miau-marketing' ); ?></p>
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
                        <span><?php echo esc_html( $plan['period'] ?? '/mes' ); ?></span>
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
                        <a href="<?php echo esc_url( add_query_arg( 'servicio', 'marketing-digital', $plan['cta_url'] ) ); ?>" class="btn <?php echo $is_featured ? 'btn--accent' : 'btn--outline'; ?> btn--lg btn--full">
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
                    <button class="faq__question" aria-expanded="false" aria-controls="faq-m-<?php echo $i; ?>">
                        <?php echo esc_html( $faq['question'] ); ?>
                        <svg class="faq__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq__answer" id="faq-m-<?php echo $i; ?>" hidden>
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
