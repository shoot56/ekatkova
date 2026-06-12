<?php
/**
 * Populate pages with block content and create CF7 forms.
 *
 * Run: wp eval-file inc/populate-content.php
 *
 * @package ekatkova
 */

if ( ! defined( 'ABSPATH' ) ) {
	echo "Run via WP-CLI inside WordPress.\n";
	return;
}

/**
 * Build ACF block data entry.
 *
 * @param string $key   Field key.
 * @param mixed  $value Field value.
 * @return array
 */
function ek_pop_entry( $key, $value ) {
	return array( $value, $key );
}

/**
 * Flatten field map into ACF block data array.
 *
 * @param array $fields Map of field name => array( value, key ).
 * @return array
 */
function ek_pop_fields( $fields ) {
	$data = array();
	foreach ( $fields as $name => $pair ) {
		$data[ $name ]       = $pair[0];
		$data[ '_' . $name ] = $pair[1];
	}
	return $data;
}

/**
 * Build repeater rows for ACF block data.
 *
 * @param string $name     Repeater field name.
 * @param string $key      Repeater field key.
 * @param array  $rows     Row values.
 * @param array  $sub_keys Sub-field keys keyed by sub-field name.
 * @return array
 */
function ek_pop_repeater( $name, $key, $rows, $sub_keys ) {
	$data               = array();
	$data[ $name ]      = count( $rows );
	$data[ '_' . $name ] = $key;

	foreach ( $rows as $i => $row ) {
		foreach ( $row as $subname => $subval ) {
			$data[ "{$name}_{$i}_{$subname}" ]       = $subval;
			$data[ "_{$name}_{$i}_{$subname}" ]       = $sub_keys[ $subname ];
		}
	}

	return $data;
}

/**
 * Serialize one ACF block comment.
 *
 * @param string $block_name Block name.
 * @param array  $data       Block data.
 * @return string
 */
function ek_pop_block( $block_name, $data, $anchor = '' ) {
	$attrs = array(
		'name' => $block_name,
		'data' => $data,
		'mode' => 'preview',
	);
	if ( $anchor ) {
		$attrs['anchor'] = $anchor;
	}

	return '<!-- wp:' . $block_name . ' ' . wp_json_encode( $attrs ) . ' /-->' . "\n\n";
}

/**
 * Create or return existing CF7 form.
 *
 * @param string $title    Form title.
 * @param string $template Form template.
 * @param string $subject  Mail subject.
 * @param string $body     Mail body.
 * @return int
 */
function ek_pop_create_cf7_form( $title, $template, $subject, $body ) {
	$existing = get_page_by_title( $title, OBJECT, 'wpcf7_contact_form' );
	if ( $existing ) {
		update_post_meta( $existing->ID, '_form', $template );
		return (int) $existing->ID;
	}

	$post_id = (int) wp_insert_post(
		array(
			'post_type'   => 'wpcf7_contact_form',
			'post_status' => 'publish',
			'post_title'  => $title,
		)
	);

	if ( ! $post_id ) {
		return 0;
	}

	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	if ( ! $host ) {
		$host = 'elinakatkova.local';
	}

	update_post_meta(
		$post_id,
		'_mail',
		array(
			'active'             => true,
			'subject'            => $subject,
			'sender'             => '[your-name] <wordpress@' . $host . '>',
			'recipient'          => 'elina@elinakatkova.ca',
			'body'               => $body,
			'additional_headers' => 'Reply-To: [your-email]',
			'attachments'        => '',
			'use_html'           => false,
			'exclude_blank'      => false,
		)
	);
	update_post_meta( $post_id, '_mail_2', array( 'active' => false ) );
	update_post_meta(
		$post_id,
		'_messages',
		array(
			'mail_sent_ok'       => 'Your message was sent successfully. Thanks.',
			'mail_sent_ng'       => 'There was an error trying to send your message. Please try again later.',
			'validation_error'   => 'One or more fields have an error. Please check and try again.',
			'spam'               => 'There was an error trying to send your message. Please try again later.',
			'accept_terms'       => 'You must accept the terms and conditions before sending your message.',
			'invalid_required'   => 'Please fill out this field.',
			'invalid_too_long'   => 'This field has a too long input.',
			'invalid_too_short'  => 'This field has a too short input.',
		)
	);
	update_post_meta( $post_id, '_form', $template );

	return $post_id;
}

/**
 * CF7 field helpers.
 *
 * @param string $type    Field type.
 * @param string $name    Field name.
 * @param string $label   Label text.
 * @param string $extra   Extra CF7 attributes.
 * @param bool   $wide    Wide field modifier.
 * @return string
 */
function ek_pop_cf7_field( $type, $name, $label, $extra = '', $wide = false ) {
	$wide_class = $wide ? ' contact__field--wide' : '';

	return '<div class="contact__field' . $wide_class . '">' . "\n"
		. '<label class="contact__label">' . esc_html( $label ) . '</label>' . "\n"
		. '[' . $type . ' ' . $name . ' class:contact__input ' . trim( $extra ) . ']' . "\n"
		. '</div>';
}

/**
 * CF7 textarea field.
 *
 * @param string $name      Field name.
 * @param string $label     Label text.
 * @param string $placeholder Placeholder.
 * @return string
 */
function ek_pop_cf7_textarea( $name, $label, $placeholder ) {
	return '<div class="contact__field contact__field--wide">' . "\n"
		. '<label class="contact__label">' . esc_html( $label ) . '</label>' . "\n"
		. '[textarea* ' . $name . ' class:contact__textarea rows:3 placeholder "' . $placeholder . '"]' . "\n"
		. '</div>';
}

// ─── CF7 forms ───────────────────────────────────────────────────────────────

$cf7_wrap_open  = '<div class="contact__form">';
$cf7_wrap_close = "\n" . '[submit class:contact__submit class:btn class:btn--accent "%s"]' . "\n" . '</div>';

