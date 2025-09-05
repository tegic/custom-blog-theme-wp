<?php
if (!defined('ABSPATH')){
    exit;
}

function first_custom_theme_enqueue_styles() {
    wp_enqueue_style( 'main-style', get_stylesheet_uri() );


        wp_enqueue_style( 'bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css', array(), '5.3.2' );

    if (is_single()){
        wp_enqueue_style('single-style', get_template_directory_uri() . '/single.css' );
    }

}

add_action('wp_enqueue_scripts', 'first_custom_theme_enqueue_styles');


function first_custom_theme_enqueue_scripts() {
    wp_enqueue_script('jquery');
}

add_action('wp_enqueue_scripts', 'first_custom_theme_enqueue_scripts');

function custom_excerpt_by_symbols($symbols_limit = 10){
    $excerpt = get_the_excerpt();
    $excerpt = wp_strip_all_tags($excerpt);
    if (empty($excerpt)){
        return 'Learn MORE about this post!';
    }
    if (mb_strlen($excerpt, 'UTF-8') > $char_limit){
        $excerpt = mb_substr($excerpt, 0, $symbols_limit) . "...";
    }
    return $excerpt;
}


?>