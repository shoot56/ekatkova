<?php
/**
 * One-off builder for the "Home v2" page composed of ek/v2-* blocks.
 * Run: ./bin/wp eval-file _build-v2-home.php
 * Safe to re-run (updates the existing page by slug).
 *
 * @package ekatkova
 */

defined( 'ABSPATH' ) || exit;

/**
 * Serialize one ACF block to Gutenberg comment markup.
 */
function ekb_block( $name, array $data ) {
	$attrs = array(
		'name' => 'ek/' . $name,
		'data' => $data,
		'mode' => 'preview',
	);
	return '<!-- wp:ek/' . $name . ' ' . wp_json_encode( $attrs ) . ' /-->';
}

/**
 * Build ACF repeater data fragment.
 */
function ekb_rep( $name, $key, array $rows, array $subkeys ) {
	$data = array(
		$name        => count( $rows ),
		'_' . $name  => $key,
	);
	foreach ( $rows as $i => $row ) {
		foreach ( $subkeys as $sub => $fk ) {
			$data[ $name . '_' . $i . '_' . $sub ]       = isset( $row[ $sub ] ) ? $row[ $sub ] : '';
			$data[ '_' . $name . '_' . $i . '_' . $sub ] = $fk;
		}
	}
	return $data;
}

// Resolve images by slug.
function ekb_img( $slug ) {
	$q = get_posts(
		array(
			'post_type'      => 'attachment',
			'name'           => $slug,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'post_status'    => 'inherit',
		)
	);
	return $q ? (int) $q[0] : 0;
}

$hero_bg  = ekb_img( 'feature-sell-twilight' );
$img_york = ekb_img( 'neighbourhood-yorkville' );
$img_fh   = ekb_img( 'neighbourhood-forest-hill' );
$img_kw   = ekb_img( 'neighbourhood-king-west' );
$img_rh   = ekb_img( 'neighbourhood-richmond-hill' );
$img_va   = ekb_img( 'neighbourhood-vaughan' );
$img_core = ekb_img( 'feature-buy-precon' );
$featured = $img_fh ?: $img_core;

// Prefer the general contact form; fall back to the first published CF7 form.
$cf7 = get_posts(
	array(
		'post_type'      => 'wpcf7_contact_form',
		'title'          => 'EK — General Contact',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'post_status'    => 'publish',
	)
);
if ( ! $cf7 ) {
	$cf7 = get_posts(
		array(
			'post_type'      => 'wpcf7_contact_form',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'post_status'    => 'publish',
		)
	);
}
$form_shortcode = $cf7 ? '[contact-form-7 id="' . (int) $cf7[0] . '"]' : '';

$listings_url = get_post_type_archive_link( 'listing' ) ?: home_url( '/listings/' );

/* ── HERO ─────────────────────────────────────────────── */
$hero = ekb_block(
	'v2-hero',
	array_merge(
		array(
			'eyebrow'     => 'Elina Katkova · Toronto Luxury Real Estate',
			'_eyebrow'    => 'field_ek_v2_hero_eyebrow',
			'title'       => 'Your Next Chapter Starts <em>Here.</em>',
			'_title'      => 'field_ek_v2_hero_title',
			'lead'        => 'Boutique representation for buyers and sellers who expect discretion, sharp negotiation, and a seamless move from first showing to closing day.',
			'_lead'       => 'field_ek_v2_hero_lead',
			'bg_image'    => $hero_bg,
			'_bg_image'   => 'field_ek_v2_hero_bg_image',
			'cta1_label'  => 'Explore Listings',
			'_cta1_label' => 'field_ek_v2_hero_cta1_label',
			'cta1_url'    => $listings_url,
			'_cta1_url'   => 'field_ek_v2_hero_cta1_url',
			'cta2_label'  => 'Book a Consultation',
			'_cta2_label' => 'field_ek_v2_hero_cta2_label',
			'cta2_url'    => home_url( '/contact/' ),
			'_cta2_url'   => 'field_ek_v2_hero_cta2_url',
		),
		ekb_rep(
			'cards',
			'field_ek_v2_hero_cards',
			array(
				array(
					'card_title' => 'Active Mandates',
					'card_text'  => "A curated portfolio across Toronto's most sought-after pockets.",
				),
				array(
					'card_title' => 'Concierge Service',
					'card_text'  => 'Private showings, staging, and trusted trades on call.',
				),
			),
			array(
				'card_title' => 'field_ek_v2_hero_card_title',
				'card_text'  => 'field_ek_v2_hero_card_text',
			)
		)
	)
);

