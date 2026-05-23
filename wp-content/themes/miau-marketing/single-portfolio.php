<?php
/**
 * Template: Portfolio — proyecto individual
 */
get_header();
the_post();

$client    = get_field( 'port_client' );
$year      = get_field( 'port_year' );
$url       = get_field( 'port_url' );
$challenge = get_field( 'port_challenge' );
$solution  = get_field( 'port_solution' );
$results   = get_field( 'port_results' );
$gallery   = get_field( 'port_gallery' );

$terms    = get_the_terms( get_the_ID(), 'portfolio_category' );
$category = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : '';

$thumb_url = has_post_thumbnail()
    ? get_the_post_thumbnail_url( null, 'full' )
    : 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=1600&auto=format&fit=crop&q=80';
?>

<main id="main-content" class="site-main portfolio-single">

    <!-- Hero del proyecto -->
    <section class="ps-hero">
        <div class="ps-hero__image" aria-hidden="true">
            <img src="<?php echo esc_url( $thumb_url ); ?>" alt="" loading="eager" fetchpriority="high">
            <div class="ps-hero__overlay"></div>
        </div>
        <div class="container ps-hero__content">
            <?php if ( $category ) : ?>
                <span class="label ps-hero__label" data-animate><?php echo esc_html( $category ); ?></span>
            <?php endif; ?>
            <h1 class="ps-hero__title" data-animate data-delay="0.1"><?php the_title(); ?></h1>
            <div class="ps-hero__meta" data-animate data-delay="0.2">
                <?php if ( $client ) : ?>
                    <span class="ps-hero__meta-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <?php echo esc_html( $client ); ?>
                    </span>
                <?php endif; ?>
                <?php if ( $year ) : ?>
                    <span class="ps-hero__meta-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <?php echo esc_html( $year ); ?>
                    </span>
                <?php endif; ?>
                <?php if ( $url ) : ?>
                    <a href="<?php echo esc_url( $url ); ?>" class="ps-hero__meta-item ps-hero__meta-link" target="_blank" rel="noopener noreferrer">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        <?php esc_html_e( 'Ver en vivo', 'miau-marketing' ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Reto + Solución -->
    <?php if ( $challenge || $solution ) : ?>
    <section class="section ps-narrative">
        <div class="container">
            <div class="ps-narrative__grid">
                <?php if ( $challenge ) : ?>
                <div class="ps-narrative__block" data-animate>
                    <span class="label"><?php esc_html_e( 'El reto', 'miau-marketing' ); ?></span>
                    <h2 class="ps-narrative__heading"><?php esc_html_e( '¿Cuál era el problema?', 'miau-marketing' ); ?></h2>
                    <div class="ps-narrative__body">
                        <?php echo wp_kses_post( $challenge ); ?>
                    </div>
                </div>
                <?php endif; ?>
                <?php if ( $solution ) : ?>
                <div class="ps-narrative__block" data-animate data-delay="0.1">
                    <span class="label"><?php esc_html_e( 'La solución', 'miau-marketing' ); ?></span>
                    <h2 class="ps-narrative__heading"><?php esc_html_e( '¿Qué hicimos?', 'miau-marketing' ); ?></h2>
                    <div class="ps-narrative__body">
                        <?php echo wp_kses_post( $solution ); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Resultados -->
    <?php if ( $results ) : ?>
    <section class="ps-results-section">
        <div class="container">
            <div class="section-header" data-animate>
                <span class="label"><?php esc_html_e( 'Impacto', 'miau-marketing' ); ?></span>
                <h2 class="section-title"><?php esc_html_e( 'Los resultados', 'miau-marketing' ); ?></h2>
            </div>
            <div class="ps-results" data-animate-group>
                <?php foreach ( $results as $r ) : ?>
                <div class="ps-results__item">
                    <span class="ps-results__metric"><?php echo esc_html( $r['metric'] ); ?></span>
                    <span class="ps-results__label"><?php echo esc_html( $r['label'] ); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Galería -->
    <?php if ( $gallery ) : ?>
    <section class="section ps-gallery-section">
        <div class="container">
            <div class="ps-gallery" data-animate-group>
                <?php foreach ( $gallery as $img ) : ?>
                <figure class="ps-gallery__item">
                    <img src="<?php echo esc_url( $img['url'] ); ?>"
                         alt="<?php echo esc_attr( $img['alt'] ); ?>"
                         loading="lazy"
                         width="<?php echo esc_attr( $img['width'] ); ?>"
                         height="<?php echo esc_attr( $img['height'] ); ?>">
                </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Navegación entre proyectos -->
    <section class="ps-nav-section">
        <div class="container">
            <div class="ps-nav">
                <?php
                $prev = get_previous_post( false, '', 'portfolio_category' );
                $next = get_next_post( false, '', 'portfolio_category' );
                if ( ! $prev ) $prev = get_previous_post();
                if ( ! $next ) $next = get_next_post();
                ?>
                <?php if ( $prev ) : ?>
                <a href="<?php echo esc_url( get_permalink( $prev ) ); ?>" class="ps-nav__link ps-nav__link--prev">
                    <span class="ps-nav__dir">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
                        <?php esc_html_e( 'Proyecto anterior', 'miau-marketing' ); ?>
                    </span>
                    <span class="ps-nav__title"><?php echo esc_html( get_the_title( $prev ) ); ?></span>
                </a>
                <?php endif; ?>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ); ?>" class="ps-nav__all">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    <?php esc_html_e( 'Todos los proyectos', 'miau-marketing' ); ?>
                </a>
                <?php if ( $next ) : ?>
                <a href="<?php echo esc_url( get_permalink( $next ) ); ?>" class="ps-nav__link ps-nav__link--next">
                    <span class="ps-nav__dir">
                        <?php esc_html_e( 'Proyecto siguiente', 'miau-marketing' ); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </span>
                    <span class="ps-nav__title"><?php echo esc_html( get_the_title( $next ) ); ?></span>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <?php get_template_part( 'template-parts/sections/cta-final' ); ?>

</main>

<?php get_footer(); ?>
