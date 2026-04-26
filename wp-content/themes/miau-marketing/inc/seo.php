<?php

defined( 'ABSPATH' ) || exit;

// ============================================
// Open Graph + Twitter Card
// Yoast maneja la mayoría — esto cubre gaps
// ============================================
function mm_seo_meta_tags() {
    if ( ! is_singular() && ! is_front_page() ) return;

    global $post;

    $og_image = '';
    if ( has_post_thumbnail() ) {
        $og_image = get_the_post_thumbnail_url( $post, 'large' );
    } elseif ( function_exists( 'get_custom_logo' ) ) {
        $logo_id  = get_theme_mod( 'custom_logo' );
        $logo_src = wp_get_attachment_image_src( $logo_id, 'full' );
        if ( $logo_src ) {
            $og_image = $logo_src[0];
        }
    }

    if ( $og_image ) :
    ?>
    <meta property="og:image" content="<?php echo esc_url( $og_image ); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="<?php echo esc_url( $og_image ); ?>">
    <?php
    endif;

    $og_type = is_singular( 'portfolio' ) ? 'article' : ( is_front_page() ? 'website' : 'article' );
    echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">' . "\n";
}
add_action( 'wp_head', 'mm_seo_meta_tags', 5 );

// ============================================
// Schema.org — Organización (front page)
// ============================================
function mm_organization_schema() {
    if ( ! is_front_page() ) return;

    $settings_id = mm_get_settings_page_id();
    $whatsapp    = $settings_id ? get_field( 'site_whatsapp', $settings_id ) : '';
    $email       = $settings_id ? get_field( 'site_email', $settings_id ) : '';

    $schema = [
        '@context' => 'https://schema.org',
        '@type'    => 'ProfessionalService',
        'name'     => get_bloginfo( 'name' ),
        'url'      => home_url( '/' ),
        'logo'     => [
            '@type' => 'ImageObject',
            'url'   => ( get_theme_mod( 'custom_logo' ) )
                ? wp_get_attachment_url( get_theme_mod( 'custom_logo' ) )
                : '',
        ],
        'description' => get_bloginfo( 'description' ),
    ];

    if ( $whatsapp ) {
        $schema['telephone'] = $whatsapp;
    }
    if ( $email ) {
        $schema['email'] = $email;
    }

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'mm_organization_schema' );

// ============================================
// Schema.org — Servicio (páginas de servicios)
// ============================================
function mm_service_schema() {
    if ( ! is_page( [ 'marketing', 'marketing-digital', 'desarrollo-web', 'web-development' ] ) ) return;

    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Service',
        'name'        => get_the_title(),
        'description' => get_the_excerpt(),
        'provider'    => [
            '@type' => 'Organization',
            'name'  => get_bloginfo( 'name' ),
            'url'   => home_url( '/' ),
        ],
        'url' => get_permalink(),
    ];

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'mm_service_schema' );

remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
