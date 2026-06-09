<?php
/**
 * One-time theme content setup via WP-CLI: wp eval-file inc/setup-content.php
 *
 * @package ekatkova
 */

if ( ! defined( 'ABSPATH' ) ) {
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo "Run via WP-CLI inside WordPress.\n";
	return;
}

/**
 * Create page if missing.
 *
 * @param string $slug    Page slug.
 * @param string $title   Page title.
 * @param string $content Optional block content.
 * @return int
 */
function ekatkova_ensure_page( $slug, $title, $content = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return (int) $page->ID;
	}
	return (int) wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
		)
	);
}

/**
 * Serialize ACF block placeholders for the editor.
 *
 * @param string $block_name Block name e.g. ek/hero-home.
 * @return string
 */
function ekatkova_block_placeholder( $block_name ) {
	return '<!-- wp:' . $block_name . ' {"name":"' . $block_name . '","mode":"preview"} /-->' . "\n\n";
}

$home_content = ekatkova_block_placeholder( 'ek/hero-home' )
	. ekatkova_block_placeholder( 'ek/category-tiles' )
	. ekatkova_block_placeholder( 'ek/featured-listings' )
	. ekatkova_block_placeholder( 'ek/about-snippet' )
	. ekatkova_block_placeholder( 'ek/buy-sell-split' )
	. ekatkova_block_placeholder( 'ek/neighbourhoods-grid' )
	. ekatkova_block_placeholder( 'ek/testimonials' )
	. ekatkova_block_placeholder( 'ek/blog-posts-grid' )
	. ekatkova_block_placeholder( 'ek/contact-form-section' )
	. ekatkova_block_placeholder( 'ek/site-cta-strip' );

$about_content = ekatkova_block_placeholder( 'ek/page-hero' )
	. ekatkova_block_placeholder( 'ek/stat-band' )
	. ekatkova_block_placeholder( 'ek/prose-block' )
	. ekatkova_block_placeholder( 'ek/feature-row' )
	. ekatkova_block_placeholder( 'ek/feature-row' )
	. ekatkova_block_placeholder( 'ek/credentials-list' )
	. ekatkova_block_placeholder( 'ek/testimonials' )
	. ekatkova_block_placeholder( 'ek/cta-band' );

$buy_content = ekatkova_block_placeholder( 'ek/page-hero' )
	. ekatkova_block_placeholder( 'ek/value-cards' )
	. ekatkova_block_placeholder( 'ek/process-steps' )
	. ekatkova_block_placeholder( 'ek/feature-row' )
	. ekatkova_block_placeholder( 'ek/cta-band' )
	. ekatkova_block_placeholder( 'ek/faq-accordion' )
	. ekatkova_block_placeholder( 'ek/contact-form-section' );

$sell_content = ekatkova_block_placeholder( 'ek/page-hero' )
	. ekatkova_block_placeholder( 'ek/stat-band' )
	. ekatkova_block_placeholder( 'ek/value-cards' )
	. ekatkova_block_placeholder( 'ek/process-steps' )
	. ekatkova_block_placeholder( 'ek/feature-row' )
	. ekatkova_block_placeholder( 'ek/cta-band' )
	. ekatkova_block_placeholder( 'ek/faq-accordion' )
	. ekatkova_block_placeholder( 'ek/contact-form-section' );

$contact_content = ekatkova_block_placeholder( 'ek/page-hero' )
	. ekatkova_block_placeholder( 'ek/contact-page-grid' );

$home_id    = ekatkova_ensure_page( 'home', 'Home', $home_content );
$about_id   = ekatkova_ensure_page( 'about', 'About', $about_content );
$buy_id     = ekatkova_ensure_page( 'buy', 'Buy', $buy_content );
$sell_id    = ekatkova_ensure_page( 'sell', 'Sell', $sell_content );
$contact_id = ekatkova_ensure_page( 'contact', 'Contact', $contact_content );
$journal_id = ekatkova_ensure_page( 'journal', 'Journal' );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );
update_option( 'page_for_posts', $journal_id );

// Listing type terms.
$types = array( 'Condos', 'Houses', 'Pre-Construction', 'Commercial', 'Rentals' );
foreach ( $types as $type_name ) {
	if ( ! term_exists( $type_name, 'listing-type' ) ) {
		wp_insert_term( $type_name, 'listing-type', array( 'slug' => sanitize_title( $type_name ) ) );
	}
}

