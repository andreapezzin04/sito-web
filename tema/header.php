<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
    <div class="header-container">
        <!-- Logo -->
        <div class="site-logo">
            <?php
            if (has_custom_logo()) {
                the_custom_logo();
            } else {
                echo '<a href="' . home_url('/') . '">' . bloginfo('name') . '</a>';
            }
            ?>
        </div>

        <!-- Menu Hamburger Toggle -->
        <button class="menu-toggle" aria-label="Toggle Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Navigazione Principale -->
        <nav class="site-nav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary-menu',
                'menu_class'     => 'nav-menu',
                'fallback_cb'    => 'wp_page_menu',
                'depth'          => 2
            ));
            ?>
        </nav>

        <!-- CTA Button -->
        <div class="header-cta">
            <a href="<?php echo home_url('/contatti'); ?>" class="btn-primary">Contattami</a>
        </div>
    </div>
</header>