$general_form = $cf7_wrap_open . "\n"
	. ek_pop_cf7_field( 'text*', 'your-name', 'Name', 'placeholder "Anna Petrova"' ) . "\n"
	. ek_pop_cf7_field( 'tel*', 'your-phone', 'Phone', 'placeholder "(416) 555 — 0000"' ) . "\n"
	. ek_pop_cf7_field( 'email*', 'your-email', 'Email', 'placeholder "anna@example.com"', true ) . "\n"
	. '<div class="contact__field contact__field--wide">' . "\n"
	. '<label class="contact__label">I\'m interested in</label>' . "\n"
	. '[select your-topic class:contact__input "Buying" "Selling" "Pre-construction" "Renting" "Just exploring"]' . "\n"
	. '</div>' . "\n"
	. ek_pop_cf7_textarea( 'your-message', 'Message', 'Tell me a little about what you\'re looking for…' ) . "\n"
	. sprintf( $cf7_wrap_close, 'Send message' );

$buyer_form = $cf7_wrap_open . "\n"
	. ek_pop_cf7_field( 'text*', 'your-name', 'Name', 'placeholder "Anna Petrova"' ) . "\n"
	. ek_pop_cf7_field( 'tel*', 'your-phone', 'Phone', 'placeholder "(416) 555 — 0000"' ) . "\n"
	. ek_pop_cf7_field( 'email*', 'your-email', 'Email', 'placeholder "anna@example.com"', true ) . "\n"
	. ek_pop_cf7_textarea( 'your-message', 'What are you after?', '2-bed condo in King West, under $1.2M, move late 2026…' ) . "\n"
	. sprintf( $cf7_wrap_close, 'Send my brief' );

$valuation_form = $cf7_wrap_open . "\n"
	. ek_pop_cf7_field( 'text*', 'your-name', 'Name', 'placeholder "Anna Petrova"' ) . "\n"
	. ek_pop_cf7_field( 'tel*', 'your-phone', 'Phone', 'placeholder "(416) 555 — 0000"' ) . "\n"
	. ek_pop_cf7_field( 'text*', 'property-address', 'Property address', 'placeholder "155 Yorkville Ave, #2104"', true ) . "\n"
	. ek_pop_cf7_textarea( 'your-message', 'Anything I should know?', 'Hoping to sell this fall, recently renovated kitchen…' ) . "\n"
	. sprintf( $cf7_wrap_close, 'Request valuation' );

$inquiry_form = $cf7_wrap_open . "\n"
	. ek_pop_cf7_field( 'text*', 'your-name', 'Name', 'placeholder "Anna Petrova"' ) . "\n"
	. ek_pop_cf7_field( 'email*', 'your-email', 'Email', 'placeholder "anna@example.com"' ) . "\n"
	. ek_pop_cf7_field( 'tel', 'your-phone', 'Phone', 'placeholder "(416) 555 — 0000"' ) . "\n"
	. ek_pop_cf7_textarea( 'your-message', 'Message', 'I\'d like to schedule a showing or learn more about this property…' ) . "\n"
	. sprintf( $cf7_wrap_close, 'Send inquiry' );

$newsletter_form = $cf7_wrap_open . "\n"
	. ek_pop_cf7_field( 'email*', 'your-email', 'Email', 'placeholder "anna@example.com"', true ) . "\n"
	. sprintf( $cf7_wrap_close, 'Subscribe' );

$cf7_ids = array(
	'general'   => ek_pop_create_cf7_form(
		'EK — General Contact',
		$general_form,
		'[EK] New contact message',
		"From: [your-name] <[your-email]>\nPhone: [your-phone]\nTopic: [your-topic]\n\n[your-message]"
	),
	'buyer'     => ek_pop_create_cf7_form(
		'EK — Buyer Brief',
		$buyer_form,
		'[EK] New buyer brief',
		"From: [your-name] <[your-email]>\nPhone: [your-phone]\n\nBrief:\n[your-message]"
	),
	'valuation' => ek_pop_create_cf7_form(
		'EK — Valuation Request',
		$valuation_form,
		'[EK] Valuation request',
		"From: [your-name] <[your-phone]>\nProperty: [property-address]\n\n[your-message]"
	),
	'inquiry'   => ek_pop_create_cf7_form(
		'EK — Listing Inquiry',
		$inquiry_form,
		'[EK] Listing inquiry',
		"From: [your-name] <[your-email]>\nPhone: [your-phone]\n\n[your-message]"
	),
	'newsletter' => ek_pop_create_cf7_form(
		'EK — Newsletter',
		$newsletter_form,
		'[EK] Newsletter signup',
		"New subscriber: [your-email]"
	),
);

// ─── Site settings ───────────────────────────────────────────────────────────

$contact_page = get_page_by_path( 'contact' );
$contact_url  = $contact_page ? get_permalink( $contact_page->ID ) : home_url( '/contact/' );

if ( function_exists( 'update_field' ) ) {
	update_field( 'phone', '647.273.5450', 'option' );
	update_field( 'email', 'elina@elinakatkova.ca', 'option' );
	update_field( 'office_address', "Royal LePage Signature Realty\n1280 Finch Ave W, Suite 312\nToronto, ON M3J 3K6", 'option' );
	update_field( 'contact_page', $contact_url, 'option' );
	update_field( 'copyright_text', '© ' . gmdate( 'Y' ) . ' Elina Katkova · Royal LePage Signature Realty', 'option' );
	update_field( 'brand_name', 'Elina Katkova', 'option' );
	update_field( 'brand_role', 'Broker', 'option' );
	update_field( 'brand_role_long', 'Broker · Toronto · GTA', 'option' );
	update_field( 'agent_bio', 'Independent broker working with families, investors and pre-construction buyers across Toronto and the GTA since 2009.', 'option' );
	update_field( 'cf7_form_general', $cf7_ids['general'], 'option' );
	update_field( 'cf7_form_buyer', $cf7_ids['buyer'], 'option' );
	update_field( 'cf7_form_valuation', $cf7_ids['valuation'], 'option' );
	update_field( 'cf7_form_inquiry', $cf7_ids['inquiry'], 'option' );
	update_field( 'cf7_form_newsletter', $cf7_ids['newsletter'], 'option' );
	update_field(
		'social_links',
		array(
			array( 'label' => 'Instagram', 'url' => 'https://www.instagram.com/' ),
			array( 'label' => 'Facebook', 'url' => 'https://www.facebook.com/' ),
			array( 'label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/' ),
		),
		'option'
	);
}

// ─── Page URLs ───────────────────────────────────────────────────────────────

