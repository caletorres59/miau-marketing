<?php

defined( 'ABSPATH' ) || exit;

// ============================================
// CPT: Portfolio
// ============================================
function mm_register_cpt_portfolio() {
    $labels = [
        'name'               => __( 'Portafolio', 'miau-marketing' ),
        'singular_name'      => __( 'Proyecto', 'miau-marketing' ),
        'add_new'            => __( 'Nuevo proyecto', 'miau-marketing' ),
        'add_new_item'       => __( 'Añadir proyecto', 'miau-marketing' ),
        'edit_item'          => __( 'Editar proyecto', 'miau-marketing' ),
        'all_items'          => __( 'Todos los proyectos', 'miau-marketing' ),
        'search_items'       => __( 'Buscar proyectos', 'miau-marketing' ),
        'not_found'          => __( 'No se encontraron proyectos', 'miau-marketing' ),
    ];

    register_post_type( 'portfolio', [
        'labels'        => $labels,
        'public'        => true,
        'has_archive'   => true,
        'rewrite'       => [ 'slug' => 'portafolio' ],
        'supports'      => [ 'title', 'thumbnail', 'excerpt' ],
        'menu_icon'     => 'dashicons-portfolio',
        'show_in_rest'  => false,
        'menu_position' => 5,
    ] );
}
add_action( 'init', 'mm_register_cpt_portfolio' );

// ============================================
// Taxonomía: Categoría de portafolio
// ============================================
function mm_register_portfolio_category() {
    register_taxonomy( 'portfolio_category', 'portfolio', [
        'labels'        => [
            'name'          => __( 'Categorías', 'miau-marketing' ),
            'singular_name' => __( 'Categoría', 'miau-marketing' ),
        ],
        'hierarchical'  => true,
        'public'        => true,
        'rewrite'       => [ 'slug' => 'portafolio/categoria' ],
        'show_in_rest'  => false,
    ] );
}
add_action( 'init', 'mm_register_portfolio_category' );
