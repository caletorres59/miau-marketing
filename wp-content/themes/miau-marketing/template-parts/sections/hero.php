<?php
$tagline    = get_field( 'hero_tagline' )      ?: __( 'Agencia de marketing digital', 'miau-marketing' );
$headline   = get_field( 'hero_headline' )     ?: __( 'Hacemos crecer tu negocio. En serio.', 'miau-marketing' );
$subtext    = get_field( 'hero_subtext' )      ?: __( 'Planes mensuales de marketing y desarrollo web para empresas que quieren resultados reales, no promesas vacías.', 'miau-marketing' );
$cta_text   = get_field( 'hero_cta_primary' )  ?: __( 'Conoce nuestros planes', 'miau-marketing' );
$cta_url    = get_field( 'hero_cta_url' )      ?: '#servicios';
$cta2_text  = get_field( 'hero_cta_secondary' ) ?: __( 'Ver portafolio', 'miau-marketing' );
$cta2_url   = get_field( 'hero_cta_url_2' )   ?: get_post_type_archive_link( 'portfolio' );
$hero_image = get_field( 'hero_image' );
?>

<section class="hero" aria-labelledby="hero-title">

    <?php if ( $hero_image ) : ?>
        <div class="hero__bg-image" aria-hidden="true">
            <img src="<?php echo esc_url( $hero_image['url'] ); ?>"
                 alt=""
                 loading="eager"
                 fetchpriority="high">
            <div class="hero__bg-overlay"></div>
        </div>
    <?php else : ?>
        <div class="hero__bg-mesh" aria-hidden="true">
            <div class="hero__orb hero__orb--1"></div>
            <div class="hero__orb hero__orb--2"></div>
            <div class="hero__grid-lines"></div>
        </div>
    <?php endif; ?>

    <div class="hero__container">
        <div class="hero__content">

            <span class="label hero__label" data-animate><?php echo esc_html( $tagline ); ?></span>

            <h1 class="hero__headline" id="hero-title">
                <span data-split><?php echo esc_html( $headline ); ?></span>
            </h1>

            <?php if ( $subtext ) : ?>
                <p class="hero__subtext" data-animate data-delay="0.2"><?php echo esc_html( $subtext ); ?></p>
            <?php endif; ?>

            <div class="hero__actions" data-animate data-delay="0.35">
                <a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--accent btn--lg">
                    <?php echo esc_html( $cta_text ); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <?php if ( $cta2_text && $cta2_url ) : ?>
                    <a href="<?php echo esc_url( $cta2_url ); ?>" class="btn btn--outline btn--lg">
                        <?php echo esc_html( $cta2_text ); ?>
                    </a>
                <?php endif; ?>
            </div>

        </div>

        <div class="hero__scroll" aria-hidden="true">
            <span><?php esc_html_e( 'Scroll', 'miau-marketing' ); ?></span>
            <div class="hero__scroll-line"></div>
        </div>
    </div>

</section>
