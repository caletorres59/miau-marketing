<?php
/**
 * Configuración de correo saliente.
 * En desarrollo usa MailHog (docker service 'mailhog' en puerto 1025).
 * En producción define SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS en wp-config.php.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'phpmailer_init', function ( PHPMailer\PHPMailer\PHPMailer $phpmailer ) {
    $host = defined( 'SMTP_HOST' ) ? SMTP_HOST : 'mailhog';
    $port = defined( 'SMTP_PORT' ) ? SMTP_PORT : 1025;
    $user = defined( 'SMTP_USER' ) ? SMTP_USER : '';
    $pass = defined( 'SMTP_PASS' ) ? SMTP_PASS : '';

    $phpmailer->isSMTP();
    $phpmailer->Host       = $host;
    $phpmailer->Port       = $port;
    $phpmailer->SMTPAuth   = ! empty( $user );
    $phpmailer->Username   = $user;
    $phpmailer->Password   = $pass;
    $phpmailer->SMTPSecure = ( $port === 465 ) ? 'ssl' : ( ( $port === 587 ) ? 'tls' : '' );
    $phpmailer->From       = get_option( 'admin_email' );
    $phpmailer->FromName   = get_bloginfo( 'name' );
} );
