<?php
/**
 * CAMPETRA Child Theme Functions
 * Enqueues assets, registers Custom Post Types, adds Technical SEO & Security headers.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Enqueue Parent & Child Styles + Deferred JS
 */
function campetra_enqueue_assets() {
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->parent()->get( 'Version' )
    );

    wp_enqueue_style(
        'campetra-child-style',
        get_stylesheet_uri(),
        array( 'parent-style' ),
        filemtime( get_stylesheet_directory() . '/style.css' )
    );

    wp_enqueue_script(
        'campetra-main-js',
        get_stylesheet_directory_uri() . '/assets/js/main.js',
        array(),
        filemtime( get_stylesheet_directory() . '/assets/js/main.js' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'campetra_enqueue_assets' );

/**
 * 2. Theme Supports (Elementor, WooCommerce, HTML5, Title Tag)
 */
function campetra_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'campetra_theme_setup' );

/**
 * 3. Register Custom Post Type: Digital Solutions / Portfolio
 */
function campetra_register_cpts() {
    register_post_type(
        'campetra_solution',
        array(
            'labels'       => array(
                'name'          => __( 'Soluções Digitais', 'campetra-child' ),
                'singular_name' => __( 'Solução Digital', 'campetra-child' ),
            ),
            'public'       => true,
            'has_archive'  => true,
            'show_in_rest' => true,
            'menu_icon'    => 'dashicons-portfolio',
            'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'rewrite'      => array( 'slug' => 'solucoes' ),
        )
    );
}
add_action( 'init', 'campetra_register_cpts' );

/**
 * 4. Technical SEO: Meta Description & JSON-LD Structured Data
 */
function campetra_inject_seo_schema() {
    $site_name = esc_html( get_bloginfo( 'name' ) );
    $site_url  = esc_url( home_url( '/' ) );
    $desc      = is_singular() && has_excerpt()
        ? wp_strip_all_tags( get_the_excerpt() )
        : get_bloginfo( 'description' );

    echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url( get_permalink() ) . '">' . "\n";

    $schema = array(
        '@context' => 'https://schema.org',
        '@type'    => 'Organization',
        'name'     => $site_name,
        'url'      => $site_url,
    );
    echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>' . "\n";
}
add_action( 'wp_head', 'campetra_inject_seo_schema', 5 );

/**
 * 5. Security Hardening
 */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'xmlrpc_enabled', '__return_false' );
