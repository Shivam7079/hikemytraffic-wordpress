<?php
/**
 * HikeMyTraffic Child Theme Functions and Definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package hello-elementor-child
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue parent and child styles.
 */
function hello_elementor_child_enqueue_scripts() {
	// Parent theme style
	wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );

	// Child theme style (which overrides parent style and adds premium fonts)
	wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'parent-style' ), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_enqueue_scripts' );

/**
 * Register Navigation Menus.
 */
function hikemytraffic_register_menus() {
	register_nav_menus( array(
		'header-menu' => __( 'Header Navigation', 'hello-elementor-child' ),
		'footer-menu' => __( 'Footer Navigation', 'hello-elementor-child' ),
	) );
}
add_action( 'init', 'hikemytraffic_register_menus' );