$home_id     = (int) get_option( 'page_on_front' );
$about_id    = (int) ( get_page_by_path( 'about' ) ? get_page_by_path( 'about' )->ID : 0 );
$buy_id      = (int) ( get_page_by_path( 'buy' ) ? get_page_by_path( 'buy' )->ID : 0 );
$sell_id     = (int) ( get_page_by_path( 'sell' ) ? get_page_by_path( 'sell' )->ID : 0 );
$contact_id  = (int) ( $contact_page ? $contact_page->ID : 0 );
$journal_id  = (int) ( get_page_by_path( 'journal' ) ? get_page_by_path( 'journal' )->ID : 0 );
$listings_url = get_post_type_archive_link( 'listing' );

$home_url    = $home_id ? get_permalink( $home_id ) : home_url( '/' );
$about_url   = $about_id ? get_permalink( $about_id ) : home_url( '/about/' );
$buy_url     = $buy_id ? get_permalink( $buy_id ) : home_url( '/buy/' );
$sell_url    = $sell_id ? get_permalink( $sell_id ) : home_url( '/sell/' );
$journal_url = $journal_id ? get_permalink( $journal_id ) : home_url( '/journal/' );

// ─── Shared testimonial data ──────────────────────────────────────────────────

$testimonial_rows = array(
	array(
		'quote'         => 'Elina sold our Yorkville condo in nine days, two percent above ask. She handled every showing herself.',
		'name'          => 'Anna & Mark T.',
		'location'      => 'Yorkville',
		'property_type' => 'Condo · 2025',
	),
	array(
		'quote'         => 'First-time buyers, didn\'t know where to start. Elina walked us through pre-approval, mortgage, and three offers before we closed.',
		'name'          => 'Daniyar K.',
		'location'      => 'Vaughan',
		'property_type' => 'House · 2024',
	),
	array(
		'quote'         => 'Picked up two pre-construction units with her guidance — both have appreciated. She negotiates like a lawyer.',
		'name'          => 'Sergei V.',
		'location'      => 'King West',
		'property_type' => 'Investment · 2023',
	),
);

$testimonial_data = ek_pop_repeater(
	'items',
	'field_ekt_items',
	$testimonial_rows,
	array(
		'quote'         => 'field_ekt_item_quote',
		'name'          => 'field_ekt_item_name',
		'location'      => 'field_ekt_item_location',
		'property_type' => 'field_ekt_item_property_type',
	)
);

// ─── Home page ───────────────────────────────────────────────────────────────

