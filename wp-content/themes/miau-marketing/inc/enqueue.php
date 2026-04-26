<?php

defined( 'ABSPATH' ) || exit;

function mm_enqueue_scripts() {
    $main_css = MM_DIR . '/assets/dist/main.css';
    $app_css  = MM_DIR . '/assets/dist/app.css';
    $app_js   = MM_DIR . '/assets/dist/app.js';

    wp_enqueue_style(
        'mm-main',
        MM_URI . '/assets/dist/main.css',
        [],
        file_exists( $main_css ) ? filemtime( $main_css ) : MM_VERSION
    );

    wp_enqueue_style(
        'mm-app',
        MM_URI . '/assets/dist/app.css',
        [],
        file_exists( $app_css ) ? filemtime( $app_css ) : MM_VERSION
    );

    wp_enqueue_script(
        'mm-main',
        MM_URI . '/assets/dist/app.js',
        [],
        file_exists( $app_js ) ? filemtime( $app_js ) : MM_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'mm_enqueue_scripts' );

function mm_preload_assets() {
    $main_css = MM_DIR . '/assets/dist/main.css';
    $ver      = file_exists( $main_css ) ? filemtime( $main_css ) : MM_VERSION;
    echo '<link rel="preload" href="' . esc_url( MM_URI . '/assets/dist/main.css?ver=' . $ver ) . '" as="style">' . "\n";
    // Preconnect para Google Fonts
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'mm_preload_assets', 1 );
