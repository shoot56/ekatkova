<?php
/**
 * Delete placeholder TEST listings before production release.
 *
 * Run: wp eval-file inc/delete-test-listings.php
 *
 * @package ekatkova
 */

if ( ! defined( 'ABSPATH' ) ) {
	echo "Run via WP-CLI inside WordPress.\n";
	return;
}

$ids = get_posts(
	array(
		'post_type'      => 'listing',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_query'     => array(
			array(
				'key'     => 'external_id',
				'value'   => 'test-',
				'compare' => 'LIKE',
			),
		),
	)
);

if ( ! $ids ) {
	$ids = get_posts(
		array(
			'post_type'      => 'listing',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			's'              => 'TEST',
		)
	);
}

$removed = 0;

foreach ( $ids as $post_id ) {
	$title = get_the_title( $post_id );
	if ( stripos( $title, 'test' ) === false ) {
		continue;
	}
	wp_delete_post( (int) $post_id, true );
	++$removed;
	echo "Deleted listing ID $post_id — $title\n";
}

echo "Done. Removed $removed TEST listings.\n";
