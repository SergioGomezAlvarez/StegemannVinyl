<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <header class="site-header">
        <div class="container header-inner">
            <div class="logo">
                <a href="<?php echo home_url(); ?>">
                    <h1 class="logo-text">STEGEMANN VINYL</h1>
                </a>
            </div>

            <nav class="main-nav">
                <?php
                wp_nav_menu([
                    'theme_location' => 'main-menu',
                    'container' => false
                ]);
                ?>
            </nav>

            <a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="btn btn-outline">
                Contact
            </a>
        </div>
    </header>