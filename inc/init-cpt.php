<?php
/**
 * Custom post type loader.
 *
 * @package ekatkova
 */

/**
 * Load CPT registration files.
 */
function ekatkova_load_custom_post_types() {
	$cpt_files = apply_filters(
		'ekatkova_load_custom_post_type_files',
		array(
			'inc/post-types/listing',
			'inc/post-types/testimonial',
		)
	);

	foreach ( $cpt_files as $cpt_file ) {
		get_template_part( $cpt_file );
	}
}
add_action( 'after_setup_theme', 'ekatkova_load_custom_post_types' );

add_action(
	'after_switch_theme',
	function () {
		flush_rewrite_rules();
	}
);
