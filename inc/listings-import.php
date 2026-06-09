<?php
/**
 * Listing import / upsert helpers (CSV / MLS ready).
 *
 * Expected row keys: mls_number, external_id, title, address, price, price_label,
 * beds, baths, sqft, listing_status, import_source, type (taxonomy slug), neighbourhood.
 *
 * @package ekatkova
 */

/**
 * Find listing post ID by sync key.
 *
 * @param string $mls_number  MLS number.
 * @param string $external_id External ID.
 * @return int
 */
function ekatkova_find_listing_by_sync_key( $mls_number = '', $external_id = '' ) {
	$meta_query = array( 'relation' => 'OR' );

	if ( $mls_number ) {
		$meta_query[] = array(
			'key'   => 'mls_number',
			'value' => $mls_number,
		);
	}
	if ( $external_id ) {
		$meta_query[] = array(
			'key'   => 'external_id',
			'value' => $external_id,
		);
	}

	if ( count( $meta_query ) < 2 ) {
		return 0;
	}

	$posts = get_posts(
		array(
			'post_type'      => 'listing',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => $meta_query,
		)
	);

	return $posts ? (int) $posts[0] : 0;
}

/**
 * Upsert a listing from an import row.
 *
 * @param array $row Import row.
 * @return int|WP_Error Post ID or error.
 */
function ekatkova_upsert_listing( $row ) {
	$row = apply_filters( 'ekatkova_listing_import_row', $row );
	if ( empty( $row ) || ! is_array( $row ) ) {
		return new WP_Error( 'invalid_row', 'Invalid import row.' );
	}

	$mls_number  = sanitize_text_field( $row['mls_number'] ?? '' );
	$external_id = sanitize_text_field( $row['external_id'] ?? '' );
	$post_id     = ekatkova_find_listing_by_sync_key( $mls_number, $external_id );

	$postarr = array(
		'post_type'   => 'listing',
		'post_status' => 'publish',
		'post_title'  => sanitize_text_field( $row['title'] ?? $row['address'] ?? 'Listing' ),
	);

	if ( $post_id ) {
		$postarr['ID'] = $post_id;
		$result        = wp_update_post( $postarr, true );
	} else {
		$result = wp_insert_post( $postarr, true );
	}

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	$post_id = (int) $result;
	$fields  = array( 'mls_number', 'external_id', 'address', 'price', 'price_label', 'beds', 'baths', 'sqft', 'listing_status', 'import_source' );

	foreach ( $fields as $field ) {
		if ( isset( $row[ $field ] ) && function_exists( 'update_field' ) ) {
			update_field( $field, $row[ $field ], $post_id );
		}
	}

	if ( function_exists( 'update_field' ) ) {
		update_field( 'last_synced_at', current_time( 'mysql' ), $post_id );
	}

	if ( ! empty( $row['type'] ) ) {
		wp_set_object_terms( $post_id, sanitize_title( $row['type'] ), 'listing-type' );
	}
	if ( ! empty( $row['neighbourhood'] ) ) {
		wp_set_object_terms( $post_id, sanitize_title( $row['neighbourhood'] ), 'neighbourhood' );
	}

	return $post_id;
}
