<?php
/**
 * Assign media library images to ACF block fields in page content.
 *
 * Usage: wp eval-file inc/assign-block-images.php
 *
 * Expects images in theme/assets/import/ with filenames matching keys below.
 *
 * @package ekatkova
 */

if ( ! defined( 'ABSPATH' ) ) {
	echo "Run via WP-CLI inside WordPress.\n";
	return;
}

/**
 * Import image file to media library if not already imported.
 *
 * @param string $filepath Absolute path.
 * @param string $title    Attachment title.
 * @return int Attachment ID or 0.
 */
function ek_assign_import_image( $filepath, $title ) {
	if ( ! file_exists( $filepath ) ) {
		return 0;
	}

	$basename = basename( $filepath );
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'posts_per_page' => 1,
			'meta_query'     => array(
				array(
					'key'     => '_ek_import_basename',
					'value'   => $basename,
					'compare' => '=',
				),
			),
			'fields'         => 'ids',
		)
	);

	if ( $existing ) {
		return (int) $existing[0];
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $basename );
	copy( $filepath, $tmp );

	$file_array = array(
		'name'     => $basename,
		'tmp_name' => $tmp,
	);

	$attachment_id = media_handle_sideload( $file_array, 0, $title );
	if ( is_wp_error( $attachment_id ) ) {
		@unlink( $tmp );
		return 0;
	}

	update_post_meta( $attachment_id, '_ek_import_basename', $basename );
	return (int) $attachment_id;
}

/**
 * Set image field on a specific block occurrence in post content.
 *
 * @param string $content     Post content.
 * @param string $block_name  Block name e.g. ek/about-snippet.
 * @param string $field_name  ACF field name e.g. image.
 * @param string $field_key   ACF field key.
 * @param int    $image_id    Attachment ID.
 * @param int    $occurrence  0-based block index among same block names.
 * @return string
 */
function ek_assign_block_image( $content, $block_name, $field_name, $field_key, $image_id, $occurrence = 0 ) {
	$pattern = '/<!-- wp:' . preg_quote( $block_name, '/' ) . ' (\{.*?\}) \/-->/s';
	$index   = 0;

	return preg_replace_callback(
		$pattern,
		function ( $matches ) use ( $block_name, $field_name, $field_key, $image_id, $occurrence, &$index ) {
			if ( $index !== $occurrence ) {
				$index++;
				return $matches[0];
			}
			$index++;

			$attrs = json_decode( $matches[1], true );
			if ( ! is_array( $attrs ) ) {
				return $matches[0];
			}
			if ( empty( $attrs['data'] ) || ! is_array( $attrs['data'] ) ) {
				$attrs['data'] = array();
			}

			$attrs['data'][ $field_name ]       = $image_id;
			$attrs['data'][ '_' . $field_name ] = $field_key;

			$json = wp_json_encode( $attrs );
			return '<!-- wp:' . $block_name . ' ' . $json . ' /-->';
		},
		$content,
		1
	);
}

/**
 * Set repeater sub-image on block.
 *
 * @param string $content     Post content.
 * @param string $block_name  Block name.
 * @param string $repeater    Repeater field name.
 * @param int    $row_index   Row index.
 * @param string $sub_name    Sub field name.
 * @param string $sub_key     Sub field key.
 * @param int    $image_id    Attachment ID.
 * @return string
 */
function ek_assign_repeater_image( $content, $block_name, $repeater, $row_index, $sub_name, $sub_key, $image_id ) {
	$pattern = '/<!-- wp:' . preg_quote( $block_name, '/' ) . ' (\{.*?\}) \/-->/s';

	return preg_replace_callback(
		$pattern,
		function ( $matches ) use ( $block_name, $repeater, $row_index, $sub_name, $sub_key, $image_id ) {
			$attrs = json_decode( $matches[1], true );
			if ( ! is_array( $attrs ) || empty( $attrs['data'] ) ) {
				return $matches[0];
			}

			$key = "{$repeater}_{$row_index}_{$sub_name}";
			$attrs['data'][ $key ]       = $image_id;
			$attrs['data'][ "_{$key}" ]  = $sub_key;

			$json = wp_json_encode( $attrs );
			return '<!-- wp:' . $block_name . ' ' . $json . ' /-->';
		},
		$content,
		1
	);
}

if ( defined( 'EKATKOVA_SKIP_ASSIGN_BATCH' ) && EKATKOVA_SKIP_ASSIGN_BATCH ) {
	return;
}

$import_dir = get_template_directory() . '/assets/import';
if ( ! is_dir( $import_dir ) ) {
	wp_mkdir_p( $import_dir );
}

