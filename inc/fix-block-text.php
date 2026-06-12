<?php
/**
 * Fix broken u003c / u0026 literals in ACF block data and dedupe primary menu.
 *
 * Run: wp eval-file inc/fix-block-text.php
 *
 * @package ekatkova
 */

if ( ! defined( 'ABSPATH' ) ) {
	echo "Run via WP-CLI inside WordPress.\n";
	return;
}

require_once __DIR__ . '/helpers.php';

/**
 * Recursively fix string values in block data.
 *
 * @param mixed $value Value.
 * @return mixed
 */
function ek_fix_block_value( $value ) {
	if ( is_string( $value ) ) {
		return ekatkova_decode_block_text( $value );
	}
	if ( is_array( $value ) ) {
		foreach ( $value as $key => $item ) {
			$value[ $key ] = ek_fix_block_value( $item );
		}
	}
	return $value;
}

/**
 * Fix attrs on parsed blocks recursively.
 *
 * @param array $blocks Parsed blocks.
 * @return bool Whether anything changed.
 */
function ek_fix_parsed_blocks( &$blocks ) {
	$changed = false;

	foreach ( $blocks as &$block ) {
		if ( ! empty( $block['blockName'] ) && str_starts_with( $block['blockName'], 'ek/' ) ) {
			if ( ! empty( $block['attrs']['data'] ) && is_array( $block['attrs']['data'] ) ) {
				$before = wp_json_encode( $block['attrs']['data'] );
				$block['attrs']['data'] = ek_fix_block_value( $block['attrs']['data'] );
				$after  = wp_json_encode( $block['attrs']['data'] );
				if ( $before !== $after ) {
					$changed = true;
				}
			}
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			if ( ek_fix_parsed_blocks( $block['innerBlocks'] ) ) {
				$changed = true;
			}
		}
	}

	return $changed;
}

$page_ids = array(
	(int) get_option( 'page_on_front' ),
	(int) ( get_page_by_path( 'about' ) ? get_page_by_path( 'about' )->ID : 0 ),
	(int) ( get_page_by_path( 'buy' ) ? get_page_by_path( 'buy' )->ID : 0 ),
	(int) ( get_page_by_path( 'sell' ) ? get_page_by_path( 'sell' )->ID : 0 ),
	(int) ( get_page_by_path( 'contact' ) ? get_page_by_path( 'contact' )->ID : 0 ),
);

$fixed_pages = 0;

foreach ( array_filter( $page_ids ) as $page_id ) {
	$content = get_post_field( 'post_content', $page_id );
	$blocks  = parse_blocks( $content );

	if ( ! ek_fix_parsed_blocks( $blocks ) ) {
		continue;
	}

	$new_content = '';
	foreach ( $blocks as $block ) {
		$new_content .= serialize_block( $block );
	}

	global $wpdb;
	$updated = $wpdb->update(
		$wpdb->posts,
		array( 'post_content' => $new_content ),
		array( 'ID' => $page_id ),
		array( '%s' ),
		array( '%d' )
	);

	if ( false === $updated ) {
		echo "Failed to save page ID $page_id\n";
		continue;
	}

	clean_post_cache( $page_id );

	$fixed_pages++;
	echo "Fixed block text on page ID $page_id\n";
}

// Remove duplicate Primary menu items (setup script ran twice).
$menu = wp_get_nav_menu_object( 'Primary' );
if ( $menu ) {
	$items   = wp_get_nav_menu_items( $menu->term_id );
	$seen    = array();
	$removed = 0;

	if ( is_array( $items ) ) {
		foreach ( $items as $item ) {
			$key = strtolower( trim( $item->title ) ) . '|' . trailingslashit( $item->url );
			if ( isset( $seen[ $key ] ) ) {
				wp_delete_post( (int) $item->ID, true );
				$removed++;
				continue;
			}
			$seen[ $key ] = true;
		}
	}

	echo "Removed $removed duplicate menu items.\n";
}

echo "Done. Pages fixed: $fixed_pages\n";
