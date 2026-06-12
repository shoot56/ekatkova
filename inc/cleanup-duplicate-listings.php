<?php
/**
 * Remove duplicate demo listings created when setup ran twice.
 *
 * Run: wp eval-file inc/cleanup-duplicate-listings.php
 *
 * @package ekatkova
 */

if ( ! defined( 'ABSPATH' ) ) {
	echo "Run via WP-CLI inside WordPress.\n";
	return;
}

$groups = array();

$listings = get_posts(
	array(
		'post_type'      => 'listing',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'orderby'        => 'ID',
		'order'          => 'ASC',
	)
);

foreach ( $listings as $post ) {
	$mls     = (string) get_field( 'mls_number', $post->ID );
	$ext     = (string) get_field( 'external_id', $post->ID );
	$address = (string) get_field( 'address', $post->ID );
	$key     = $mls ?: ( $ext ?: strtolower( trim( $post->post_title ) ) );

	if ( ! isset( $groups[ $key ] ) ) {
		$groups[ $key ] = array();
	}
	$groups[ $key ][] = (int) $post->ID;
}

$removed = 0;

foreach ( $groups as $key => $ids ) {
	if ( count( $ids ) < 2 ) {
		continue;
	}

	// Keep the oldest post ID for each sync key.
	sort( $ids, SORT_NUMERIC );
	$keep = array_shift( $ids );

	foreach ( $ids as $dup_id ) {
		wp_delete_post( $dup_id, true );
		++$removed;
		echo "Removed duplicate listing ID $dup_id (kept $keep for key: $key)\n";
	}
}

echo "Done. Removed $removed duplicate listings.\n";