$home_content = ek_pop_block(
	'ek/hero-home',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow'    => ek_pop_entry( 'field_ek_hero_home_eyebrow', 'Toronto · GTA · Residential & Commercial' ),
				'title'      => ek_pop_entry( 'field_ek_hero_home_title', 'A thoughtful approach to <em>buying & selling</em> in the GTA.' ),
				'lead'       => ek_pop_entry( 'field_ek_hero_home_lead', 'Independent broker working with families, investors and pre-construction buyers across Toronto and the Greater Toronto Area since 2009.' ),
				'cta1_label' => ek_pop_entry( 'field_ek_hero_home_cta1_label', 'Buy with Elina' ),
				'cta1_url'   => ek_pop_entry( 'field_ek_hero_home_cta1_url', $buy_url ),
				'cta2_label' => ek_pop_entry( 'field_ek_hero_home_cta2_label', 'Sell with Elina' ),
				'cta2_url'   => ek_pop_entry( 'field_ek_hero_home_cta2_url', $sell_url ),
			)
		),
		ek_pop_repeater(
			'trust_stats',
			'field_ek_hero_home_trust_stats',
			array(
				array( 'number' => '17', 'label' => 'Years of experience' ),
				array( 'number' => '$340M+', 'label' => 'Sold to date' ),
				array( 'number' => '4.9★', 'label' => 'Google reviews' ),
			),
			array(
				'number' => 'field_ek_hero_home_trust_number',
				'label'  => 'field_ek_hero_home_trust_label',
			)
		)
	)
)
. ek_pop_block(
	'ek/category-tiles',
	ek_pop_fields(
		array(
			'eyebrow'    => ek_pop_entry( 'field_ekct_eyebrow', 'Browse the market' ),
			'title'      => ek_pop_entry( 'field_ekct_title', 'Find a home by <em>category</em>.' ),
			'link_label' => ek_pop_entry( 'field_ekct_link_label', 'View all listings →' ),
			'link_url'   => ek_pop_entry( 'field_ekct_link_url', $listings_url ),
			'source'     => ek_pop_entry( 'field_ekct_source', 'taxonomy' ),
		)
	)
)
. ek_pop_block(
	'ek/featured-listings',
	ek_pop_fields(
		array(
			'eyebrow'    => ek_pop_entry( 'field_ekfl_eyebrow', 'Featured · Just listed' ),
			'title'      => ek_pop_entry( 'field_ekfl_title', 'Three for <em>this week</em>.' ),
			'link_label' => ek_pop_entry( 'field_ekfl_link_label', 'All listings →' ),
			'link_url'   => ek_pop_entry( 'field_ekfl_link_url', $listings_url ),
			'source'     => ek_pop_entry( 'field_ekfl_source', 'featured' ),
			'count'      => ek_pop_entry( 'field_ekfl_count', 3 ),
		)
	)
)
. ek_pop_block(
	'ek/about-snippet',
	ek_pop_fields(
		array(
			'eyebrow'    => ek_pop_entry( 'field_ekas_eyebrow', 'About Elina' ),
			'quote'      => ek_pop_entry( 'field_ekas_quote', '"Real estate is the most personal business decision most of us ever make. I treat it that way."' ),
			'body'       => ek_pop_entry( 'field_ekas_body', 'Born in Moscow, working in Toronto since 2007 and licensed since 2009, I work with first-time buyers, families upgrading, and investors building portfolios across the GTA. Bilingual (English / Russian) — and I read every contract twice.' ),
			'signature'  => ek_pop_entry( 'field_ekas_signature', '— Elina' ),
			'cta_label'  => ek_pop_entry( 'field_ekas_cta_label', 'Read my full story' ),
			'cta_url'    => ek_pop_entry( 'field_ekas_cta_url', $about_url ),
		)
	)
)
. ek_pop_block(
	'ek/buy-sell-split',
	array_merge(
		ek_pop_fields(
			array(
				'buy_title'      => ek_pop_entry( 'field_ekbss_buy_title', 'Buying in <em>the GTA</em>' ),
				'buy_body'       => ek_pop_entry( 'field_ekbss_buy_body', 'Curated property search, pre-construction access, mortgage broker introductions, and negotiation that protects your downside.' ),
				'buy_cta_label'  => ek_pop_entry( 'field_ekbss_buy_cta_label', 'Start your search →' ),
				'buy_cta_url'    => ek_pop_entry( 'field_ekbss_buy_cta_url', $buy_url ),
				'sell_title'     => ek_pop_entry( 'field_ekbss_sell_title', 'Selling for <em>more</em>' ),
				'sell_body'      => ek_pop_entry( 'field_ekbss_sell_body', 'A full marketing package — staging, professional photo & video, social distribution, and pricing strategy backed by current GTA data.' ),
				'sell_cta_label' => ek_pop_entry( 'field_ekbss_sell_cta_label', 'Get a free valuation →' ),
				'sell_cta_url'   => ek_pop_entry( 'field_ekbss_sell_cta_url', $sell_url ),
			)
		),
		ek_pop_repeater(
			'buy_list',
			'field_ekbss_buy_list',
			array(
				array( 'item' => 'Resale + pre-construction inventory' ),
				array( 'item' => 'Neighbourhood-level guidance' ),
				array( 'item' => 'Bilingual support · EN / RU' ),
			),
			array( 'item' => 'field_ekbss_buy_list_item' )
		),
		ek_pop_repeater(
			'sell_list',
			'field_ekbss_sell_list',
			array(
				array( 'item' => 'Free home valuation, no obligation' ),
				array( 'item' => 'Staging & pre-listing prep' ),
				array( 'item' => 'Targeted marketing across MLS + social' ),
			),
			array( 'item' => 'field_ekbss_sell_list_item' )
		)
	)
)
. ek_pop_block(
	'ek/neighbourhoods-grid',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow' => ek_pop_entry( 'field_ekng_eyebrow', 'GTA neighbourhoods' ),
				'title'   => ek_pop_entry( 'field_ekng_title', 'Where you might want to <em>live</em>.' ),
			)
		),
		ek_pop_repeater(
			'items',
			'field_ekng_items',
			array(
				array( 'name' => 'Yorkville', 'region' => 'Toronto · Central', 'avg_price' => '$1.8M', 'active_count' => '42 active', 'url' => $listings_url, 'size' => 'large' ),
				array( 'name' => 'Forest Hill', 'region' => '', 'avg_price' => '$3.4M', 'active_count' => '18 active', 'url' => $listings_url, 'size' => 'small' ),
				array( 'name' => 'King West', 'region' => '', 'avg_price' => '$1.1M', 'active_count' => '76 active', 'url' => $listings_url, 'size' => 'small' ),
				array( 'name' => 'Richmond Hill', 'region' => '', 'avg_price' => '$1.6M', 'active_count' => '54 active', 'url' => $listings_url, 'size' => 'small' ),
				array( 'name' => 'Vaughan', 'region' => '', 'avg_price' => '$1.4M', 'active_count' => '89 active', 'url' => $listings_url, 'size' => 'small' ),
			),
			array(
				'name'          => 'field_ekng_item_name',
				'region'        => 'field_ekng_item_region',
				'avg_price'     => 'field_ekng_item_avg_price',
				'active_count'  => 'field_ekng_item_active_count',
				'url'           => 'field_ekng_item_url',
				'size'          => 'field_ekng_item_size',
			)
		)
	)
)
. ek_pop_block(
	'ek/testimonials',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow'      => ek_pop_entry( 'field_ekt_eyebrow', 'What clients say' ),
				'title'        => ek_pop_entry( 'field_ekt_title', 'Built on <em>repeat business</em>.' ),
				'source'       => ek_pop_entry( 'field_ekt_source', 'repeater' ),
				'dark_section' => ek_pop_entry( 'field_ekt_dark_section', 1 ),
			)
		),
		$testimonial_data
	)
)
. ek_pop_block(
	'ek/blog-posts-grid',
	ek_pop_fields(
		array(
			'eyebrow'    => ek_pop_entry( 'field_ekbp_eyebrow', 'Market insights' ),
			'title'      => ek_pop_entry( 'field_ekbp_title', 'Recent <em>writing</em>.' ),
			'link_label' => ek_pop_entry( 'field_ekbp_link_label', 'All articles →' ),
			'link_url'   => ek_pop_entry( 'field_ekbp_link_url', $journal_url ),
			'source'     => ek_pop_entry( 'field_ekbp_source', 'recent' ),
			'count'      => ek_pop_entry( 'field_ekbp_count', 3 ),
		)
	)
)
. ek_pop_block(
	'ek/contact-form-section',
	ek_pop_fields(
		array(
			'eyebrow' => ek_pop_entry( 'field_ekcf_eyebrow', 'Get in touch' ),
			'title'   => ek_pop_entry( 'field_ekcf_title', 'Tell me about <em>your move</em>.' ),
			'body'    => ek_pop_entry( 'field_ekcf_body', 'No obligation, no scripts. Fill in what you can and I\'ll be in touch within a business day.' ),
			'variant' => ek_pop_entry( 'field_ekcf_variant', 'general' ),
		)
	)
)
. ek_pop_block(
	'ek/site-cta-strip',
	ek_pop_fields(
		array(
			'eyebrow'      => ek_pop_entry( 'field_ekcs_eyebrow', 'Get in touch' ),
			'title'        => ek_pop_entry( 'field_ekcs_title', 'Looking to <em>buy, sell, or invest</em> in the GTA?' ),
			'button_label' => ek_pop_entry( 'field_ekcs_button_label', 'Book a consultation' ),
			'button_url'   => ek_pop_entry( 'field_ekcs_button_url', $contact_url ),
		)
	)
);

// ─── About page ──────────────────────────────────────────────────────────────

$about_prose = '<div class="section__head"><span class="eyebrow">My story</span><h2 class="section-title">From Moscow to <em>Bloor-Yorkville</em>.</h2></div>'
	. '<p>I moved to Toronto in 2007 with two suitcases and a working knowledge of English I\'d later be grateful for every single day. I got my real-estate license in 2009, in the teeth of a downturn — which, in hindsight, was the best possible classroom. You learn the business properly when deals are hard to make.</p>'
	. '<p>What started with helping fellow newcomers find their first apartments became a practice spanning resale homes, downtown condos, pre-construction assignments and commercial space. I work on my own — not behind a team of juniors — so the person you meet at the first showing is the same person negotiating your offer at midnight.</p>'
	. '<p>I\'m bilingual, Russian and English, and a good part of my work is helping families navigate not just a transaction but a system that can feel opaque when it isn\'t your first language. I think that\'s where I\'m most useful.</p>';