/* ── OPPORTUNITIES ────────────────────────────────────── */
$opps = ekb_block(
	'v2-opportunities',
	array_merge(
		array(
			'eyebrow'     => 'Explore the city',
			'_eyebrow'    => 'field_ek_v2_opps_eyebrow',
			'heading'     => 'Discover opportunities across <em>Toronto</em>',
			'_heading'    => 'field_ek_v2_opps_heading',
			'link_label'  => 'View all areas',
			'_link_label' => 'field_ek_v2_opps_link_label',
			'link_url'    => $listings_url,
			'_link_url'   => 'field_ek_v2_opps_link_url',
		),
		ekb_rep(
			'tiles',
			'field_ek_v2_opps_tiles',
			array(
				array( 'image' => $img_york, 'title' => 'Yorkville', 'subtitle' => 'Luxury condos', 'url' => $listings_url ),
				array( 'image' => $img_fh, 'title' => 'Forest Hill', 'subtitle' => 'Family estates', 'url' => $listings_url ),
				array( 'image' => $img_kw, 'title' => 'King West', 'subtitle' => 'City lofts', 'url' => $listings_url ),
				array( 'image' => $img_rh, 'title' => 'Richmond Hill', 'subtitle' => 'Suburban homes', 'url' => $listings_url ),
				array( 'image' => $img_va, 'title' => 'Vaughan', 'subtitle' => 'Pre-construction', 'url' => $listings_url ),
				array( 'image' => $img_core, 'title' => 'Downtown Core', 'subtitle' => 'Investment', 'url' => $listings_url ),
			),
			array(
				'image'    => 'field_ek_v2_opps_tile_image',
				'title'    => 'field_ek_v2_opps_tile_title',
				'subtitle' => 'field_ek_v2_opps_tile_subtitle',
				'url'      => 'field_ek_v2_opps_tile_url',
			)
		)
	)
);

/* ── FEATURED PROPERTY ────────────────────────────────── */
$feat = ekb_block(
	'v2-featured-property',
	array(
		'eyebrow'    => 'Featured Residence',
		'_eyebrow'   => 'field_ek_v2_feat_eyebrow',
		'title'      => 'Extraordinary Chalet-Style Mansion in <em>King City</em>',
		'_title'     => 'field_ek_v2_feat_title',
		'location'   => 'King City · Private 2-acre ravine lot',
		'_location'  => 'field_ek_v2_feat_location',
		'beds'       => '5',
		'_beds'      => 'field_ek_v2_feat_beds',
		'baths'      => '7',
		'_baths'     => 'field_ek_v2_feat_baths',
		'area'       => '12,000',
		'_area'      => 'field_ek_v2_feat_area',
		'price'      => '$11,777,000',
		'_price'     => 'field_ek_v2_feat_price',
		'cta_label'  => 'View this property',
		'_cta_label' => 'field_ek_v2_feat_cta_label',
		'cta_url'    => $listings_url,
		'_cta_url'   => 'field_ek_v2_feat_cta_url',
		'image'      => $featured,
		'_image'     => 'field_ek_v2_feat_image',
	)
);

/* ── QUOTE ────────────────────────────────────────────── */
$quote = ekb_block(
	'v2-quote',
	array(
		'quote'       => 'It takes hands to build a house, but only <em>hearts</em> can build a home.',
		'_quote'      => 'field_ek_v2_quote_quote',
		'body'        => "Every move is personal. I take time to understand how you live, so the home we find — or the sale we close — fits the life you're building, not just the spreadsheet.",
		'_body'       => 'field_ek_v2_quote_body',
		'note_title'  => 'Why work with me',
		'_note_title' => 'field_ek_v2_quote_note_title',
		'note_text'   => '15+ years guiding Toronto families through confident, well-timed moves.',
		'_note_text'  => 'field_ek_v2_quote_note_text',
		'link_label'  => 'About Elina',
		'_link_label' => 'field_ek_v2_quote_link_label',
		'link_url'    => home_url( '/about/' ),
		'_link_url'   => 'field_ek_v2_quote_link_url',
	)
);

