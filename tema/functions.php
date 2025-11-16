<?php


if ( ! function_exists( 'theme_setup' ) ) {
    function theme_setup() {
        add_theme_support( 'title-tag' );


        function main_styles() {
            wp_enqueue_style( 'style', get_template_directory_uri() . '/style.css', array() );
        }
        add_action('wp_enqueue_scripts', 'main_styles');
    }
    add_action( 'after_setup_theme', 'theme_setup' );
    
}

// Registra il menu primario
register_nav_menus(array(
    'primary-menu' => 'Menu Principale'
));

// Carica gli script
function portfolio_scripts() {
    wp_enqueue_style('portfolio-style', get_stylesheet_uri());
    wp_enqueue_script('portfolio-js', get_template_directory_uri() . '/js/main.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'portfolio_scripts');