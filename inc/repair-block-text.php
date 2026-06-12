<?php
/**
 * Permanently repair broken u003c / u0026 literals in ACF block post_content.
 *
 * Uses direct DB update to preserve JSON backslashes in serialized block attrs.
 *
 * Run: wp eval-file inc/repair-block-text.php
 * Dry run: wp eval-file inc/repair-block-text.php -- --dry-run
 *
 * @package ekatkova
 */

if ( ! defined( 'ABSPATH' ) ) {
	echo "Run via WP-CLI inside WordPress.\n";
	return;
}

require_once __DIR__ . '/helpers.php';

$dry_run = in_array( '--dry-run', $args ?? array(), true );

/**
 * Recursively fix string values in block data.
 *
 * @param mixed $value Value.
 * @return mixed
 */
function ek_repair_block_value( $value ) {
	if ( is_string( $value ) ) {
		return ekatkova_decode_block_text( $value );
	}
	if ( is_array( $value ) ) {
		foreach ( $value as $key => $item ) {
			$value[ $key ] = ek_repair_block_value( $item );
		}
	}
	return $value;
}

/**
 * Fix attrs on parsed blocks recursively.
 *
 * @param array $blocks Parsed blocks.
 * @return bool
 */
function ek_repair_parsed_blocks( &$blocks ) {
	$changed = false;

	foreach ( $blocks as &$block ) {
		$name = $block['blockName'] ?? '';
		if ( $name && str_starts_with( $name, 'ek/' ) && ! empty( $block['attrs']['data'] ) ) {
			$before = wp_json_encode( $block['attrs']['data'] );
			$block['attrs']['data'] = ek_repair_block_value( $block['attrs']['data'] );
			if ( $before !== wp_json_encode( $block['attrs']['data'] ) ) {
				$changed = true;
			}
		}

		if ( ! empty( $block['innerBlocks'] ) && ek_repair_parsed_blocks( $block['innerBlocks'] ) ) {
			$changed = true;
		}
	}

	return $changed;
}

/**
 * Serialize blocks without losing JSON unicode escapes on save.
 *
 * wp_update_post() slash handling can strip backslashes from \u003c in block JSON,
 * re-corrupting HTML into literal u003c. Direct DB write avoids that.
 *
 * @param int    $post_id Post ID.
 * @param string $content New post_content.
 * @return bool
 */
function ek_repair_save_post_content( $post_id, $content ) {
	global $wpdb;

	$result = $wpdb->update(
		$wpdb->posts,
		array(
			'post_content' => $content,
		),
		array( 'ID' => $post_id ),
		array( '%s' ),
		array( '%d' )
	);

	if ( false === $result ) {
		return false;
	}

	clean_post_cache( $post_id );
	return true;
}

/**
 * Check if parsed block data still contains broken literals.
 *
 * @param string $content Post content.
 * @return bool
 */
function ek_repair_content_still_broken( $content ) {
	$blocks = parse_blocks( $content );
	foreach ( $blocks as $block ) {
		$name = $block['blockName'] ?? '';
		if ( ! $name || ! str_starts_with( $name, 'ek/' ) || empty( $block['attrs']['data'] ) ) {
			continue;
		}
		foreach ( $block['attrs']['data'] as $key => $value ) {
			if ( str_starts_with( (string) $key, '_' ) || ! is_string( $value ) ) {
				continue;
			}
			if ( preg_match( '/u00[0-9a-fA-F]{2}/', $value ) ) {
				return true;
			}
		}
	}
	return false;
}

$post_types = array( 'page', 'post', 'listing', 'wpcf7_contact_form' );
$posts      = get_posts(
	array(
		'post_type'      => $post_types,
		'post_status'    => 'any',
		'posts_per_page' => -1,
	)
);

$repaired = 0;
$skipped  = 0;

echo $dry_run ? "=== Dry run ===\n\n" : "=== Repairing block text ===\n\n";

foreach ( $posts as $post ) {
	$content = (string) $post->post_content;
	if ( '' === $content || false === strpos( $content, 'wp:ek/' ) ) {
		continue;
	}

	$blocks = parse_blocks( $content );
	if ( ! ek_repair_parsed_blocks( $blocks ) ) {
		continue;
	}

	$new_content = '';
	foreach ( $blocks as $block ) {
		$new_content .= serialize_block( $block );
	}

	if ( ek_repair_content_still_broken( $new_content ) ) {
		echo "WARN: {$post->ID} {$post->post_title} — still broken after serialize (skipped)\n";
		++$skipped;
		continue;
	}

	if ( $dry_run ) {
		echo "Would repair: [{$post->ID}] {$post->post_title}\n";
		++$repaired;
		continue;
	}

	if ( ! ek_repair_save_post_content( $post->ID, $new_content ) ) {
		echo "ERROR: failed to save [{$post->ID}] {$post->post_title}\n";
		++$skipped;
		continue;
	}

	// Verify read-back.
	$verify = (string) get_post_field( 'post_content', $post->ID );
	if ( ek_repair_content_still_broken( $verify ) ) {
		echo "ERROR: [{$post->ID}] {$post->post_title} — verification failed\n";
		++$skipped;
		continue;
	}

	echo "Repaired: [{$post->ID}] {$post->post_title}\n";
	++$repaired;
}

echo "\nDone. Repaired: $repaired";
if ( $skipped ) {
	echo ", skipped/errors: $skipped";
}
echo "\n";

if ( ! $dry_run && $repaired > 0 ) {
	echo "\nRe-run audit: wp eval-file inc/audit-block-text.php\n";
}
