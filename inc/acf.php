<?php
/**
 * ACF configuration and block registration.
 *
 * @package ekatkova
 */

/**
 * Register custom block categories.
 *
 * @param array $categories Block categories.
 * @return array
 */
function ekatkova_block_categories( $categories ) {
	return array_merge(
		array(
			array(
				'slug'  => 'ek_v2',
				'title' => __( 'Ekatkova v2', 'ekatkova' ),
			),
			array(
				'slug'  => 'ek_blocks',
				'title' => __( 'Ekatkova Blocks', 'ekatkova' ),
			),
			array(
				'slug'  => 'ek_landing',
				'title' => __( 'Landing Page', 'ekatkova' ),
			),
		),
		$categories
	);
}
add_filter( 'block_categories_all', 'ekatkova_block_categories', 10, 1 );

/**
 * ACF JSON save/load paths.
 */
add_filter(
	'acf/settings/save_json',
	function () {
		return get_template_directory() . '/acf-json';
	}
);

add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		$paths   = array();
		$paths[] = get_template_directory() . '/acf-json';
		if ( is_child_theme() ) {
			$paths[] = get_stylesheet_directory() . '/acf-json';
		}
		return $paths;
	}
);

/**
 * Site Settings options page.
 */
add_action(
	'acf/init',
	function () {
		if ( ! function_exists( 'acf_add_options_page' ) ) {
			return;
		}
		acf_add_options_page(
			array(
				'page_title' => 'Site Settings',
				'menu_title' => 'Site Settings',
				'menu_slug'  => 'site-settings',
				'post_id'    => 'options',
				'redirect'   => false,
				'capability' => 'edit_posts',
			)
		);
	}
);

/**
 * Auto-register all blocks in blocks/.
 */
function ekatkova_register_blocks() {
	if ( ! function_exists( 'acf_register_block_type' ) ) {
		return;
	}

	$blocks = glob( get_template_directory() . '/blocks/*' );
	if ( false === $blocks ) {
		return;
	}

	foreach ( $blocks as $block ) {
		if ( is_dir( $block ) && file_exists( $block . '/block.json' ) ) {
			register_block_type( $block );
		}
	}
}
add_action( 'acf/init', 'ekatkova_register_blocks' );

/**
 * Legacy ACF group from a previous site build — conflicts with Listing Details.
 *
 * @param array $field_groups Field groups.
 * @return array
 */
function ekatkova_exclude_legacy_listing_field_group( $field_groups ) {
	return array_values(
		array_filter(
			$field_groups,
			static function ( $group ) {
				return 'group_59317943dd1b5' !== ( $group['key'] ?? '' );
			}
		)
	);
}
add_filter( 'acf/get_field_groups', 'ekatkova_exclude_legacy_listing_field_group' );
