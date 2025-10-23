<?php
function slamhub_setup() {
    register_nav_menus(array(
        'main-menu' => __('Menu Principal', 'slamhub')
    ));
}
add_action('after_setup_theme', 'slamhub_setup');

function mon_theme_enqueue_styles() {
    wp_enqueue_style('mon-theme-style',
        get_stylesheet_uri(),
        array(),
        '1.0',
        'all');
}
add_action('wp_enqueue_scripts', 'mon_theme_enqueue_styles');

function add_class_to_href( $classes, $item ) {
    if ( in_array('current_page_item', $item->classes) ) {
        $classes['class'] = 'active';
    }
    return $classes;
}
add_filter( 'nav_menu_link_attributes', 'add_class_to_href', 10, 2 );