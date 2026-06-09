<?php
/**
 * Testimonial CPT.
 *
 * @package ekatkova
 */

add_action( 'init', 'ekatkova_register_testimonial_cpt' );

/**
 * Register testimonial post type.
 */
function ekatkova_register_testimonial_cpt() {
	register_post_type(
		'testimonial',
		array(
			'labels'       => array(
				'name'          => __( 'Testimonials', 'ekatkova' ),
				'singular_name' => __( 'Testimonial', 'ekatkova' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-format-quote',
			'supports'     => array( 'title', 'editor' ),
		)
	);
}
