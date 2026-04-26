<?php
$settings_id = mm_get_settings_page_id();
$whatsapp    = $settings_id ? get_field( 'site_whatsapp',  $settings_id ) : '';
$instagram   = $settings_id ? get_field( 'site_instagram', $settings_id ) : '';
$linkedin    = $settings_id ? get_field( 'site_linkedin',  $settings_id ) : '';
$address     = $settings_id ? get_field( 'site_address',   $settings_id ) : '';
$email       = $settings_id ? get_field( 'site_email',     $settings_id ) : '';
$cta_msg     = $settings_id ? get_field( 'site_cta_msg',   $settings_id ) : '';

$whatsapp_url = $whatsapp
    ? 'https://wa.me/' . preg_replace( '/\D/', '', $whatsapp ) . ( $cta_msg ? '?text=' . rawurlencode( $cta_msg ) : '' )
    : '';
$instagram_url = $instagram
    ? 'https://instagram.com/' . ltrim( $instagram, '@' )
    : '';
?>

<div class="site-footer__inner">
    <div class="site-footer__top">

        <div class="site-footer__brand">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-footer__logo">
                <?php
                if ( has_custom_logo() ) :
                    the_custom_logo();
                else :
                    bloginfo( 'name' );
                endif;
                ?>
            </a>
            <p class="site-footer__tagline"><?php bloginfo( 'description' ); ?></p>

            <?php if ( $email || $address || $whatsapp ) : ?>
            <ul class="site-footer__contact">
                <?php if ( $whatsapp ) : ?>
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.67A2 2 0 012 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    <a href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer">+<?php echo esc_html( preg_replace( '/\D/', '', $whatsapp ) ); ?></a>
                </li>
                <?php endif; ?>
                <?php if ( $email ) : ?>
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
                </li>
                <?php endif; ?>
                <?php if ( $address ) : ?>
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <span><?php echo esc_html( $address ); ?></span>
                </li>
                <?php endif; ?>
            </ul>
            <?php endif; ?>
        </div>

        <div class="site-footer__nav">
            <?php
            wp_nav_menu( [
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'site-footer__menu',
                'fallback_cb'    => false,
            ] );
            ?>
        </div>

        <?php if ( $whatsapp_url || $instagram_url ) : ?>
        <div class="site-footer__social">
            <p class="site-footer__social-title"><?php esc_html_e( 'Síguenos', 'miau-marketing' ); ?></p>
            <div class="site-footer__social-links">
                <?php if ( $whatsapp_url ) : ?>
                <a href="<?php echo esc_url( $whatsapp_url ); ?>" class="site-footer__social-link site-footer__social-link--whatsapp" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                </a>
                <?php endif; ?>
                <?php if ( $instagram_url ) : ?>
                <a href="<?php echo esc_url( $instagram_url ); ?>" class="site-footer__social-link site-footer__social-link--instagram" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                </a>
                <?php endif; ?>
                <?php if ( $linkedin ) : ?>
                <a href="<?php echo esc_url( $linkedin ); ?>" class="site-footer__social-link site-footer__social-link--linkedin" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <div class="site-footer__bottom">
        <p class="site-footer__copy">
            &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Todos los derechos reservados.', 'miau-marketing' ); ?>
        </p>
    </div>
</div>
