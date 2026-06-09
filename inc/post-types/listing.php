<?php
/**
 * Listing CPT and taxonomies.
 *
 * @package ekatkova
 */

add_action( 'init', 'ekatkova_register_listing_cpt' );

/**
 * Register listing post type and taxonomies.
 */
function ekatkova_register_listing_cpt() {
	register_post_type(
		'listing',
		array(
			'labels'       => array(
				'name'          => __( 'Listings', 'ekatkova' ),
				'singular_name' => __( 'Listing', 'ekatkova' ),
				'add_new_item'  => __( 'Add New Listing', 'ekatkova' ),
				'edit_item'     => __( 'Edit Listing', 'ekatkova' ),
				'view_item'     => __( 'View Listing', 'ekatkova' ),
				'search_items'  => __( 'Search Listings', 'ekatkova' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'listings' ),
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-building',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		)
	);

	register_taxonomy(
		'listing-type',
		'listing',
		array(
			'labels'       => array(
				'name'          => __( 'Listing Types', 'ekatkova' ),
				'singular_name' => __( 'Listing Type', 'ekatkova' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'rewrite'      => array( 'slug' => 'listing-type' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'neighbourhood',
		'listing',
		array(
			'labels'       => array(
				'name'          => __( 'Neighbourhoods', 'ekatkova' ),
				'singular_name' => __( 'Neighbourhood', 'ekatkova' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'rewrite'      => array( 'slug' => 'neighbourhood' ),
			'show_in_rest' => true,
		)
	);
}
