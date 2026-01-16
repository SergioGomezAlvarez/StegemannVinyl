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
