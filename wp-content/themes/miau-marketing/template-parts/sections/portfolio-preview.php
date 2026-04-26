<?php
$projects = new WP_Query( [
    'post_type'      => 'portfolio',
    'posts_per_page' => 3,
    'meta_query'     => [ [
        'key'     => 'port_featured',
        'value'   => '1',
        'compare' => '=',
    ] ],
] );

if ( ! $projects->have_posts() ) {
    $projects = new WP_Query( [
        'post_type'      => 'portfolio',
        'posts_per_page' => 3,
    ] );
}

if ( ! $projects->have_posts() ) return;
?>

<section class="section portfolio-section" aria-labelledby="portfolio-title">
    <div class="container">

        <div class="section-header section-header--row" data-animate>
            <div>
                <span class="label"><?php esc_html_e( 'Portafolio', 'miau-marketing' ); ?></span>
                <h2 class="section-title" id="portfolio-title"><?php esc_html_e( 'Trabajo que habla por sí solo', 'miau-marketing' ); ?></h2>
            </div>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ); ?>" class="btn btn--outline">
                <?php esc_html_e( 'Ver todos', 'miau-marketing' ); ?>
            </a>
        </div>

        <div class="portfolio-grid" data-animate-group>
            <?php while ( $projects->have_posts() ) : $projects->the_post();
                $client   = get_field( 'port_client' );
                $year     = get_field( 'port_year' );
                $terms    = get_the_terms( get_the_ID(), 'portfolio_category' );
                $category = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : '';
            ?>
                <a href="<?php the_permalink(); ?>" class="portfolio-card">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <img class="portfolio-card__image"
                             src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'mm-portfolio' ) ); ?>"
                             alt="<?php the_title_attribute(); ?>"
                             loading="lazy">
                    <?php else : ?>
                        <div class="portfolio-card__image portfolio-card__image--placeholder"></div>
                    <?php endif; ?>

                    <div class="portfolio-card__overlay">
                        <?php if ( $category ) : ?>
                            <span class="portfolio-card__tag"><?php echo esc_html( $category ); ?></span>
                        <?php endif; ?>
                        <h3 class="portfolio-card__title"><?php the_title(); ?></h3>
                        <?php if ( $client ) : ?>
                            <span class="portfolio-card__client"><?php echo esc_html( $client ); ?><?php echo $year ? ' · ' . esc_html( $year ) : ''; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="portfolio-card__arrow" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17l10-10M7 7h10v10"/></svg>
                    </div>
                </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>

    </div>
</section>