// Demo neighbourhood terms.
$neighbourhoods = array( 'Yorkville', 'Forest Hill', 'King West', 'Richmond Hill' );
foreach ( $neighbourhoods as $n ) {
	if ( ! term_exists( $n, 'neighbourhood' ) ) {
		wp_insert_term( $n, 'neighbourhood', array( 'slug' => sanitize_title( $n ) ) );
	}
}

// Demo listings.
$demo_listings = array(
	array(
		'title'          => '155 Yorkville Ave, #2104',
		'address'        => '155 Yorkville Ave, #2104',
		'price'          => 1489000,
		'beds'           => 2,
		'baths'          => 2,
		'sqft'           => 1160,
		'listing_status' => 'Just Listed',
		'mls_number'     => 'C8842190',
		'type'           => 'condos',
		'neighbourhood'  => 'yorkville',
		'is_featured'    => 1,
	),
	array(
		'title'          => '82 Old Forest Hill Rd',
		'address'        => '82 Old Forest Hill Rd',
		'price'          => 3795000,
		'beds'           => 4,
		'baths'          => 5,
		'sqft'           => 4200,
		'listing_status' => 'Open House Sun',
		'type'           => 'houses',
		'neighbourhood'  => 'forest-hill',
		'is_featured'    => 1,
	),
	array(
		'title'          => '543 King St W, Tower B',
		'address'        => '543 King St W, Tower B',
		'price'          => 649000,
		'price_label'    => 'From $649,000',
		'beds'           => 1,
		'baths'          => 1,
		'sqft'           => 580,
		'listing_status' => 'Pre-Construction',
		'type'           => 'pre-construction',
		'neighbourhood'  => 'king-west',
		'is_featured'    => 1,
	),
);

foreach ( $demo_listings as $row ) {
	ekatkova_upsert_listing( $row );
}

// Demo blog posts.
$posts = array(
	array(
		'title'   => 'How Millennials Might Change the Post-Lockdown Housing Landscape',
		'excerpt' => 'Active condo listings in central Toronto are shifting. What it means for buyers and sellers.',
	),
	array(
		'title'   => 'Should You Rent Or Buy In Toronto?',
		'excerpt' => 'A practical framework for deciding in a higher-rate environment.',
	),
	array(
		'title'   => 'Top Places in Ontario to Invest in Real Estate',
		'excerpt' => 'Where fundamentals still support long-term growth in the GTA.',
	),
);

foreach ( $posts as $p ) {
	$exists = get_page_by_title( $p['title'], OBJECT, 'post' );
	if ( $exists ) {
		continue;
	}
	wp_insert_post(
		array(
			'post_type'    => 'post',
			'post_status'  => 'publish',
			'post_title'   => $p['title'],
			'post_excerpt' => $p['excerpt'],
			'post_content' => '<p>' . esc_html( $p['excerpt'] ) . '</p>',
		)
	);
}

// Primary menu.
$menu_name = 'Primary';
$menu_id   = wp_get_nav_menu_object( $menu_name );
if ( ! $menu_id ) {
	$menu_id = wp_create_nav_menu( $menu_name );
} else {
	$menu_id = $menu_id->term_id;
}

$items = array(
	array( 'title' => 'Home', 'url' => get_permalink( $home_id ) ),
	array( 'title' => 'About', 'url' => get_permalink( $about_id ) ),
	array( 'title' => 'Buy', 'url' => get_permalink( $buy_id ) ),
	array( 'title' => 'Sell', 'url' => get_permalink( $sell_id ) ),
	array( 'title' => 'Listings', 'url' => get_post_type_archive_link( 'listing' ) ),
	array( 'title' => 'Journal', 'url' => get_permalink( $journal_id ) ),
);

foreach ( $items as $item ) {
	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'  => $item['title'],
			'menu-item-url'    => $item['url'],
			'menu-item-status' => 'publish',
		)
	);
}

$locations = get_theme_mod( 'nav_menu_locations', array() );
$locations['header-menu'] = $menu_id;
set_theme_mod( 'nav_menu_locations', $locations );

flush_rewrite_rules( false );
