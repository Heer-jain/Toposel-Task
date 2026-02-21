<?php
define( 'THEME_VERSION', '1.0.2' ); 

function toposeltheme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'toposeltheme' ),
    ) );

    add_image_size( 'product-thumb', 160, 200, true ); 
}
add_action('after_setup_theme', 'toposeltheme_setup');

function toposeltheme_enqueue_styles() {
    wp_enqueue_style( 'toposeltheme-style', get_stylesheet_uri(), array(), THEME_VERSION );
}
add_action('wp_enqueue_scripts', 'toposeltheme_enqueue_styles');