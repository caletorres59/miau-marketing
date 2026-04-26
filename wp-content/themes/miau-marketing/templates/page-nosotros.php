<?php
/**
 * Template Name: Nosotros
 */
get_header();
$team = get_field( 'team_members' );
?>

<main id="main-content" class="site-main about-page">

    <!-- Hero -->
    <section class="page-hero">
        <div class="container">
            <span class="label" data-animate><?php esc_html_e( 'Quiénes somos', 'miau-marketing' ); ?></span>
            <h1 class="page-hero__title" data-animate data-delay="0.1">
                <?php esc_html_e( 'Emprendedores que', 'miau-marketing' ); ?><br>
                <em><?php esc_html_e( 'sienten cada proyecto', 'miau-marketing' ); ?></em>
            </h1>
            <p class="page-hero__subtitle" data-animate data-delay="0.2">
                <?php esc_html_e( 'Somos un equipo colombiano que nació con una convicción: cada negocio merece una agencia que se comprometa de verdad, que celebre sus logros y que nunca deje de empujar.', 'miau-marketing' ); ?>
            </p>
        </div>
    </section>

    <!-- Historia -->
    <section class="section about-story">
        <div class="container">
            <div class="about-story__grid" data-animate-group>

                <div class="about-story__content">
                    <span class="label"><?php esc_html_e( 'Nuestra historia', 'miau-marketing' ); ?></span>
                    <h2 class="section-title"><?php esc_html_e( 'Nacimos del inconformismo', 'miau-marketing' ); ?></h2>
                    <p><?php esc_html_e( 'Somos un grupo de emprendedores colombianos que en algún momento estuvimos del otro lado: contratando agencias que desaparecían después de cobrar, recibiendo informes llenos de números bonitos pero sin resultados reales, y sintiendo que nuestro negocio era solo un número más en una cartera enorme.', 'miau-marketing' ); ?></p>
                    <p><?php esc_html_e( 'Esa experiencia nos marcó. Y fue exactamente lo que nos motivó a construir algo diferente.', 'miau-marketing' ); ?></p>
                    <p><?php esc_html_e( 'Miau Marketing nació con una promesa simple: tratar cada proyecto como si fuera nuestro. Porque entendemos lo que está en juego. Entendemos el esfuerzo detrás de cada peso invertido. Y sobre todo, entendemos lo que se siente cuando algo funciona de verdad.', 'miau-marketing' ); ?></p>
                </div>

                <div class="about-story__aside">
                    <div class="about-story__quote" data-animate>
                        <blockquote>
                            <?php esc_html_e( '"Cuando tu negocio crece, nosotros lo sentimos como propio. Ese es nuestro combustible."', 'miau-marketing' ); ?>
                        </blockquote>
                    </div>
                    <div class="about-story__origin" data-animate data-delay="0.1">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?php esc_html_e( 'Colombia', 'miau-marketing' ); ?>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Manifiesto -->
    <section class="about-manifesto">
        <div class="container">
            <p class="about-manifesto__text" data-animate>
                <?php esc_html_e( 'No somos una agencia que te vende humo. Somos', 'miau-marketing' ); ?>
                <em><?php esc_html_e( 'personas reales', 'miau-marketing' ); ?></em>
                <?php esc_html_e( 'que trabajan con', 'miau-marketing' ); ?>
                <em><?php esc_html_e( 'honestidad total', 'miau-marketing' ); ?></em>
                <?php esc_html_e( 'y que sienten en la piel cada acierto de sus clientes.', 'miau-marketing' ); ?>
            </p>
        </div>
    </section>

    <!-- Compromisos -->
    <section class="section about-commitments">
        <div class="container">
            <div class="section-header" data-animate>
                <span class="label"><?php esc_html_e( 'Lo que nos define', 'miau-marketing' ); ?></span>
                <h2 class="section-title"><?php esc_html_e( 'Nuestros compromisos contigo', 'miau-marketing' ); ?></h2>
            </div>

            <div class="commitments-grid" data-animate-group>
                <?php
                $commitments = [
                    [
                        'num'   => '01',
                        'title' => __( 'Transparencia sin filtros', 'miau-marketing' ),
                        'desc'  => __( 'Te decimos la verdad aunque no sea lo que quieres escuchar. Si algo no está funcionando, lo admitimos, lo explicamos y lo corregimos. Nunca vas a recibir un informe disfrazado.', 'miau-marketing' ),
                        'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
                    ],
                    [
                        'num'   => '02',
                        'title' => __( 'Tu proyecto es el nuestro', 'miau-marketing' ),
                        'desc'  => __( 'No tenemos una actitud de "cumplí con lo acordado y hasta luego". Nos metemos de lleno, pensamos en tu negocio fuera del horario laboral y celebramos cada logro contigo.', 'miau-marketing' ),
                        'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>',
                    ],
                    [
                        'num'   => '03',
                        'title' => __( 'Honestidad ante todo', 'miau-marketing' ),
                        'desc'  => __( 'Si tu presupuesto no alcanza para lo que necesitas, te lo decimos. Si hay una solución más barata y efectiva, te la proponemos. Preferimos un cliente feliz a largo plazo que una venta rápida.', 'miau-marketing' ),
                        'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
                    ],
                    [
                        'num'   => '04',
                        'title' => __( 'Resultados medibles', 'miau-marketing' ),
                        'desc'  => __( 'Cada acción tiene un objetivo claro y una métrica que lo respalda. No hacemos cosas "para ver qué pasa". Sabemos por qué hacemos cada cosa y podemos explicártelo en dos minutos.', 'miau-marketing' ),
                        'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>',
                    ],
                    [
                        'num'   => '05',
                        'title' => __( 'Comunicación constante', 'miau-marketing' ),
                        'desc'  => __( 'No desaparecemos. Tienes un canal directo con tu equipo en todo momento. Sabemos que la incertidumbre es el mayor enemigo de la confianza y hacemos todo para eliminarla.', 'miau-marketing' ),
                        'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>',
                    ],
                    [
                        'num'   => '06',
                        'title' => __( 'Orgullo colombiano', 'miau-marketing' ),
                        'desc'  => __( 'Somos emprendedores que conocen el mercado latinoamericano desde adentro. Entendemos la cultura, el contexto y los retos reales de hacer empresa en nuestra región.', 'miau-marketing' ),
                        'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>',
                    ],
                ];
                foreach ( $commitments as $c ) : ?>
                <div class="commitment-card">
                    <div class="commitment-card__top">
                        <span class="commitment-card__num"><?php echo esc_html( $c['num'] ); ?></span>
                        <div class="commitment-card__icon"><?php echo $c['icon']; ?></div>
                    </div>
                    <h3 class="commitment-card__title"><?php echo esc_html( $c['title'] ); ?></h3>
                    <p class="commitment-card__desc"><?php echo esc_html( $c['desc'] ); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <?php get_template_part( 'template-parts/sections/stats' ); ?>

    <!-- Equipo -->
    <?php if ( ! empty( $team ) ) : ?>
    <section class="section team-section">
        <div class="container">
            <div class="section-header" data-animate>
                <span class="label"><?php esc_html_e( 'Las personas detrás', 'miau-marketing' ); ?></span>
                <h2 class="section-title"><?php esc_html_e( 'El equipo', 'miau-marketing' ); ?></h2>
            </div>
            <div class="team-grid" data-animate-group>
                <?php foreach ( $team as $member ) :
                    $photo = $member['photo'] ?? null;
                ?>
                <div class="team-card">
                    <div class="team-card__photo">
                        <?php if ( $photo ) : ?>
                            <img src="<?php echo esc_url( $photo['url'] ); ?>"
                                 alt="<?php echo esc_attr( $member['name'] ?? '' ); ?>"
                                 loading="lazy">
                        <?php else : ?>
                            <div class="team-card__photo-placeholder" aria-hidden="true"></div>
                        <?php endif; ?>
                    </div>
                    <div class="team-card__info">
                        <h3 class="team-card__name"><?php echo esc_html( $member['name'] ?? '' ); ?></h3>
                        <?php if ( ! empty( $member['role'] ) ) : ?>
                            <span class="team-card__role"><?php echo esc_html( $member['role'] ); ?></span>
                        <?php endif; ?>
                        <?php if ( ! empty( $member['bio'] ) ) : ?>
                            <p class="team-card__bio"><?php echo esc_html( $member['bio'] ); ?></p>
                        <?php endif; ?>
                        <?php if ( ! empty( $member['linkedin'] ) ) : ?>
                            <a href="<?php echo esc_url( $member['linkedin'] ); ?>"
                               class="team-card__linkedin"
                               target="_blank" rel="noopener noreferrer"
                               aria-label="<?php echo esc_attr( sprintf( __( 'LinkedIn de %s', 'miau-marketing' ), $member['name'] ?? '' ) ); ?>">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Testimonials -->
    <?php get_template_part( 'template-parts/sections/testimonials' ); ?>

    <!-- CTA -->
    <?php get_template_part( 'template-parts/sections/cta-final' ); ?>

</main>

<?php get_footer(); ?>
