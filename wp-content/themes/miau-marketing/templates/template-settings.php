<?php
/**
 * Template Name: Configuración de la Tienda
 */

defined( 'ABSPATH' ) || exit;

// Esta página no se muestra en el frontend.
// Solo sirve para almacenar la configuración global via ACF.
get_header();
?>
<main id="main-content" class="site-main">
    <div class="container section">
        <p><?php esc_html_e( 'Página de configuración interna.', 'custom-cale-ecommerce' ); ?></p>
    </div>
</main>
<?php get_footer(); ?>
