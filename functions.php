<?php
/**
 * Ekatkova theme bootstrap.
 *
 * @package ekatkova
 */

if ( ! defined( 'EKATKOVA_VERSION' ) ) {
	define( 'EKATKOVA_VERSION', '1.0.0' );
}

/**
 * Theme setup.
 */
function ekatkova_setup() {
	load_theme_textdomain( 'ekatkova', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'align-wide' );

	register_nav_menus(
		array(
			'header-menu'      => esc_html__( 'Header menu', 'ekatkova' ),
			'footer-navigate'  => esc_html__( 'Footer — Navigate', 'ekatkova' ),
			'footer-discover'  => esc_html__( 'Footer — Discover', 'ekatkova' ),
		)
	);

	add_image_size( 'listing-card', 720, 540, true );
	add_image_size( 'listing-gallery', 1280, 960, true );
	add_image_size( 'hero-portrait', 640, 800, true );
	add_image_size( 'blog-card', 720, 432, true );
}
add_action( 'after_setup_theme', 'ekatkova_setup' );

/**
 * Editor iframe styles for block previews (scoped to .editor-styles-wrapper).
 *
 * @see https://developer.wordpress.org/reference/functions/add_editor_style/
 */
function ekatkova_editor_styles() {
	add_editor_style(
		array(
			'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Jost:wght@300;400;500;600&display=swap',
			'css/style.css',
			'css/editor-canvas.css',
		)
	);
}
add_action( 'after_setup_theme', 'ekatkova_editor_styles', 20 );

require get_template_directory() . '/inc/scripts.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/acf.php';
require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/init-cpt.php';
require get_template_directory() . '/inc/listings-import.php';
require get_template_directory() . '/inc/walkers.php';

/**
 * Run one-time content setup on theme activation.
 */
function ekatkova_theme_activation() {
	if ( get_option( 'ekatkova_setup_done' ) ) {
		flush_rewrite_rules();
		return;
	}
	require get_template_directory() . '/inc/setup-content.php';
	update_option( 'ekatkova_setup_done', 1 );
}
add_action( 'after_switch_theme', 'ekatkova_theme_activation' );
