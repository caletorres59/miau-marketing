<section class="section services-preview" id="servicios" aria-labelledby="services-title">
    <div class="container">

        <div class="section-header" data-animate>
            <span class="label"><?php esc_html_e( 'Qué hacemos', 'miau-marketing' ); ?></span>
            <h2 class="section-title" id="services-title">
                <?php esc_html_e( 'Dos servicios, un solo objetivo:', 'miau-marketing' ); ?><br>
                <em><?php esc_html_e( 'hacer crecer tu negocio', 'miau-marketing' ); ?></em>
            </h2>
        </div>

        <div class="services-preview__grid" data-animate-group>

            <a href="<?php echo esc_url( home_url( '/marketing-digital/' ) ); ?>" class="service-card">
                <div class="service-card__icon" aria-hidden="true">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                </div>
                <h3 class="service-card__title"><?php esc_html_e( 'Marketing Digital', 'miau-marketing' ); ?></h3>
                <p class="service-card__desc"><?php esc_html_e( 'SEO, redes sociales, publicidad paga, email marketing y contenido. Todo en un plan mensual ajustado a tu negocio.', 'miau-marketing' ); ?></p>
                <ul class="service-card__features">
                    <li><?php esc_html_e( 'Gestión de redes sociales', 'miau-marketing' ); ?></li>
                    <li><?php esc_html_e( 'Publicidad en Meta y Google', 'miau-marketing' ); ?></li>
                    <li><?php esc_html_e( 'SEO y posicionamiento', 'miau-marketing' ); ?></li>
                    <li><?php esc_html_e( 'Reportes mensuales', 'miau-marketing' ); ?></li>
                </ul>
                <span class="service-card__cta">
                    <?php esc_html_e( 'Ver planes', 'miau-marketing' ); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
            </a>

            <a href="<?php echo esc_url( home_url( '/desarrollo-web/' ) ); ?>" class="service-card service-card--alt">
                <div class="service-card__icon" aria-hidden="true">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                </div>
                <h3 class="service-card__title"><?php esc_html_e( 'Desarrollo Web', 'miau-marketing' ); ?></h3>
                <p class="service-card__desc"><?php esc_html_e( 'Diseñamos y desarrollamos tu sitio web. Luego lo administramos cada mes para que siempre esté actualizado y funcionando.', 'miau-marketing' ); ?></p>
                <ul class="service-card__features">
                    <li><?php esc_html_e( 'Diseño web personalizado', 'miau-marketing' ); ?></li>
                    <li><?php esc_html_e( 'WordPress + optimización', 'miau-marketing' ); ?></li>
                    <li><?php esc_html_e( 'Administración mensual', 'miau-marketing' ); ?></li>
                    <li><?php esc_html_e( 'Soporte técnico incluido', 'miau-marketing' ); ?></li>
                </ul>
                <span class="service-card__cta">
                    <?php esc_html_e( 'Ver planes', 'miau-marketing' ); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
            </a>

        </div>
    </div>
</section>