$about_content = ek_pop_block(
	'ek/page-hero',
	ek_pop_fields(
		array(
			'layout'     => ek_pop_entry( 'field_ek_page_hero_layout', 'split' ),
			'eyebrow'    => ek_pop_entry( 'field_ek_page_hero_eyebrow', 'About Elina Katkova' ),
			'title'      => ek_pop_entry( 'field_ek_page_hero_title', 'Seventeen years of <em>quiet, careful</em> work in the GTA.' ),
			'lead'       => ek_pop_entry( 'field_ek_page_hero_lead', 'An independent broker who reads every contract twice, returns every call, and treats your move as the personal decision it is.' ),
			'cta1_label' => ek_pop_entry( 'field_ek_page_hero_cta1_label', 'Work with me' ),
			'cta1_url'   => ek_pop_entry( 'field_ek_page_hero_cta1_url', $contact_url ),
			'cta2_label' => ek_pop_entry( 'field_ek_page_hero_cta2_label', 'See current listings' ),
			'cta2_url'   => ek_pop_entry( 'field_ek_page_hero_cta2_url', $listings_url ),
		)
	)
)
. ek_pop_block(
	'ek/stat-band',
	array_merge(
		ek_pop_fields( array( 'dark_section' => ek_pop_entry( 'field_ek_stat_band_dark_section', 0 ) ) ),
		ek_pop_repeater(
			'stats',
			'field_ek_stat_band_stats',
			array(
				array( 'number' => '17', 'label' => 'Years licensed' ),
				array( 'number' => '$340M+', 'label' => 'Sold to date' ),
				array( 'number' => '480+', 'label' => 'Families served' ),
				array( 'number' => '4.9★', 'label' => 'Across 210 reviews' ),
			),
			array(
				'number' => 'field_ek_stat_band_number',
				'label'  => 'field_ek_stat_band_label',
			)
		)
	)
)
. ek_pop_block(
	'ek/prose-block',
	ek_pop_fields(
		array(
			'content'  => ek_pop_entry( 'field_ek_prose_block_content', $about_prose ),
			'centered' => ek_pop_entry( 'field_ek_prose_block_centered', 0 ),
			'dropcap'  => ek_pop_entry( 'field_ek_prose_block_dropcap', 1 ),
		)
	)
)
. ek_pop_block(
	'ek/feature-row',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow' => ek_pop_entry( 'field_ek_feature_row_eyebrow', 'How I work' ),
				'title'   => ek_pop_entry( 'field_ek_feature_row_title', 'Slow questions, <em>fast execution</em>.' ),
				'body'    => ek_pop_entry( 'field_ek_feature_row_body', 'Before we look at a single listing I want to understand what you\'re actually solving for — not just beds and baths, but the life you\'re trying to build. Then I move quickly, because in this market hesitation is expensive.' ),
				'flip'    => ek_pop_entry( 'field_ek_feature_row_flip', 0 ),
			)
		),
		ek_pop_repeater(
			'list',
			'field_ek_feature_row_list',
			array(
				array( 'text' => 'One point of contact — me, start to finish' ),
				array( 'text' => 'Honest pricing, even when it costs me the listing' ),
				array( 'text' => 'Every document explained in plain language' ),
			),
			array( 'text' => 'field_ek_feature_row_list_text' )
		)
	)
)
. ek_pop_block(
	'ek/feature-row',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow' => ek_pop_entry( 'field_ek_feature_row_eyebrow', 'What I bring' ),
				'title'   => ek_pop_entry( 'field_ek_feature_row_title', 'A network built over <em>a decade</em>.' ),
				'body'    => ek_pop_entry( 'field_ek_feature_row_body', 'Mortgage brokers, inspectors, stagers, lawyers, contractors — the people who quietly make a transaction work. After seventeen years I know who actually picks up the phone on a Sunday.' ),
				'flip'    => ek_pop_entry( 'field_ek_feature_row_flip', 1 ),
			)
		),
		ek_pop_repeater(
			'list',
			'field_ek_feature_row_list',
			array(
				array( 'text' => 'Pre-construction allocations before public release' ),
				array( 'text' => 'Trusted trades for pre-listing prep' ),
				array( 'text' => 'Bilingual legal & mortgage referrals' ),
			),
			array( 'text' => 'field_ek_feature_row_list_text' )
		)
	)
)
. ek_pop_block(
	'ek/credentials-list',
	ek_pop_repeater(
		'items',
		'field_ekcl_items',
		array(
			array( 'key' => 'Brokerage', 'value' => 'Royal LePage Signature Realty' ),
			array( 'key' => 'Designation', 'value' => 'Broker · RECO registered' ),
			array( 'key' => 'Member', 'value' => 'TRREB · OREA · CREA' ),
			array( 'key' => 'Licensed since', 'value' => '2009' ),
			array( 'key' => 'Languages', 'value' => 'English · Russian' ),
			array( 'key' => 'Service area', 'value' => 'Toronto & the Greater Toronto Area' ),
		),
		array(
			'key'   => 'field_ekcl_item_key',
			'value' => 'field_ekcl_item_value',
		)
	)
)
. ek_pop_block(
	'ek/testimonials',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow'      => ek_pop_entry( 'field_ekt_eyebrow', 'In their words' ),
				'title'        => ek_pop_entry( 'field_ekt_title', 'Built on <em>repeat business</em>.' ),
				'source'       => ek_pop_entry( 'field_ekt_source', 'repeater' ),
				'dark_section' => ek_pop_entry( 'field_ekt_dark_section', 1 ),
			)
		),
		$testimonial_data
	)
)
. ek_pop_block(
	'ek/cta-band',
	ek_pop_fields(
		array(
			'title'        => ek_pop_entry( 'field_ek_cta_band_title', 'Let\'s talk about <em>your move</em> — no pressure, no scripts.' ),
			'button_label' => ek_pop_entry( 'field_ek_cta_band_button_label', 'Book a consultation' ),
			'button_url'   => ek_pop_entry( 'field_ek_cta_band_button_url', $contact_url ),
			'dark_section' => ek_pop_entry( 'field_ek_cta_band_dark_section', 0 ),
		)
	)
);

