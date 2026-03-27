<?php
// Funcție pentru înregistrarea meniului principal
function blog_culinar_meniu()
{
    register_nav_menus(array(
        'primary' => 'Meniu principal'
    ));
}
add_action('after_setup_theme', 'blog_culinar_meniu');
// Funcție pentru încărcarea stilurilor temei
function blog_culinar_styles()
{
    wp_enqueue_style(
        'one-theme-style',
        get_template_directory_uri() . '/style.css',
        array(),
        time()
    );
}
add_action('wp_enqueue_scripts', 'blog_culinar_styles');
