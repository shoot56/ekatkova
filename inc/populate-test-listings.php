<?php
/**
 * Create placeholder listings for staging (title contains "TEST").
 *
 * Delete before release:
 *   wp post list --post_type=listing --s=test --format=ids | xargs wp post delete --force
 * Or by meta:
 *   wp eval 'foreach(get_posts(["post_type"=>"listing","posts_per_page"=>-1,"meta_key"=>"external_id","meta_compare"=>"LIKE","meta_value"=>"test-%"]) as $p) wp_delete_post($p->ID,true);'
 *
 * Run: wp eval-file inc/populate-test-listings.php
 *
 * @package ekatkova
 */

if ( ! defined( 'ABSPATH' ) ) {
	echo "Run via WP-CLI inside WordPress.\n";
	return;
}

require_once __DIR__ . '/listings-import.php';

/**
 * Ensure taxonomy term exists.
 *
 * @param string $taxonomy Taxonomy slug.
 * @param string $name     Term name.
 * @return void
 */
function ek_test_ensure_term( $taxonomy, $name ) {
	if ( ! term_exists( $name, $taxonomy ) ) {
		wp_insert_term( $name, $taxonomy, array( 'slug' => sanitize_title( $name ) ) );
	}
}

$types = array( 'Condos', 'Houses', 'Pre-Construction', 'Commercial', 'Rentals' );
foreach ( $types as $type_name ) {
	ek_test_ensure_term( 'listing-type', $type_name );
}

$neighbourhoods = array( 'Yorkville', 'Forest Hill', 'King West', 'Richmond Hill', 'Vaughan', 'North York' );
foreach ( $neighbourhoods as $n ) {
	ek_test_ensure_term( 'neighbourhood', $n );
}

// Reuse theme import images as listing photos when available.
$image_ids = get_posts(
	array(
		'post_type'      => 'attachment',
		'posts_per_page' => 8,
		'meta_key'       => '_ek_import_basename',
		'orderby'        => 'ID',
		'order'          => 'ASC',
		'fields'         => 'ids',
	)
);
if ( ! $image_ids ) {
	$image_ids = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_mime_type' => 'image',
			'posts_per_page' => 8,
			'orderby'        => 'ID',
			'order'          => 'DESC',
			'fields'         => 'ids',
		)
	);
}

