<?php

// Enqueue styles and scripts
function mytheme_enqueue() {
    wp_enqueue_style('mytheme-style', get_template_directory_uri() . '/assets/css/style.css', [], '1.0');
    wp_enqueue_style('mytheme-layout', get_template_directory_uri() . '/assets/css/layout.css', [], '1.0');
    // wp_enqueue_script('mytheme-script', get_template_directory_uri() . '/assets/js/main.js', [], '1.0', true);
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue');

// Theme supports
function mytheme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);

    // Register navigation menus
    register_nav_menus([
        'primary' => __('Primary Menu', 'mytheme'),
        'footer'  => __('Footer Menu', 'mytheme'),
    ]);
}
add_action('after_setup_theme', 'mytheme_setup');