// ─── Buy page ────────────────────────────────────────────────────────────────

$buy_content = ek_pop_block(
	'ek/page-hero',
	ek_pop_fields(
		array(
			'layout'     => ek_pop_entry( 'field_ek_page_hero_layout', 'split' ),
			'eyebrow'    => ek_pop_entry( 'field_ek_page_hero_eyebrow', 'Buying in the GTA' ),
			'title'      => ek_pop_entry( 'field_ek_page_hero_title', 'Find the right home — and <em>don\'t overpay</em> for it.' ),
			'lead'       => ek_pop_entry( 'field_ek_page_hero_lead', 'From first-time buyers to seasoned investors, I help you search smarter, access pre-construction early, and negotiate from a position of knowledge.' ),
			'cta1_label' => ek_pop_entry( 'field_ek_page_hero_cta1_label', 'Start your search' ),
			'cta1_url'   => ek_pop_entry( 'field_ek_page_hero_cta1_url', $buy_url . '#start' ),
			'cta2_label' => ek_pop_entry( 'field_ek_page_hero_cta2_label', 'Browse listings' ),
			'cta2_url'   => ek_pop_entry( 'field_ek_page_hero_cta2_url', $listings_url ),
		)
	)
)
. ek_pop_block(
	'ek/value-cards',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow' => ek_pop_entry( 'field_ekvc_eyebrow', 'Why work with me' ),
				'title'   => ek_pop_entry( 'field_ekvc_title', 'An advocate on <em>your side</em> of the table.' ),
			)
		),
		ek_pop_repeater(
			'cards',
			'field_ekvc_cards',
			array(
				array( 'key' => '01', 'title' => 'Curated search', 'body' => 'You\'ll see properties matched to your brief — not a firehose of MLS links. I filter so you don\'t have to.' ),
				array( 'key' => '02', 'title' => 'Pre-construction access', 'body' => 'Platinum-stage allocations on select projects before they reach the public — often the best entry price.' ),
				array( 'key' => '03', 'title' => 'Negotiation that protects you', 'body' => 'Conditions, timelines and price — structured to protect your downside, not just close a deal.' ),
			),
			array(
				'key'   => 'field_ekvc_card_key',
				'title' => 'field_ekvc_card_title',
				'body'  => 'field_ekvc_card_body',
			)
		)
	)
)
. ek_pop_block(
	'ek/process-steps',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow' => ek_pop_entry( 'field_ekps_eyebrow', 'The process' ),
				'title'   => ek_pop_entry( 'field_ekps_title', 'From first call to <em>keys in hand</em>.' ),
				'columns' => ek_pop_entry( 'field_ekps_columns', '4' ),
			)
		),
		ek_pop_repeater(
			'steps',
			'field_ekps_steps',
			array(
				array( 'number' => 'Step 01', 'title' => 'Consultation', 'body' => 'We talk through your goals, budget, timeline and the neighbourhoods that fit your life.' ),
				array( 'number' => 'Step 02', 'title' => 'Pre-approval', 'body' => 'I connect you with bilingual mortgage brokers so you know exactly what you can offer.' ),
				array( 'number' => 'Step 03', 'title' => 'Search & tour', 'body' => 'Curated listings, private showings, and honest read-outs on each property\'s real value.' ),
				array( 'number' => 'Step 04', 'title' => 'Offer & close', 'body' => 'Strategy, negotiation, inspection, lawyer hand-off — explained at every step.' ),
			),
			array(
				'number' => 'field_ekps_step_number',
				'title'  => 'field_ekps_step_title',
				'body'   => 'field_ekps_step_body',
			)
		)
	)
)
. ek_pop_block(
	'ek/feature-row',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow' => ek_pop_entry( 'field_ek_feature_row_eyebrow', 'Pre-construction' ),
				'title'   => ek_pop_entry( 'field_ek_feature_row_title', 'Buy <em>before</em> the crowd.' ),
				'body'    => ek_pop_entry( 'field_ek_feature_row_body', 'Pre-construction is where a lot of GTA wealth has been built — but it rewards the informed and punishes the rest. I help you read the fine print: deposit structure, occupancy fees, assignment clauses and realistic appreciation.' ),
				'flip'    => ek_pop_entry( 'field_ek_feature_row_flip', 0 ),
			)
		),
		ek_pop_repeater(
			'list',
			'field_ek_feature_row_list',
			array(
				array( 'text' => 'Platinum & VIP allocations' ),
				array( 'text' => 'Deposit & closing-cost modelling' ),
				array( 'text' => 'Assignment & lease-on-occupancy strategy' ),
			),
			array( 'text' => 'field_ek_feature_row_list_text' )
		)
	)
)
. ek_pop_block(
	'ek/cta-band',
	ek_pop_fields(
		array(
			'title'        => ek_pop_entry( 'field_ek_cta_band_title', 'Ready to see what\'s <em>actually</em> out there?' ),
			'button_label' => ek_pop_entry( 'field_ek_cta_band_button_label', 'Set up a search' ),
			'button_url'   => ek_pop_entry( 'field_ek_cta_band_button_url', $buy_url . '#start' ),
			'dark_section' => ek_pop_entry( 'field_ek_cta_band_dark_section', 1 ),
		)
	)
)
. ek_pop_block(
	'ek/faq-accordion',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow' => ek_pop_entry( 'field_ekfaq_eyebrow', 'Common questions' ),
				'title'   => ek_pop_entry( 'field_ekfaq_title', 'Buying, <em>answered</em>.' ),
			)
		),
		ek_pop_repeater(
			'items',
			'field_ekfaq_items',
			array(
				array( 'question' => 'How much do I need for a down payment in the GTA?', 'answer' => 'For homes under $500K, 5% minimum. Between $500K–$1M it\'s 5% on the first $500K and 10% on the balance. At $1M and above, 20% is required. I\'ll model your exact numbers with a mortgage broker before we start touring.' ),
				array( 'question' => 'Does it cost me anything to work with you as a buyer?', 'answer' => 'In most resale transactions the seller\'s side pays the buying agent\'s commission, so my representation typically costs you nothing directly. I\'ll always be transparent about any exceptions before you commit.' ),
				array( 'question' => 'What\'s the catch with pre-construction?', 'answer' => 'Occupancy fees, closing costs, and assignment restrictions are where buyers get surprised. I walk you through the full cost picture — not just the sticker price — before you sign.' ),
				array( 'question' => 'Can you help if English isn\'t my first language?', 'answer' => 'Yes — I work in both English and Russian, and a large part of my practice is helping newcomers navigate the process and paperwork with confidence.' ),
			),
			array(
				'question' => 'field_ekfaq_question',
				'answer'   => 'field_ekfaq_answer',
			)
		)
	)
)
. ek_pop_block(
	'ek/contact-form-section',
	ek_pop_fields(
		array(
			'eyebrow' => ek_pop_entry( 'field_ekcf_eyebrow', 'Start your search' ),
			'title'   => ek_pop_entry( 'field_ekcf_title', 'Tell me what you\'re <em>looking for</em>.' ),
			'body'    => ek_pop_entry( 'field_ekcf_body', 'A few details and I\'ll start sending matched listings — including pre-construction you won\'t find on the public boards.' ),
			'variant' => ek_pop_entry( 'field_ekcf_variant', 'buyer' ),
		)
	),
	'start'
);

