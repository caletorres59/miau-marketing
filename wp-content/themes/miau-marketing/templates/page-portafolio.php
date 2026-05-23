<?php
/**
 * Template Name: Portafolio
 */
get_header();

$paged      = get_query_var( 'paged' ) ?: 1;
$tax_filter = isset( $_GET['categoria'] ) ? sanitize_text_field( $_GET['categoria'] ) : '';

$args = [
    'post_type'      => 'portfolio',
    'posts_per_page' => 12,
    'paged'          => $paged,
    'post_status'    => 'publish',
];

if ( $tax_filter ) {
    $args['tax_query'] = [
        [
            'taxonomy' => 'portfolio_category',
            'field'    => 'slug',
            'terms'    => $tax_filter,
        ],
    ];
}

$portfolio_query = new WP_Query( $args );
$categories      = get_terms( [ 'taxonomy' => 'portfolio_category', 'hide_empty' => true ] );

$port_hero_label    = get_field( 'port_hero_label' )    ?: 'Nuestro trabajo';
$port_hero_title    = get_field( 'port_hero_title' )    ?: 'Proyectos que';
$port_hero_title_em = get_field( 'port_hero_title_em' ) ?: 'hablan por sí solos';
$port_hero_subtitle = get_field( 'port_hero_subtitle' ) ?: 'Cada proyecto es una historia de crecimiento. Aquí te mostramos los resultados que hemos logrado con nuestros clientes.';

$fallback_images = [
    'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&auto=format&fit=crop&q=80',
    'https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=800&auto=format&fit=crop&q=80',
    'https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&auto=format&fit=crop&q=80',
    'https://images.unsplash.com/photo-1542744094-3a31f272c490?w=800&auto=format&fit=crop&q=80',
    'https://images.unsplash.com/photo-1553028826-f4804a6dba3b?w=800&auto=format&fit=crop&q=80',
    'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=800&auto=format&fit=crop&q=80',
];
?>

<main id="main-content" class="site-main portfolio-page">

    <!-- Hero interno -->
    <section class="page-hero">
        <div class="container">
            <span class="label" data-animate><?php echo esc_html( $port_hero_label ); ?></span>
            <h1 class="page-hero__title" data-animate data-delay="0.1">
                <?php echo esc_html( $port_hero_title ); ?><br>
                <em><?php echo esc_html( $port_hero_title_em ); ?></em>
            </h1>
            <p class="page-hero__subtitle" data-animate data-delay="0.2">
                <?php echo esc_html( $port_hero_subtitle ); ?>
            </p>
        </div>
    </section>

    <!-- Proyectos -->
    <section class="section portfolio-full-section">
        <div class="container">

            <!-- Filtros por categoría -->
            <?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
            <div class="portfolio-filters" data-animate>
                <a href="<?php echo esc_url( get_permalink() ); ?>"
                   class="portfolio-filter <?php echo ! $tax_filter ? 'is-active' : ''; ?>">
                    <?php esc_html_e( 'Todos', 'miau-marketing' ); ?>
                </a>
                <?php foreach ( $categories as $cat ) : ?>
                <a href="<?php echo esc_url( add_query_arg( 'categoria', $cat->slug, get_permalink() ) ); ?>"
                   class="portfolio-filter <?php echo $tax_filter === $cat->slug ? 'is-active' : ''; ?>">
                    <?php echo esc_html( $cat->name ); ?>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Grid de proyectos -->
            <?php if ( $portfolio_query->have_posts() ) : ?>
            <div class="portfolio-grid portfolio-grid--full" data-animate-group>
                <?php while ( $portfolio_query->have_posts() ) : $portfolio_query->the_post();
                    $terms    = get_the_terms( get_the_ID(), 'portfolio_category' );
                    $category = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
                    $client   = get_field( 'port_client' );
                    $year     = get_field( 'port_year' );
                    $ext_url  = get_field( 'project_url' );
                    $link     = $ext_url ?: get_permalink();
                    $is_ext   = (bool) $ext_url;
                ?>
                <?php
                $fallback = $fallback_images[ get_the_ID() % count( $fallback_images ) ];
                $img_src  = has_post_thumbnail()
                    ? get_the_post_thumbnail_url( get_the_ID(), 'large' )
                    : $fallback;
                ?>
                <a href="<?php echo esc_url( $link ); ?>"
                   <?php echo $is_ext ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                   class="portfolio-card">

                    <img class="portfolio-card__image"
                         src="<?php echo esc_url( $img_src ); ?>"
                         alt="<?php the_title_attribute(); ?>"
                         loading="lazy">

                    <div class="portfolio-card__overlay">
                        <?php if ( $category ) : ?>
                            <span class="portfolio-card__tag"><?php echo esc_html( $category ); ?></span>
                        <?php endif; ?>
                        <h2 class="portfolio-card__title"><?php the_title(); ?></h2>
                        <?php if ( $client ) : ?>
                            <span class="portfolio-card__client">
                                <?php echo esc_html( $client ); ?><?php echo $year ? ' · ' . esc_html( $year ) : ''; ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="portfolio-card__arrow" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17l10-10M7 7h10v10"/></svg>
                    </div>

                </a>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>

            <!-- Paginación -->
            <?php if ( $portfolio_query->max_num_pages > 1 ) : ?>
            <div class="portfolio-pagination" data-animate>
                <?php
                echo paginate_links( [
                    'total'     => $portfolio_query->max_num_pages,
                    'current'   => $paged,
                    'format'    => '?paged=%#%',
                    'prev_text' => '&larr;',
                    'next_text' => '&rarr;',
                ] );
                ?>
            </div>
            <?php endif; ?>

            <?php else : ?>
            <div class="portfolio-empty" data-animate>
                <div class="portfolio-empty__icon" aria-hidden="true">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                </div>
                <p><?php esc_html_e( 'Próximamente publicaremos nuestros proyectos.', 'miau-marketing' ); ?></p>
            </div>
            <?php endif; ?>

        </div>
    </section>

    <!-- CTA -->
    <?php get_template_part( 'template-parts/sections/cta-final' ); ?>

</main>

<?php get_footer(); ?>
