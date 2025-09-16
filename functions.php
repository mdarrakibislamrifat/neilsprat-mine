<?php
/**
 * Astra Child Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra Child
 * @since 1.0.0
 */

/**
 * Define Constants
 */
define( 'CHILD_THEME_ASTRA_CHILD_VERSION', '1.0.0' );

/**
 * Enqueue styles
 */
function child_enqueue_styles() {

	wp_enqueue_style( 'astra-child-theme-css', get_stylesheet_directory_uri() . '/style.css', array('astra-theme-css'), CHILD_THEME_ASTRA_CHILD_VERSION, 'all' );

}

add_action( 'wp_enqueue_scripts', 'child_enqueue_styles', 15 );



// Home css adding

function child_theme_enqueue_styles() {
    // Always include child theme style.css
    wp_enqueue_style('child-style', get_stylesheet_uri());

    // Luxury Page
    
        wp_enqueue_style(
            'home-css',
            get_stylesheet_directory_uri() . '/assets/css/home.css',
            array('child-style'),
            '1.0'
        );
}
add_action('wp_enqueue_scripts', 'child_theme_enqueue_styles');




//  Login page
function login_theme_enqueue_styles() {
    // Always include child theme style.css
    wp_enqueue_style('child-style', get_stylesheet_uri());

    // Luxury Page
        wp_enqueue_style(
            'login-css',
            get_stylesheet_directory_uri() . '/assets/css/login.css',
            array('child-style'),
            '1.0'
        );
    }

add_action('wp_enqueue_scripts', 'login_theme_enqueue_styles');



// signup page
function signup_theme_enqueue_styles() {
    // Always include child theme style.css
    wp_enqueue_style('child-style', get_stylesheet_uri());
   
        wp_enqueue_style(
            'signup',
            get_stylesheet_directory_uri() . '/assets/css/signup.css',
            array('child-style'),
            '1.0'
        );
    
}
add_action('wp_enqueue_scripts', 'signup_theme_enqueue_styles');
// ====about us style=====
function aboutus_theme_enqueue_styles() {
    wp_enqueue_style('child-style', get_stylesheet_uri());

    
        wp_enqueue_style(
            'aboutStyle',
            get_stylesheet_directory_uri() . '/assets/css/aboutStyle.css',
            array('child-style'),
            '1.0'
        );
    
}
add_action('wp_enqueue_scripts', 'aboutus_theme_enqueue_styles');


// shop page style

function shop_page_theme_enqueue_styles() {
    wp_enqueue_style('child-style', get_stylesheet_uri());

    
        wp_enqueue_style(
            'shop-page',
            get_stylesheet_directory_uri() . '/assets/css/shop-page.css',
            array('child-style'),
            '1.0'
        );
    
}
add_action('wp_enqueue_scripts', 'shop_page_theme_enqueue_styles');


// load font awesome

function fontsload_enqueue_scripts() {
    // Load Font Awesome from CDN
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css',
        array(),
        '6.5.0'
    );
}
add_action('wp_enqueue_scripts', 'fontsload_enqueue_scripts');


// single product page style

function single_product_theme_enqueue_styles() {
    wp_enqueue_style('child-style', get_stylesheet_uri());

    wp_enqueue_style(
        'single-product',
        get_stylesheet_directory_uri() . '/assets/css/single-product.css',
        array('child-style'),
        '1.0'
    );
}
add_action('wp_enqueue_scripts', 'single_product_theme_enqueue_styles');