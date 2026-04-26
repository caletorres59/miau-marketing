<?php
$settings_id = mm_get_settings_page_id();
$whatsapp    = $settings_id ? get_field( 'site_whatsapp', $settings_id ) : '';
$cta_text    = $settings_id ? get_field( 'site_cta_text', $settings_id ) : __( 'Hablemos', 'miau-marketing' );
$cta_msg     = $settings_id ? get_field( 'site_cta_msg', $settings_id ) : '';
$whatsapp_url = $whatsapp
    ? 'https://wa.me/' . preg_replace( '/\D/', '', $whatsapp ) . ( $cta_msg ? '?text=' . rawurlencode( $cta_msg ) : '' )
    : '';
?>

<div class="scroll-progress" aria-hidden="true"></div>

<nav class="site-nav" aria-label="<?php esc_attr_e( 'Navegación principal', 'miau-marketing' ); ?>">
    <div class="site-nav__container">

        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-nav__logo">
            <?php
            if ( has_custom_logo() ) :
                the_custom_logo();
            else :
                echo '<span class="site-nav__logo-text">Miau<strong>Marketing</strong></span>';
            endif;
            ?>
        </a>

        <?php
        wp_nav_menu( [
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'site-nav__menu',
            'fallback_cb'    => false,
        ] );
        ?>

        <div class="site-nav__actions">
            <?php if ( function_exists( 'pll_the_languages' ) ) : ?>
                <div class="site-nav__lang">
                    <?php pll_the_languages( [ 'show_flags' => 0, 'show_names' => 1, 'dropdown' => 0 ] ); ?>
                </div>
            <?php endif; ?>

            <?php if ( $whatsapp_url ) : ?>
                <a href="<?php echo esc_url( $whatsapp_url ); ?>"
                   class="site-nav__cta btn btn--accent"
                   target="_blank"
                   rel="noopener noreferrer">
                    <?php echo esc_html( $cta_text ); ?>
                </a>
            <?php endif; ?>

            <button class="site-nav__toggle" aria-label="<?php esc_attr_e( 'Abrir menú', 'miau-marketing' ); ?>" aria-expanded="false" aria-controls="mobile-menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

    </div>

    <div class="site-nav__mobile" id="mobile-menu" aria-hidden="true">
        <?php
        wp_nav_menu( [
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'site-nav__mobile-menu',
            'fallback_cb'    => false,
        ] );
        ?>
        <?php if ( $whatsapp_url ) : ?>
            <a href="<?php echo esc_url( $whatsapp_url ); ?>" class="btn btn--accent site-nav__mobile-cta" target="_blank" rel="noopener noreferrer">
                <?php echo esc_html( $cta_text ); ?>
            </a>
        <?php endif; ?>
    </div>
</nav>
