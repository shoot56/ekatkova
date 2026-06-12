<?php
/**
 * Fill empty ACF block text fields without overwriting images.
 *
 * Run: wp eval-file inc/patch-missing-block-fields.php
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
function ek_patch_entry( $key, $value ) {
	return array( $value, $key );
}

/**
 * Flatten field map into ACF block data array.
 *
 * @param array $fields Map of field name => array( value, key ).
 * @return array
 */
function ek_patch_fields( $fields ) {
	$data = array();
	foreach ( $fields as $name => $pair ) {
		$data[ $name ]       = $pair[0];
		$data[ '_' . $name ] = $pair[1];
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
function ek_patch_block( $block_name, $data ) {
	$attrs = array(
		'name' => $block_name,
		'data' => $data,
		'mode' => 'preview',
	);

	return '<!-- wp:' . $block_name . ' ' . wp_json_encode( $attrs ) . ' /-->' . "\n\n";
}

/**
 * Merge defaults into block data when values are empty.
 *
 * @param array $data     Current block data.
 * @param array $defaults Defaults from ek_pop_fields().
 * @return array
 */
function ek_patch_merge_defaults( $data, $defaults ) {
	foreach ( $defaults as $name => $value ) {
		if ( str_starts_with( $name, '_' ) ) {
			if ( ! isset( $data[ $name ] ) ) {
				$data[ $name ] = $value;
			}
			continue;
		}

		$current = $data[ $name ] ?? '';
		if ( '' === $current || null === $current ) {
			$data[ $name ]       = $value;
			$data[ '_' . $name ] = $defaults[ '_' . $name ] ?? ( $data[ '_' . $name ] ?? '' );
		}
	}

	return $data;
}

/**
 * Patch parsed blocks recursively.
 *
 * @param array $blocks   Parsed blocks.
 * @param array $patches  Map of block name => default data array.
 * @return bool
 */
function ek_patch_blocks( &$blocks, $patches ) {
	$changed = false;

	foreach ( $blocks as &$block ) {
		$name = $block['blockName'] ?? '';
		if ( $name && isset( $patches[ $name ] ) ) {
			if ( empty( $block['attrs']['data'] ) ) {
				$block['attrs']['data'] = $patches[ $name ];
				$changed                = true;
				echo "Filled empty $name\n";
			} else {
				$before = wp_json_encode( $block['attrs']['data'] );
				$block['attrs']['data'] = ek_patch_merge_defaults( $block['attrs']['data'], $patches[ $name ] );
				$after  = wp_json_encode( $block['attrs']['data'] );
				if ( $before !== $after ) {
					$changed = true;
					echo "Patched fields on $name\n";
				}
			}
		}

		if ( ! empty( $block['innerBlocks'] ) && ek_patch_blocks( $block['innerBlocks'], $patches ) ) {
			$changed = true;
		}
	}

	return $changed;
}

$about_url   = get_permalink( get_page_by_path( 'about' ) ) ?: home_url( '/about/' );
$contact_url = get_permalink( get_page_by_path( 'contact' ) ) ?: home_url( '/contact/' );

$home_patches = array(
	'ek/about-snippet' => ek_patch_fields(
		array(
			'eyebrow'   => ek_patch_entry( 'field_ekas_eyebrow', 'About Elina' ),
			'quote'     => ek_patch_entry( 'field_ekas_quote', '"Real estate is the most personal business decision most of us ever make. I treat it that way."' ),
			'body'      => ek_patch_entry( 'field_ekas_body', 'Born in Moscow, working in Toronto since 2007 and licensed since 2009, I work with first-time buyers, families upgrading, and investors building portfolios across the GTA. Bilingual (English / Russian) — and I read every contract twice.' ),
			'signature' => ek_patch_entry( 'field_ekas_signature', '— Elina' ),
			'cta_label' => ek_patch_entry( 'field_ekas_cta_label', 'Read my full story' ),
			'cta_url'   => ek_patch_entry( 'field_ekas_cta_url', $about_url ),
		)
	),
);

$about_prose = '<div class="section__head"><span class="eyebrow">My story</span><h2 class="section-title">From Moscow to <em>Bloor-Yorkville</em>.</h2></div>'
	. '<p>I moved to Toronto in 2007 with two suitcases and a working knowledge of English I\'d later be grateful for every single day. I got my real-estate license in 2009, in the teeth of a downturn — which, in hindsight, was the best possible classroom. You learn the business properly when deals are hard to make.</p>'
	. '<p>What started with helping fellow newcomers find their first apartments became a practice spanning resale homes, downtown condos, pre-construction assignments and commercial space. I work on my own — not behind a team of juniors — so the person you meet at the first showing is the same person negotiating your offer at midnight.</p>'
	. '<p>I\'m bilingual, Russian and English, and a good part of my work is helping families navigate not just a transaction but a system that can feel opaque when it isn\'t your first language. I think that\'s where I\'m most useful.</p>';

$about_patches = array(
	'ek/prose-block' => ek_patch_fields(
		array(
			'content'  => ek_patch_entry( 'field_ek_prose_block_content', $about_prose ),
			'centered' => ek_patch_entry( 'field_ek_prose_block_centered', 0 ),
			'dropcap'  => ek_patch_entry( 'field_ek_prose_block_dropcap', 1 ),
		)
	),
);

$page_jobs = array(
	(int) get_option( 'page_on_front' ) => array(
		'patches' => $home_patches,
		'append'  => array(
			ek_patch_block(
				'ek/site-cta-strip',
				ek_patch_fields(
					array(
						'eyebrow'      => ek_patch_entry( 'field_ekcs_eyebrow', 'Get in touch' ),
						'title'        => ek_patch_entry( 'field_ekcs_title', 'Looking to <em>buy, sell, or invest</em> in the GTA?' ),
						'button_label' => ek_patch_entry( 'field_ekcs_button_label', 'Book a consultation' ),
						'button_url'   => ek_patch_entry( 'field_ekcs_button_url', $contact_url ),
					)
				)
			),
		),
		'append_if_missing' => 'ek/site-cta-strip',
	),
	(int) ( get_page_by_path( 'about' ) ? get_page_by_path( 'about' )->ID : 0 ) => array(
		'patches' => $about_patches,
	),
);

foreach ( array_filter( $page_jobs ) as $page_id => $job ) {
	$content = get_post_field( 'post_content', $page_id );
	$blocks  = parse_blocks( $content );
	$changed = ek_patch_blocks( $blocks, $job['patches'] );

	if ( ! empty( $job['append_if_missing'] ) ) {
		$has_block = false;
		foreach ( $blocks as $block ) {
			if ( ( $block['blockName'] ?? '' ) === $job['append_if_missing'] ) {
				$has_block = true;
				break;
			}
		}
		if ( ! $has_block && ! empty( $job['append'] ) ) {
			foreach ( $job['append'] as $serialized ) {
				$blocks[] = parse_blocks( $serialized )[0];
			}
			$changed = true;
			echo "Appended {$job['append_if_missing']} to page $page_id\n";
		}
	}

	if ( ! $changed ) {
		continue;
	}

	$new_content = '';
	foreach ( $blocks as $block ) {
		$new_content .= serialize_block( $block );
	}

	wp_update_post(
		array(
			'ID'           => $page_id,
			'post_content' => $new_content,
		)
	);

	echo "Updated page ID $page_id\n";
}

echo "Done.\n";
