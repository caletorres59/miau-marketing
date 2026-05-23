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

function miau_portfolio_icon( string $slug ): string {
    $map = [
        'branding'    => '<path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>',
        'identidad'   => '<path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>',
        'diseno'      => '<path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>',
        'marketing'   => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
        'publicidad'  => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
        'google'      => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
        'redes'       => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'web'         => '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>',
        'desarrollo'  => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
        'ecommerce'   => '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        'tienda'      => '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        'woocommerce' => '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        'seo'         => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
    ];

    foreach ( $map as $key => $path ) {
        if ( str_contains( $slug, $key ) ) return $path;
    }

    return '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>';
}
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
                $ext_url  = get_field( 'project_url' );
                $link     = $ext_url ?: get_permalink();
                $is_ext   = (bool) $ext_url;
                $terms    = get_the_terms( get_the_ID(), 'portfolio_category' );
                $category = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : '';
                $cat_slug = $terms && ! is_wp_error( $terms ) ? $terms[0]->slug : '';
                $icon     = miau_portfolio_icon( $cat_slug );
            ?>
            <a href="<?php echo esc_url( $link ); ?>"
               <?php echo $is_ext ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
               class="portfolio-card portfolio-card--minimal">

                <div class="portfolio-card__icon-box" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><?php echo $icon; ?></svg>
                </div>

                <?php if ( $category ) : ?>
                    <span class="portfolio-card__tag"><?php echo esc_html( $category ); ?></span>
                <?php endif; ?>

                <h3 class="portfolio-card__title"><?php the_title(); ?></h3>

                <?php if ( $client ) : ?>
                    <span class="portfolio-card__client">
                        <?php echo esc_html( $client ); ?><?php echo $year ? ' · ' . esc_html( $year ) : ''; ?>
                    </span>
                <?php endif; ?>

                <div class="portfolio-card__cta-row">
                    <span><?php esc_html_e( 'Ver proyecto', 'miau-marketing' ); ?></span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>

            </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>

    </div>
</section>
