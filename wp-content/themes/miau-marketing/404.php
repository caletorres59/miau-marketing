<?php get_header(); ?>

<main id="main-content" class="site-main">
    <section class="error-404">
        <h1><?php esc_html_e( 'Página no encontrada', 'custom-cale-ecommerce' ); ?></h1>
        <p><?php esc_html_e( 'La página que buscas no existe.', 'custom-cale-ecommerce' ); ?></p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <?php esc_html_e( 'Volver al inicio', 'custom-cale-ecommerce' ); ?>
        </a>
    </section>
</main>

<?php get_footer(); ?>
