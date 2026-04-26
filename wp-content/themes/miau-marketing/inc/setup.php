<?php

defined( 'ABSPATH' ) || exit;

function mm_theme_setup() {
    load_theme_textdomain( 'miau-marketing', MM_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );

    register_nav_menus( [
        'primary' => __( 'Menú principal', 'miau-marketing' ),
        'footer'  => __( 'Menú footer', 'miau-marketing' ),
    ] );

    add_image_size( 'mm-hero',      1920, 1080, true );
    add_image_size( 'mm-portfolio', 800,  600,  true );
    add_image_size( 'mm-card',      600,  450,  true );
    add_image_size( 'mm-thumb',     400,  300,  true );
    add_image_size( 'mm-avatar',    200,  200,  true );
}
add_action( 'after_setup_theme', 'mm_theme_setup' );

function mm_cleanup_wp_head() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'wp_head', 'wp_generator' );
    remove_action( 'wp_head', 'rsd_link' );
    remove_action( 'wp_head', 'wlwmanifest_link' );
    remove_action( 'wp_head', 'wp_shortlink_wp_head' );
    remove_action( 'wp_head', 'rest_output_link_wp_head' );
    remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
}
add_action( 'init', 'mm_cleanup_wp_head' );

function mm_dequeue_unused_scripts() {
    if ( ! is_admin() ) {
        wp_dequeue_style( 'classic-themes' );
    }
}
add_action( 'wp_enqueue_scripts', 'mm_dequeue_unused_scripts', 20 );

/**
 * Helper: obtiene el ID de la página de configuración global.
 */
function mm_get_settings_page_id() {
    $pages = get_pages( [
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'templates/template-settings.php',
        'number'     => 1,
    ] );
    return ! empty( $pages ) ? $pages[0]->ID : null;
}
