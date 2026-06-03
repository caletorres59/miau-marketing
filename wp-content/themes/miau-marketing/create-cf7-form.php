<?php
/**
 * Crea el formulario CF7 de Contacto — ejecutar una sola vez via WP-CLI:
 * docker compose exec wordpress wp --allow-root eval-file /var/www/html/wp-content/themes/miau-marketing/create-cf7-form.php
 */

$existing = get_posts([
    'post_type'   => 'wpcf7_contact_form',
    'post_status' => 'publish',
    'numberposts' => 1,
]);

if ( $existing ) {
    $form = $existing[0];
    $current = get_post_meta( $form->ID, '_form', true );
    // Actualizar si no tiene el campo your-subject
    if ( strpos( $current, 'your-subject' ) === false ) {
        $form_content = '[text* your-name placeholder "Tu nombre"]
[email* your-email placeholder "Tu email"]
[tel your-phone placeholder "Teléfono (opcional)"]
[text your-subject class:cf7-hidden]
[textarea* your-message placeholder "Cuéntanos sobre tu proyecto..." rows:5]
[submit "Enviar mensaje"]';
        update_post_meta( $form->ID, '_form', $form_content );
        echo 'Formulario actualizado (ID ' . $form->ID . ')' . PHP_EOL;
    } else {
        echo 'Formulario ya configurado (ID ' . $form->ID . ')' . PHP_EOL;
    }
    return;
}

$form_content = '[text* your-name placeholder "Tu nombre"]
[email* your-email placeholder "Tu email"]
[tel your-phone placeholder "Teléfono (opcional)"]
[text your-subject class:cf7-hidden]
[textarea* your-message placeholder "Cuéntanos sobre tu proyecto..." rows:5]
[submit "Enviar mensaje"]';

$mail = [
    'active'             => true,
    'recipient'          => get_option( 'admin_email' ),
    'subject'            => '[MiauMarketing] [your-subject]',
    'sender'             => 'MiauMarketing <noreply@miaumarketing.com>',
    'body'               => "De: [your-name] <[your-email]>\nTeléfono: [your-phone]\nAsunto: [your-subject]\n\nMensaje:\n[your-message]",
    'additional_headers' => 'Reply-To: [your-email]',
    'attachments'        => '',
    'use_html'           => false,
    'exclude_blank'      => false,
];

$id = wp_insert_post([
    'post_type'   => 'wpcf7_contact_form',
    'post_status' => 'publish',
    'post_title'  => 'Contacto',
    'post_name'   => 'contact-form',
]);

update_post_meta( $id, '_form', $form_content );
update_post_meta( $id, '_mail', $mail );
update_post_meta( $id, '_locale', 'es_ES' );

echo 'Formulario creado (ID ' . $id . ')' . PHP_EOL;
echo 'Shortcode: [contact-form-7 id="' . $id . '" title="Contacto"]' . PHP_EOL;