$assignments = array(
	// filename => [ page_id, block, field, field_key, occurrence? ]
	'about-snippet.jpg'        => array( 0, 'ek/about-snippet', 'image', 'field_ekas_image', 0 ),
	'about-hero.jpg'           => array( 0, 'ek/page-hero', 'image', 'field_ek_page_hero_image', 0 ), // about page - need page-specific
	'buy-hero.jpg'             => array( 0, 'ek/page-hero', 'image', 'field_ek_page_hero_image', 0 ),
	'sell-hero.jpg'            => array( 0, 'ek/page-hero', 'image', 'field_ek_page_hero_image', 0 ),
	'feature-keys.jpg'         => array( 0, 'ek/feature-row', 'image', 'field_ek_feature_row_image', 0 ),
	'feature-toronto-street.jpg' => array( 0, 'ek/feature-row', 'image', 'field_ek_feature_row_image', 1 ),
	'feature-precon.jpg'       => array( 0, 'ek/feature-row', 'image', 'field_ek_feature_row_image', 0 ),
	'feature-twilight.jpg'     => array( 0, 'ek/feature-row', 'image', 'field_ek_feature_row_image', 0 ),
);

$pages = array(
	'home'    => (int) get_option( 'page_on_front' ),
	'about'   => (int) ( get_page_by_path( 'about' ) ? get_page_by_path( 'about' )->ID : 0 ),
	'buy'     => (int) ( get_page_by_path( 'buy' ) ? get_page_by_path( 'buy' )->ID : 0 ),
	'sell'    => (int) ( get_page_by_path( 'sell' ) ? get_page_by_path( 'sell' )->ID : 0 ),
);

$map = array(
	'about-snippet.jpg'            => array( $pages['home'], 'ek/about-snippet', 'image', 'field_ekas_image', 0 ),
	'about-hero.jpg'               => array( $pages['about'], 'ek/page-hero', 'image', 'field_ek_page_hero_image', 0 ),
	'buy-hero.jpg'                 => array( $pages['buy'], 'ek/page-hero', 'image', 'field_ek_page_hero_image', 0 ),
	'sell-hero.jpg'                => array( $pages['sell'], 'ek/page-hero', 'image', 'field_ek_page_hero_image', 0 ),
	'feature-about-keys.jpg'       => array( $pages['about'], 'ek/feature-row', 'image', 'field_ek_feature_row_image', 0 ),
	'feature-about-street.jpg'     => array( $pages['about'], 'ek/feature-row', 'image', 'field_ek_feature_row_image', 1 ),
	'feature-buy-precon.jpg'       => array( $pages['buy'], 'ek/feature-row', 'image', 'field_ek_feature_row_image', 0 ),
	'feature-sell-twilight.jpg'    => array( $pages['sell'], 'ek/feature-row', 'image', 'field_ek_feature_row_image', 0 ),
	'neighbourhood-yorkville.jpg' => array( $pages['home'], 'ek/neighbourhoods-grid', 'items', 'field_ekng_item_image', 0 ),
	'neighbourhood-forest-hill.jpg' => array( $pages['home'], 'ek/neighbourhoods-grid', 'items', 'field_ekng_item_image', 1 ),
	'neighbourhood-king-west.jpg' => array( $pages['home'], 'ek/neighbourhoods-grid', 'items', 'field_ekng_item_image', 2 ),
	'neighbourhood-richmond-hill.jpg' => array( $pages['home'], 'ek/neighbourhoods-grid', 'items', 'field_ekng_item_image', 3 ),
	'neighbourhood-vaughan.jpg'    => array( $pages['home'], 'ek/neighbourhoods-grid', 'items', 'field_ekng_item_image', 4 ),
);

$page_contents = array();
$imported      = 0;
$assigned      = 0;

foreach ( $map as $filename => $cfg ) {
	list( $page_id, $block, $field, $field_key, $occurrence ) = $cfg;

	$path = $import_dir . '/' . $filename;
	$alt  = $import_dir . '/' . preg_replace( '/\.jpe?g$/i', '.png', $filename );
	$webp = $import_dir . '/' . preg_replace( '/\.jpe?g$/i', '.webp', $filename );

	if ( file_exists( $path ) ) {
		$file = $path;
	} elseif ( file_exists( $alt ) ) {
		$file = $alt;
	} elseif ( file_exists( $webp ) ) {
		$file = $webp;
	} else {
		continue;
	}

	$attachment_id = ek_assign_import_image( $file, sanitize_text_field( pathinfo( $filename, PATHINFO_FILENAME ) ) );
	if ( ! $attachment_id ) {
		echo "Failed to import: $filename\n";
		continue;
	}
	$imported++;

	if ( ! isset( $page_contents[ $page_id ] ) ) {
		$page_contents[ $page_id ] = get_post_field( 'post_content', $page_id );
	}

	if ( 'items' === $field ) {
		$page_contents[ $page_id ] = ek_assign_repeater_image(
			$page_contents[ $page_id ],
			$block,
			'items',
			$occurrence,
			'image',
			$field_key,
			$attachment_id
		);
	} else {
		$page_contents[ $page_id ] = ek_assign_block_image(
			$page_contents[ $page_id ],
			$block,
			$field,
			$field_key,
			$attachment_id,
			$occurrence
		);
	}

	$assigned++;
	echo "OK: $filename -> page $page_id, block $block (#$occurrence), attachment $attachment_id\n";
}

foreach ( $page_contents as $page_id => $content ) {
	wp_update_post(
		array(
			'ID'           => $page_id,
			'post_content' => $content,
		)
	);
}

echo "Imported: $imported, assigned: $assigned\n";
