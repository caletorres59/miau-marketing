<?php
/**
 * Template Name: Contacto
 */
get_header();

$settings_id = mm_get_settings_page_id();
$whatsapp    = $settings_id ? get_field( 'site_whatsapp',  $settings_id ) : '';
$email       = $settings_id ? get_field( 'site_email',     $settings_id ) : '';
$address     = $settings_id ? get_field( 'site_address',   $settings_id ) : '';
$instagram   = $settings_id ? get_field( 'site_instagram', $settings_id ) : '';
$cta_msg     = $settings_id ? get_field( 'site_cta_msg',   $settings_id ) : 'Hola MiauMarketing, quiero información sobre sus servicios.';
$wa_url      = $whatsapp
    ? 'https://wa.me/' . preg_replace( '/\D/', '', $whatsapp ) . '?text=' . rawurlencode( $cta_msg )
    : '';
$ig_url = $instagram ? 'https://instagram.com/' . ltrim( $instagram, '@' ) : '';

// Hero
$hero_title    = get_field( 'con_hero_title' )    ?: 'Cuéntanos sobre';
$hero_title_em = get_field( 'con_hero_title_em' ) ?: 'tu proyecto';
$hero_subtitle = get_field( 'con_hero_subtitle' ) ?: 'Sin tecnicismos ni compromisos. Solo una conversación honesta sobre cómo podemos ayudarte a crecer.';

// Formulario
$form_title = get_field( 'con_form_title' ) ?: 'Envíanos un mensaje';
$form_desc  = get_field( 'con_form_desc' )  ?: 'Te respondemos en menos de 24 horas.';

// Trust badges
$trust_1 = get_field( 'con_trust_1' ) ?: 'Respuesta en menos de 24 horas';
$trust_2 = get_field( 'con_trust_2' ) ?: 'Primera consulta sin costo';
$trust_3 = get_field( 'con_trust_3' ) ?: 'Sin contratos de permanencia';

$servicio_map = [
    'landing-page'      => 'Landing Page',
    'ecommerce'         => 'E-commerce',
    'corporativa'       => 'Página Corporativa',
    'desarrollo-medida' => 'Desarrollo a Medida',
    'reingenieria'      => 'Reingeniería Web',
    'mantenimiento'     => 'Administración Mensual',
    'marketing-digital' => 'Marketing Digital',
];
$servicio_slug  = isset( $_GET['servicio'] ) ? sanitize_key( $_GET['servicio'] ) : '';
$servicio_label = $servicio_map[ $servicio_slug ] ?? '';
?>

<main id="main-content" class="site-main contact-page">

    <!-- Hero interno -->
    <section class="page-hero">
        <div class="container">
            <span class="label" data-animate><?php esc_html_e( 'Hablemos', 'miau-marketing' ); ?></span>
            <h1 class="page-hero__title" data-animate data-delay="0.1">
                <?php echo esc_html( $hero_title ); ?><br>
                <em><?php echo esc_html( $hero_title_em ); ?></em>
            </h1>
            <p class="page-hero__subtitle" data-animate data-delay="0.2">
                <?php echo esc_html( $hero_subtitle ); ?>
            </p>
        </div>
    </section>

    <!-- Contacto: formulario + info -->
    <section class="section contact-section">
        <div class="container">
            <div class="contact-grid">

                <!-- Formulario CF7 -->
                <div class="contact-form" data-animate>
                    <h2 class="contact-form__title"><?php echo esc_html( $form_title ); ?></h2>
                    <p class="contact-form__desc"><?php echo esc_html( $form_desc ); ?></p>

                    <?php if ( $servicio_label ) : ?>
                    <div class="contact-service-chip">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        <?php esc_html_e( 'Servicio de interés:', 'miau-marketing' ); ?>
                        <strong><?php echo esc_html( $servicio_label ); ?></strong>
                    </div>
                    <?php endif; ?>

                    <?php if ( function_exists( 'wpcf7_contact_form' ) ) :
                        echo do_shortcode( '[contact-form-7 id="33" title="Contacto"]' );
                    else : ?>
                        <div class="contact-form__placeholder">
                            <p><?php esc_html_e( 'Activa el plugin Contact Form 7 e inserta el shortcode del formulario aquí.', 'miau-marketing' ); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ( $servicio_label ) : ?>
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var f = document.querySelector('input[name="your-subject"]');
                        if (f) f.value = <?php echo wp_json_encode( $servicio_label ); ?>;
                    });
                    </script>
                    <?php endif; ?>
                </div>

                <!-- Info de contacto -->
                <div class="contact-info" data-animate data-delay="0.15">

                    <?php if ( $wa_url ) : ?>
                    <a href="<?php echo esc_url( $wa_url ); ?>" class="contact-info__card contact-info__card--whatsapp" target="_blank" rel="noopener noreferrer">
                        <div class="contact-info__icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </div>
                        <div>
                            <span class="contact-info__label"><?php esc_html_e( 'WhatsApp', 'miau-marketing' ); ?></span>
                            <span class="contact-info__value">+<?php echo esc_html( preg_replace( '/\D/', '', $whatsapp ) ); ?></span>
                        </div>
                        <svg class="contact-info__arrow" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17l10-10M7 7h10v10"/></svg>
                    </a>
                    <?php endif; ?>

                    <?php if ( $email ) : ?>
                    <a href="mailto:<?php echo esc_attr( $email ); ?>" class="contact-info__card">
                        <div class="contact-info__icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <div>
                            <span class="contact-info__label"><?php esc_html_e( 'Email', 'miau-marketing' ); ?></span>
                            <span class="contact-info__value"><?php echo esc_html( $email ); ?></span>
                        </div>
                        <svg class="contact-info__arrow" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17l10-10M7 7h10v10"/></svg>
                    </a>
                    <?php endif; ?>

                    <?php if ( $ig_url ) : ?>
                    <a href="<?php echo esc_url( $ig_url ); ?>" class="contact-info__card" target="_blank" rel="noopener noreferrer">
                        <div class="contact-info__icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        </div>
                        <div>
                            <span class="contact-info__label">Instagram</span>
                            <span class="contact-info__value">@<?php echo esc_html( ltrim( $instagram, '@' ) ); ?></span>
                        </div>
                        <svg class="contact-info__arrow" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17l10-10M7 7h10v10"/></svg>
                    </a>
                    <?php endif; ?>

                    <?php if ( $address ) : ?>
                    <div class="contact-info__card contact-info__card--static">
                        <div class="contact-info__icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <span class="contact-info__label"><?php esc_html_e( 'Ubicación', 'miau-marketing' ); ?></span>
                            <span class="contact-info__value"><?php echo esc_html( $address ); ?></span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Trust badges -->
                    <div class="contact-trust">
                        <?php foreach ( [ $trust_1, $trust_2, $trust_3 ] as $trust ) : if ( $trust ) : ?>
                        <div class="contact-trust__item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#B8603D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            <?php echo esc_html( $trust ); ?>
                        </div>
                        <?php endif; endforeach; ?>
                    </div>

                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