// ─── Sell page ───────────────────────────────────────────────────────────────

$sell_content = ek_pop_block(
	'ek/page-hero',
	ek_pop_fields(
		array(
			'layout'     => ek_pop_entry( 'field_ek_page_hero_layout', 'split' ),
			'eyebrow'    => ek_pop_entry( 'field_ek_page_hero_eyebrow', 'Selling in the GTA' ),
			'title'      => ek_pop_entry( 'field_ek_page_hero_title', 'Sell for <em>more</em>, with less of the stress.' ),
			'lead'       => ek_pop_entry( 'field_ek_page_hero_lead', 'Staging, professional media, targeted marketing and pricing backed by current data — a complete package designed to get your home in front of the right buyers.' ),
			'cta1_label' => ek_pop_entry( 'field_ek_page_hero_cta1_label', 'Get a free valuation' ),
			'cta1_url'   => ek_pop_entry( 'field_ek_page_hero_cta1_url', $sell_url . '#valuation' ),
			'cta2_label' => ek_pop_entry( 'field_ek_page_hero_cta2_label', 'See how it works' ),
			'cta2_url'   => ek_pop_entry( 'field_ek_page_hero_cta2_url', $sell_url . '#process' ),
		)
	)
)
. ek_pop_block(
	'ek/stat-band',
	array_merge(
		ek_pop_fields( array( 'dark_section' => ek_pop_entry( 'field_ek_stat_band_dark_section', 0 ) ) ),
		ek_pop_repeater(
			'stats',
			'field_ek_stat_band_stats',
			array(
				array( 'number' => '102%', 'label' => 'Avg. of asking achieved' ),
				array( 'number' => '18', 'label' => 'Avg. days on market' ),
				array( 'number' => '$340M+', 'label' => 'Sold to date' ),
				array( 'number' => '4.9★', 'label' => 'Seller reviews' ),
			),
			array(
				'number' => 'field_ek_stat_band_number',
				'label'  => 'field_ek_stat_band_label',
			)
		)
	)
)
. ek_pop_block(
	'ek/value-cards',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow' => ek_pop_entry( 'field_ekvc_eyebrow', 'The package' ),
				'title'   => ek_pop_entry( 'field_ekvc_title', 'Everything included — <em>nothing nickel-and-dimed</em>.' ),
			)
		),
		ek_pop_repeater(
			'cards',
			'field_ekvc_cards',
			array(
				array( 'key' => '01', 'title' => 'Staging & prep', 'body' => 'Professional staging consult and trusted trades for the small fixes that change a first impression.' ),
				array( 'key' => '02', 'title' => 'Photo, video & floor plans', 'body' => 'Magazine-grade photography, a cinematic walkthrough, and accurate floor plans buyers actually trust.' ),
				array( 'key' => '03', 'title' => 'Targeted marketing', 'body' => 'MLS, social campaigns, email to my buyer network, and bilingual reach into the diaspora market.' ),
			),
			array(
				'key'   => 'field_ekvc_card_key',
				'title' => 'field_ekvc_card_title',
				'body'  => 'field_ekvc_card_body',
			)
		)
	)
)
. ek_pop_block(
	'ek/process-steps',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow' => ek_pop_entry( 'field_ekps_eyebrow', 'The process' ),
				'title'   => ek_pop_entry( 'field_ekps_title', 'From valuation to <em>sold</em>.' ),
				'columns' => ek_pop_entry( 'field_ekps_columns', '3' ),
			)
		),
		ek_pop_repeater(
			'steps',
			'field_ekps_steps',
			array(
				array( 'number' => 'Step 01', 'title' => 'Valuation & strategy', 'body' => 'A free, data-backed valuation and a pricing strategy tuned to your timeline and the current market.' ),
				array( 'number' => 'Step 02', 'title' => 'Prep & launch', 'body' => 'Staging, media, and a coordinated launch so your home arrives to market with momentum.' ),
				array( 'number' => 'Step 03', 'title' => 'Offers & close', 'body' => 'I manage showings, review every offer with you, negotiate hard, and steer the deal to closing.' ),
			),
			array(
				'number' => 'field_ekps_step_number',
				'title'  => 'field_ekps_step_title',
				'body'   => 'field_ekps_step_body',
			)
		)
	),
	'process'
)
. ek_pop_block(
	'ek/feature-row',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow' => ek_pop_entry( 'field_ek_feature_row_eyebrow', 'Marketing' ),
				'title'   => ek_pop_entry( 'field_ek_feature_row_title', 'Seen by the <em>right</em> buyers.' ),
				'body'    => ek_pop_entry( 'field_ek_feature_row_body', 'A beautiful listing nobody sees doesn\'t sell. I pair premium media with a distribution plan that reaches active buyers across MLS, social, and my own network — in both English and Russian.' ),
				'flip'    => ek_pop_entry( 'field_ek_feature_row_flip', 1 ),
			)
		),
		ek_pop_repeater(
			'list',
			'field_ek_feature_row_list',
			array(
				array( 'text' => 'Professional photo, video & drone' ),
				array( 'text' => 'Paid social + retargeting campaigns' ),
				array( 'text' => 'Direct reach to qualified buyers' ),
			),
			array( 'text' => 'field_ek_feature_row_list_text' )
		)
	)
)
. ek_pop_block(
	'ek/cta-band',
	ek_pop_fields(
		array(
			'title'        => ek_pop_entry( 'field_ek_cta_band_title', 'Curious what your home is <em>worth</em> today?' ),
			'button_label' => ek_pop_entry( 'field_ek_cta_band_button_label', 'Get a free valuation' ),
			'button_url'   => ek_pop_entry( 'field_ek_cta_band_button_url', $sell_url . '#valuation' ),
			'dark_section' => ek_pop_entry( 'field_ek_cta_band_dark_section', 1 ),
		)
	)
)
. ek_pop_block(
	'ek/faq-accordion',
	array_merge(
		ek_pop_fields(
			array(
				'eyebrow' => ek_pop_entry( 'field_ekfaq_eyebrow', 'Common questions' ),
				'title'   => ek_pop_entry( 'field_ekfaq_title', 'Selling, <em>answered</em>.' ),
			)
		),
		ek_pop_repeater(
			'items',
			'field_ekfaq_items',
			array(
				array( 'question' => 'What does it cost to sell with you?', 'answer' => 'Commission is agreed up front and covers the full package — staging consult, professional media, marketing and negotiation. No hidden line items. We\'ll walk through the numbers at the valuation.' ),
				array( 'question' => 'How do you decide on the listing price?', 'answer' => 'Recent comparable sales, current active competition, the condition of your home, and your timeline. I\'d rather give you an honest number than win the listing with an inflated one that sits on the market.' ),
				array( 'question' => 'Do I need to stage and renovate first?', 'answer' => 'Rarely a full renovation — usually targeted prep with the highest return. The staging consult is included, and I\'ll tell you honestly what\'s worth doing and what isn\'t.' ),
				array( 'question' => 'How long will it take to sell?', 'answer' => 'My listings average 18 days on market, but it depends on price point, season and neighbourhood. I\'ll give you a realistic timeline for your specific property.' ),
			),
			array(
				'question' => 'field_ekfaq_question',
				'answer'   => 'field_ekfaq_answer',
			)
		)
	)
)
. ek_pop_block(
	'ek/contact-form-section',
	ek_pop_fields(
		array(
			'eyebrow' => ek_pop_entry( 'field_ekcf_eyebrow', 'Free home valuation' ),
			'title'   => ek_pop_entry( 'field_ekcf_title', 'Find out what your <em>home is worth</em>.' ),
			'body'    => ek_pop_entry( 'field_ekcf_body', 'No obligation. Share a few details and I\'ll prepare a data-backed valuation and a plan to sell for the best price.' ),
			'variant' => ek_pop_entry( 'field_ekcf_variant', 'valuation' ),
		)
	),
	'valuation'
);

