<?php

function stegemann_vinyl_assets() {
    wp_enqueue_style(
        'stegemann-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'stegemann_vinyl_assets');

function stegemann_vinyl_setup() {
    register_nav_menus([
        'main-menu' => __('Main Menu', 'stegemann-vinyl')
    ]);
}
add_action('after_setup_theme', 'stegemann_vinyl_setup');


/**
 * Register Product Post Type
 */
function stegemann_register_product_cpt() {

    register_post_type('product', [
        'labels' => [
            'name'          => 'Products',
            'singular_name' => 'Product',
        ],
        'public'        => true,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-album',
        'supports'      => ['title', 'editor', 'thumbnail'],
        'rewrite'       => ['slug' => 'products'],
        'show_in_rest'  => true, // Gutenberg support
    ]);
}

add_action('init', 'stegemann_register_product_cpt');
