<?php
require_once __DIR__ . '/vendor/autoload.php';
use ScssPhp\ScssPhp\Compiler;

// Theme setup
function minimal_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption']);
}
add_action('after_setup_theme', 'minimal_theme_setup');

// Enqueue scripts and compile SCSS
function minimal_theme_scripts() {
    // Compile SCSS
    $scss = new Compiler();
    $scss->setFormatter('ScssPhp\ScssPhp\Formatter\Compressed');
    $input_scss = file_get_contents(get_template_directory() . '/assets/scss/main.scss');
    $css = $scss->compile($input_scss);
    file_put_contents(get_template_directory() . '/assets/css/main.css', $css);

    // Enqueue styles and scripts
    wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');
    wp_enqueue_style('minimal-style', get_template_directory_uri() . '/assets/css/main.css');
    wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js', [], null, true);
    wp_enqueue_script('minimal-js', get_template_directory_uri() . '/assets/js/main.js', [], '1.0', true);
}
add_action('wp_enqueue_scripts', 'minimal_theme_scripts');

// ACF custom styles
function acf_custom_styles() {
    $primary_color = get_field('primary_color', 'option') ?: '#007bff';
    echo "<style>
        :root { --primary-color: {$primary_color}; }
        body { background-color: var(--primary-color); }
    </style>";
}
add_action('wp_head', 'acf_custom_styles');