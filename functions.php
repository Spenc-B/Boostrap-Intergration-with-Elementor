<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action('wp_enqueue_scripts', function() {

    wp_enqueue_style(
        'hello-elementor',
        get_template_directory_uri() . '/style.css'
    );

    wp_enqueue_style(
        'hello-elementor-child',
        get_stylesheet_uri(),
        ['hello-elementor'],
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'bootstrap',
        get_stylesheet_directory_uri() . '/assets/css/bootstrap.min.css',
        [],
        '5.3'
    );

    wp_enqueue_script(
        'bootstrap',
        get_stylesheet_directory_uri() . '/assets/js/bootstrap.bundle.min.js',
        ['jquery'],
        '5.3',
        true
    );

});
