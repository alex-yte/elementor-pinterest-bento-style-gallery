<?php
/**
 * Plugin Name: Elementor Pinterest Like Gallery
 * Description: Плагин для создания галереи в стиле Pinterest с поддержкой видео
 * Version: 0.1.1
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'plugins_loaded', function () {

    if ( ! did_action( 'elementor/loaded' ) ) return;

    add_action( 'elementor/widgets/register', function( $widgets_manager ) {
        require_once __DIR__ . '/widgets/class-pinterest-like-gallery.php';
        $widgets_manager->register( new \PLG_Pinterest_Like_Gallery() );
    });

    add_action( 'elementor/frontend/after_register_scripts', function() {

        wp_register_script(
            'elementor-pinterest-like-gallery',
            plugin_dir_url( __FILE__ ) . 'assets/elementor-pinterest-like-gallery.js',
            [ 'elementor-frontend' ],
            '0.1.0',
            true
        );

        wp_register_style(
            'elementor-pinterest-like-gallery',
            plugin_dir_url( __FILE__ ) . 'assets/elementor-pinterest-like-gallery.css',
            [],
            '0.1.0'
        );
    });
});
