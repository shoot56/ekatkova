<?php
/**
 * Audit block text encoding in the database.
 *
 * Run: wp eval-file inc/audit-block-text.php
 *
 * @package ekatkova
 */

if ( ! defined( 'ABSPATH' ) ) {
	echo "Run via WP-CLI inside WordPress.\n";
	return;
}

require_once __DIR__ . '/helpers.php';

/**
 * Detect broken JSON unicode literals in a string.
 *
 * @param string $text Text value.
 * @return bool
 */
function ek_audit_text_is_broken( $text ) {
	if ( ! is_string( $text ) || '' === $text ) {
		return false;
	}

	return (bool) preg_match( '/u00[0-9a-fA-F]{2}/', $text );
}

/**
 * Scan block data recursively.
 *
 * @param array  $data    Block data.
 * @param string $block   Block name.
 * @param array  $issues  Issues collector.
 */
function ek_audit_block_data( $data, $block, &$issues ) {
	foreach ( $data as $key => $value ) {
		if ( str_starts_with( (string) $key, '_' ) ) {
			continue;
		}
		if ( is_string( $value ) && ek_audit_text_is_broken( $value ) ) {
			$issues[] = array(
				'block' => $block,
				'field' => $key,
				'sample' => mb_substr( $value, 0, 72 ),
			);
		} elseif ( is_array( $value ) ) {
			ek_audit_block_data( $value, $block . '.' . $key, $issues );
		}
	}
}

/**
 * Scan parsed blocks recursively.
 *
 * @param array $blocks  Parsed blocks.
 * @param array $issues  Issues collector.
 */
function ek_audit_parsed_blocks( $blocks, &$issues ) {
	foreach ( $blocks as $block ) {
		$name = $block['blockName'] ?? '';
		if ( $name && str_starts_with( $name, 'ek/' ) && ! empty( $block['attrs']['data'] ) ) {
			ek_audit_block_data( $block['attrs']['data'], $name, $issues );
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			ek_audit_parsed_blocks( $block['innerBlocks'], $issues );
		}
	}
}

$post_types = array( 'page', 'post', 'listing', 'wpcf7_contact_form' );
$posts      = get_posts(
	array(
		'post_type'      => $post_types,
		'post_status'    => 'any',
		'posts_per_page' => -1,
	)
);

$summary = array(
	'posts_scanned'  => 0,
	'posts_affected' => 0,
	'fields_broken'  => 0,
);

echo "=== Block text audit ===\n\n";

foreach ( $posts as $post ) {
	++$summary['posts_scanned'];
	$content = (string) $post->post_content;
	if ( '' === $content || false === strpos( $content, 'wp:ek/' ) ) {
		continue;
	}

	$issues = array();
	ek_audit_parsed_blocks( parse_blocks( $content ), $issues );

	if ( empty( $issues ) ) {
		continue;
	}

	++$summary['posts_affected'];
	$summary['fields_broken'] += count( $issues );

	echo sprintf(
		"[%d] %s (%s) — %d broken field(s)\n",
		$post->ID,
		$post->post_title,
		$post->post_type,
		count( $issues )
	);

	foreach ( $issues as $issue ) {
		echo sprintf(
			"  - %s.%s: %s\n",
			$issue['block'],
			$issue['field'],
			$issue['sample']
		);
	}
	echo "\n";
}

// Options / ACF site settings.
global $wpdb;
$option_rows = $wpdb->get_results(
	"SELECT option_name FROM {$wpdb->options}
	WHERE (option_value LIKE '%u003c%' OR option_value LIKE '%u0026%')
	AND option_name NOT LIKE '\\_%'"
);

if ( $option_rows ) {
	echo "=== Options with artifacts ===\n";
	foreach ( $option_rows as $row ) {
		echo '  - ' . $row->option_name . "\n";
	}
	echo "\n";
}

echo "=== Summary ===\n";
echo 'Posts scanned: ' . $summary['posts_scanned'] . "\n";
echo 'Posts affected: ' . $summary['posts_affected'] . "\n";
echo 'Broken fields: ' . $summary['fields_broken'] . "\n";

if ( $summary['fields_broken'] > 0 ) {
	echo "\nRun: wp eval-file inc/repair-block-text.php\n";
} else {
	echo "\nNo broken block text found.\n";
}
