<?php
function ice_dream_enqueue() {
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        [],
        '5.3.3'
    );
    wp_enqueue_style(
        'ice-dream',
        get_stylesheet_uri(),
        [ 'bootstrap' ],
        '1.0.0'
    );
    wp_enqueue_script(
        'bootstrap-bundle',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.3',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'ice_dream_enqueue' );

function ice_dream_setup() {
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'ice_dream_setup' );

function ice_dream_pattern_category( $categories ) {
    $categories[] = [
        'slug'  => 'ice-dream',
        'label' => __( 'Ice Dream by NXTWRKS', 'ice-dream' ),
    ];
    return $categories;
}
add_filter( 'block_categories_all', 'ice_dream_pattern_category' );

function ice_dream_widgets() {
    register_sidebar( [
        'name'          => __( 'Right Sidebar', 'ice-dream' ),
        'id'            => 'sidebar-right',
        'description'   => __( 'Widgets for the right-column page template.', 'ice-dream' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ] );
    register_sidebar( [
        'name'          => __( 'Left Sidebar', 'ice-dream' ),
        'id'            => 'sidebar-left',
        'description'   => __( 'Widgets for the left-column page template.', 'ice-dream' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ] );
}
add_action( 'widgets_init', 'ice_dream_widgets' );