$test_listings = array(
	array(
		'external_id'      => 'test-commercial-001',
		'title'            => 'TEST — Commercial Office, Yonge & Sheppard',
		'address'          => '4841 Yonge St, Suite 1200, North York',
		'price'            => 2850000,
		'price_label'      => '$2,850,000',
		'beds'             => 0,
		'baths'            => 2,
		'sqft'             => 3200,
		'listing_status'   => 'For Lease / Sale',
		'type'             => 'commercial',
		'neighbourhood'    => 'north-york',
		'is_featured'      => 1,
		'year_built'       => 2018,
		'parking'          => '6 spaces',
		'maintenance'      => '$1.42 / sq ft',
		'content'          => 'Placeholder commercial listing for layout testing. Bright corner office with reception, three private offices, and a boardroom overlooking Yonge Street. Ideal for a professional services firm seeking visibility and transit access.',
		'features'         => array( 'Corner suite', '24-hour security', 'Fiber internet ready', 'Kitchenette' ),
		'details'          => array(
			array( 'label' => 'Zoning', 'value' => 'Commercial' ),
			array( 'label' => 'Ceiling height', 'value' => '9 ft' ),
			array( 'label' => 'Transit', 'value' => 'Sheppard-Yonge' ),
		),
	),
	array(
		'external_id'      => 'test-rental-001',
		'title'            => 'TEST — Rental Condo, King West',
		'address'          => '629 King St W, Unit 804',
		'price'            => 3200,
		'price_label'      => '$3,200 / mo',
		'beds'             => 1,
		'baths'            => 1,
		'sqft'             => 620,
		'listing_status'   => 'Available Now',
		'type'             => 'rentals',
		'neighbourhood'    => 'king-west',
		'is_featured'      => 1,
		'year_built'       => 2016,
		'parking'          => '1 underground',
		'maintenance'      => 'Included',
		'content'          => 'Placeholder rental for category tile and archive testing. South-facing one-bedroom with floor-to-ceiling windows, in-suite laundry, and building amenities including gym and rooftop terrace.',
		'features'         => array( 'In-suite laundry', 'Balcony', 'Gym & concierge', 'Pet friendly' ),
		'details'          => array(
			array( 'label' => 'Lease term', 'value' => '12 months' ),
			array( 'label' => 'Utilities', 'value' => 'Hydro extra' ),
			array( 'label' => 'Available', 'value' => 'Immediate' ),
		),
	),
	array(
		'external_id'      => 'test-condo-001',
		'title'            => 'TEST — Yorkville Condo with Terrace',
		'address'          => '88 Cumberland St, PH-2',
		'price'            => 2195000,
		'beds'             => 2,
		'baths'            => 2,
		'sqft'             => 1380,
		'listing_status'   => 'Just Listed',
		'type'             => 'condos',
		'neighbourhood'    => 'yorkville',
		'is_featured'      => 1,
		'mls_number'       => 'TEST-C8842201',
		'content'          => 'Placeholder condo listing for featured grid testing. Renovated penthouse with private terrace, chef\'s kitchen, and two ensuite bedrooms in the heart of Yorkville.',
		'features'         => array( 'Private terrace', 'Ensuite laundry', 'Locker included', 'Visitor parking' ),
	),
	array(
		'external_id'      => 'test-house-001',
		'title'            => 'TEST — Forest Hill Family Home',
		'address'          => '124 Russell Hill Rd',
		'price'            => 4250000,
		'beds'             => 4,
		'baths'            => 4,
		'sqft'             => 3800,
		'listing_status'   => 'Open House Sat',
		'type'             => 'houses',
		'neighbourhood'    => 'forest-hill',
		'is_featured'      => 0,
		'year_built'       => 1928,
		'parking'          => '2-car garage',
		'content'          => 'Placeholder house listing for archive filters. Classic Forest Hill residence with updated kitchen, principal suite, and landscaped garden — staged for photography review.',
		'features'         => array( 'Finished basement', 'Gas fireplace', 'Walk to schools', 'Large lot' ),
	),
	array(
		'external_id'      => 'test-precon-001',
		'title'            => 'TEST — Pre-Construction, Vaughan Metropolitan',
		'address'          => 'Transit City Tower 3, Vaughan',
		'price'            => 589000,
		'price_label'      => 'From $589,000',
		'beds'             => 1,
		'baths'            => 1,
		'sqft'             => 540,
		'listing_status'   => 'Pre-Construction',
		'type'             => 'pre-construction',
		'neighbourhood'    => 'vaughan',
		'is_featured'      => 1,
		'content'          => 'Placeholder pre-construction unit for pricing label and badge testing. Steps to Vaughan Metropolitan Centre with deposit structure and occupancy timeline available on request.',
		'features'         => array( 'Platinum allocation', 'Transit-connected', 'Investor-friendly', 'Assignment permitted' ),
	),
	array(
		'external_id'      => 'test-rental-002',
		'title'            => 'TEST — Richmond Hill Townhome Rental',
		'address'          => '42 Weldrick Rd E, Unit 5',
		'price'            => 4100,
		'price_label'      => '$4,100 / mo',
		'beds'             => 3,
		'baths'            => 3,
		'sqft'             => 1850,
		'listing_status'   => 'Available June',
		'type'             => 'rentals',
		'neighbourhood'    => 'richmond-hill',
		'is_featured'      => 0,
		'content'          => 'Second placeholder rental to populate the Rentals category. Three-storey townhome with double garage and finished rec room near top-rated schools.',
		'features'         => array( 'Double garage', 'Finished basement', 'Backyard', 'New appliances' ),
	),
);

$created = 0;
$updated = 0;

foreach ( $test_listings as $index => $row ) {
	$existing = ekatkova_find_listing_by_sync_key( '', $row['external_id'] );
	$post_id  = ekatkova_upsert_listing( $row );

	if ( is_wp_error( $post_id ) ) {
		echo 'Error: ' . $post_id->get_error_message() . "\n";
		continue;
	}

	if ( $existing ) {
		++$updated;
	} else {
		++$created;
	}

	if ( ! empty( $row['content'] ) ) {
		wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => wp_kses_post( $row['content'] ),
			)
		);
	}

	$acf_fields = array( 'year_built', 'parking', 'maintenance', 'price_label', 'is_featured' );
	foreach ( $acf_fields as $field ) {
		if ( isset( $row[ $field ] ) && function_exists( 'update_field' ) ) {
			update_field( $field, $row[ $field ], $post_id );
		}
	}

	if ( ! empty( $row['features'] ) && function_exists( 'update_field' ) ) {
		$features = array();
		foreach ( $row['features'] as $feature ) {
			$features[] = array( 'feature' => $feature );
		}
		update_field( 'features', $features, $post_id );
	}

	if ( ! empty( $row['details'] ) && function_exists( 'update_field' ) ) {
		update_field( 'details_table', $row['details'], $post_id );
	}

	if ( function_exists( 'update_field' ) ) {
		update_field( 'import_source', 'manual', $post_id );
	}

	$image_id = $image_ids[ $index % max( 1, count( $image_ids ) ) ] ?? 0;
	if ( $image_id ) {
		set_post_thumbnail( $post_id, (int) $image_id );
		if ( function_exists( 'update_field' ) ) {
			update_field( 'gallery', array( (int) $image_id ), $post_id );
		}
	}

	echo ( $existing ? 'Updated' : 'Created' ) . " listing ID $post_id — {$row['title']}\n";
}

echo "\nDone. Created: $created, Updated: $updated\n";
echo "To remove before release:\n";
echo "  wp eval-file inc/delete-test-listings.php\n";
