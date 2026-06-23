<?php
/**
 * Asset enqueue.
 *
 * @package ekatkova
 */

/**
 * Register shared theme styles (frontend only).
 */
function ekatkova_register_base_styles() {
	$uri  = get_template_directory_uri();
	$path = get_template_directory();

	if ( ! wp_style_is( 'ekatkova-fonts', 'registered' ) ) {
		wp_register_style(
			'ekatkova-fonts',
			'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Jost:wght@300;400;500;600&display=swap',
			array(),
			null
		);
	}

	$style_path = $path . '/css/style.css';
	if ( file_exists( $style_path ) && ! wp_style_is( 'ekatkova-style', 'registered' ) ) {
		wp_register_style(
			'ekatkova-style',
			$uri . '/css/style.css',
			array( 'ekatkova-fonts' ),
			filemtime( $style_path )
		);
	}
}

/**
 * Enqueue fonts and global theme CSS.
 */
function ekatkova_enqueue_base_styles() {
	ekatkova_register_base_styles();
	wp_enqueue_style( 'ekatkova-fonts' );

	if ( wp_style_is( 'ekatkova-style', 'registered' ) ) {
		wp_enqueue_style( 'ekatkova-style' );
	}
}

/**
 * Enqueue front-end assets.
 */
function ekatkova_enqueue_assets() {
	ekatkova_enqueue_base_styles();

	$uri  = get_template_directory_uri();
	$path = get_template_directory();

	wp_enqueue_style(
		'aos',
		'https://unpkg.com/aos@2.3.4/dist/aos.css',
		array(),
		'2.3.4'
	);

	$header_js = $path . '/js/site-header.js';
	if ( file_exists( $header_js ) ) {
		wp_enqueue_script(
			'ekatkova-site-header',
			$uri . '/js/site-header.js',
			array(),
			filemtime( $header_js ),
			true
		);
	}

	wp_enqueue_script(
		'aos',
		'https://unpkg.com/aos@2.3.4/dist/aos.js',
		array(),
		'2.3.4',
		true
	);

	$aos_js = $path . '/js/aos-init.js';
	if ( file_exists( $aos_js ) ) {
		wp_enqueue_script(
			'ekatkova-aos-init',
			$uri . '/js/aos-init.js',
			array( 'aos' ),
			filemtime( $aos_js ),
			true
		);
	}

	if ( is_singular( 'post' ) ) {
		$copy_js = $path . '/js/copy-link.js';
		if ( file_exists( $copy_js ) ) {
			wp_enqueue_script(
				'ekatkova-copy-link',
				$uri . '/js/copy-link.js',
				array(),
				filemtime( $copy_js ),
				true
			);
		}
	}

	if ( is_post_type_archive( 'listing' ) || is_tax( 'listing-type' ) || is_tax( 'neighbourhood' ) ) {
		$filter_js = $path . '/js/listings-filter.js';
		if ( file_exists( $filter_js ) ) {
			wp_enqueue_script(
				'ekatkova-listings-filter',
				$uri . '/js/listings-filter.js',
				array(),
				filemtime( $filter_js ),
				true
			);
			wp_localize_script(
				'ekatkova-listings-filter',
				'ekListingsFilter',
				array(
					'archiveUrl' => get_post_type_archive_link( 'listing' ) ?: home_url( '/listings/' ),
				)
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'ekatkova_enqueue_assets' );

/**
 * Minimal admin chrome tweaks for ek/* blocks in Gutenberg (not global theme CSS).
 */
function ekatkova_enqueue_block_editor_assets() {
	$path = get_template_directory() . '/css/editor-admin.css';
	if ( ! file_exists( $path ) ) {
		return;
	}

	wp_enqueue_style(
		'ekatkova-editor-admin',
		get_template_directory_uri() . '/css/editor-admin.css',
		array( 'wp-edit-blocks' ),
		filemtime( $path )
	);
}
add_action( 'enqueue_block_editor_assets', 'ekatkova_enqueue_block_editor_assets' );

/**
 * Keep block styles as linked files.
 */
add_filter( 'styles_inline_size_limit', '__return_zero' );