// ─── Contact page ────────────────────────────────────────────────────────────

$map_embed = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2880.0!2d-79.48!3d43.78!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTI4MCBGaW5jaCBBdmUgVw!5e0!3m2!1sen!2sca!4v1';

$contact_content = ek_pop_block(
	'ek/page-hero',
	ek_pop_fields(
		array(
			'layout'  => ek_pop_entry( 'field_ek_page_hero_layout', 'text-only' ),
			'eyebrow' => ek_pop_entry( 'field_ek_page_hero_eyebrow', 'Contact' ),
			'title'   => ek_pop_entry( 'field_ek_page_hero_title', 'Let\'s start a <em>conversation</em>.' ),
			'lead'    => ek_pop_entry( 'field_ek_page_hero_lead', 'Buying, selling, or just weighing your options in the GTA — reach out however suits you. I reply to every message within a business day.' ),
		)
	)
)
. ek_pop_block(
	'ek/contact-page-grid',
	array_merge(
		ek_pop_repeater(
			'blocks',
			'field_ekcp_blocks',
			array(
				array( 'key' => 'Call or text', 'value' => '647.273.5450', 'is_link' => 1 ),
				array( 'key' => 'Email', 'value' => 'elina@elinakatkova.ca', 'is_link' => 1 ),
				array( 'key' => 'Office', 'value' => "Royal LePage Signature Realty\n1280 Finch Ave W, Suite 312\nToronto, ON M3J 3K6", 'is_link' => 0 ),
			),
			array(
				'key'     => 'field_ekcp_block_key',
				'value'   => 'field_ekcp_block_value',
				'is_link' => 'field_ekcp_block_is_link',
			)
		),
		ek_pop_fields(
			array(
				'hours'     => ek_pop_entry( 'field_ekcp_hours', "Mon–Fri 9:00–19:00 · Sat 10:00–16:00\nSun by appointment" ),
				'languages' => ek_pop_entry( 'field_ekcp_languages', 'English · Russian' ),
				'show_map'  => ek_pop_entry( 'field_ekcp_show_map', 1 ),
				'map_embed' => ek_pop_entry( 'field_ekcp_map_embed', $map_embed ),
			)
		),
		ek_pop_repeater(
			'socials',
			'field_ekcp_socials',
			array(
				array( 'label' => 'Instagram', 'url' => 'https://www.instagram.com/' ),
				array( 'label' => 'Facebook', 'url' => 'https://www.facebook.com/' ),
				array( 'label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/' ),
			),
			array(
				'label' => 'field_ekcp_social_label',
				'url'   => 'field_ekcp_social_url',
			)
		)
	)
);

// ─── Update pages ────────────────────────────────────────────────────────────

$updates = array(
	$home_id    => $home_content,
	$about_id   => $about_content,
	$buy_id     => $buy_content,
	$sell_id    => $sell_content,
	$contact_id => $contact_content,
);

foreach ( $updates as $page_id => $content ) {
	if ( ! $page_id ) {
		continue;
	}
	wp_update_post(
		array(
			'ID'           => $page_id,
			'post_content' => $content,
		)
	);
}

echo "Populate complete.\n";
echo 'CF7 forms: general=' . $cf7_ids['general'] . ', buyer=' . $cf7_ids['buyer'] . ', valuation=' . $cf7_ids['valuation'] . ', inquiry=' . $cf7_ids['inquiry'] . ', newsletter=' . $cf7_ids['newsletter'] . "\n";
echo 'Pages updated: home=' . $home_id . ', about=' . $about_id . ', buy=' . $buy_id . ', sell=' . $sell_id . ', contact=' . $contact_id . "\n";