/* ── TESTIMONIALS + STATS ─────────────────────────────── */
$tst = ekb_block(
	'v2-testimonials',
	array_merge(
		array(
			'eyebrow'  => 'Client experiences',
			'_eyebrow' => 'field_ek_v2_tst_eyebrow',
			'heading'  => 'Client experiences that <em>speak for themselves.</em>',
			'_heading' => 'field_ek_v2_tst_heading',
		),
		ekb_rep(
			'testimonials',
			'field_ek_v2_tst_testimonials',
			array(
				array(
					'quote'  => 'Elina made selling our family home effortless. We had three offers over asking within a week, and she guided every decision with calm expertise.',
					'author' => 'Sarah & Michael T.',
					'role'   => 'Forest Hill',
				),
				array(
					'quote'  => 'As first-time buyers we felt guided, never rushed. She negotiated a price we genuinely did not think was possible.',
					'author' => 'David L.',
					'role'   => 'King West',
				),
			),
			array(
				'quote'  => 'field_ek_v2_tst_quote',
				'author' => 'field_ek_v2_tst_author',
				'role'   => 'field_ek_v2_tst_role',
			)
		),
		ekb_rep(
			'stats',
			'field_ek_v2_tst_stats',
			array(
				array( 'number' => '10+', 'label' => 'Years of experience' ),
				array( 'number' => '200+', 'label' => 'Homes sold' ),
				array( 'number' => '$1B+', 'label' => 'In closed sales' ),
			),
			array(
				'number' => 'field_ek_v2_tst_stat_number',
				'label'  => 'field_ek_v2_tst_stat_label',
			)
		)
	)
);

/* ── INSIGHTS ─────────────────────────────────────────── */
$journal_url = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/journal/' );
$ins         = ekb_block(
	'v2-insights',
	array(
		'eyebrow'     => 'Journal',
		'_eyebrow'    => 'field_ek_v2_ins_eyebrow',
		'heading'     => 'Stay informed. <em>Make smarter moves.</em>',
		'_heading'    => 'field_ek_v2_ins_heading',
		'link_label'  => 'View journal',
		'_link_label' => 'field_ek_v2_ins_link_label',
		'link_url'    => $journal_url,
		'_link_url'   => 'field_ek_v2_ins_link_url',
		'count'       => 4,
		'_count'      => 'field_ek_v2_ins_count',
	)
);

/* ── CONTACT ──────────────────────────────────────────── */
$contact = ekb_block(
	'v2-contact',
	array_merge(
		array(
			'eyebrow'         => "Let's talk",
			'_eyebrow'        => 'field_ek_v2_con_eyebrow',
			'heading'         => "I'm here to help you find your <em>perfect home.</em>",
			'_heading'        => 'field_ek_v2_con_heading',
			'body'            => "Tell me a little about what you're looking for and I'll be in touch within one business day.",
			'_body'           => 'field_ek_v2_con_body',
			'form_shortcode'  => $form_shortcode,
			'_form_shortcode' => 'field_ek_v2_con_form_shortcode',
		),
		ekb_rep(
			'contact_items',
			'field_ek_v2_con_items',
			array(
				array( 'label' => 'Email', 'value' => 'hello@elinakatkova.com', 'url' => 'mailto:hello@elinakatkova.com' ),
				array( 'label' => 'Phone', 'value' => '+1 (416) 555-0182', 'url' => 'tel:+14165550182' ),
				array( 'label' => 'Office', 'value' => 'Yorkville, Toronto', 'url' => '' ),
			),
			array(
				'label' => 'field_ek_v2_con_item_label',
				'value' => 'field_ek_v2_con_item_value',
				'url'   => 'field_ek_v2_con_item_url',
			)
		)
	)
);

$content = implode( "\n\n", array( $hero, $opps, $feat, $quote, $tst, $ins, $contact ) );

// Create or update the page.
$existing = get_posts(
	array(
		'post_type'      => 'page',
		'name'           => 'home-v2',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'post_status'    => 'any',
	)
);

$postarr = array(
	'post_title'   => 'Home v2',
	'post_name'    => 'home-v2',
	'post_status'  => 'publish',
	'post_type'    => 'page',
	'post_content' => wp_slash( $content ),
);

if ( $existing ) {
	$postarr['ID'] = (int) $existing[0];
	$page_id       = wp_update_post( $postarr );
} else {
	$page_id = wp_insert_post( $postarr );
}

if ( is_wp_error( $page_id ) ) {
	WP_CLI::error( $page_id->get_error_message() );
}

echo "Home v2 page id: " . (int) $page_id . "\n";
echo "Hero bg: $hero_bg | Featured: $featured | CF7: " . ( $form_shortcode ?: 'none' ) . "\n";
echo "Preview: " . get_permalink( $page_id ) . "\n";
