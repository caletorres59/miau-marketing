<?php get_header(); ?>

<main id="main-content" class="site-main">
    <?php if ( have_posts() ) : ?>
        <div class="archive-grid">
            <?php while ( have_posts() ) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </article>
            <?php endwhile; ?>
        </div>
        <?php the_posts_navigation(); ?>
    <?php else : ?>
        <p><?php esc_html_e( 'No se encontraron resultados.', 'custom-cale-ecommerce' ); ?></p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
