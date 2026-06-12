<?php
/**
 * Assign a media ID to an ACF block field on a page.
 *
 * Usage:
 *   wp eval-file inc/set-block-image.php -- home ek/about-snippet image field_ekas_image 0 1561
 *
 * @package ekatkova
 */

if ( ! defined( 'ABSPATH' ) ) {
	echo "Run via WP-CLI inside WordPress.\n";
	return;
}

define( 'EKATKOVA_SKIP_ASSIGN_BATCH', true );
require_once __DIR__ . '/assign-block-images.php';

$args = array_slice( $args, 0, 6 );
if ( count( $args ) < 6 ) {
	echo "Usage: wp eval-file inc/set-block-image.php -- <page_slug> <block> <field> <field_key> <occurrence> <attachment_id>\n";
	return;
}

list( $page_slug, $block_name, $field_name, $field_key, $occurrence, $attachment_id ) = $args;
$page = get_page_by_path( $page_slug );
if ( ! $page ) {
	echo "Page not found: $page_slug\n";
	return;
}

$attachment_id = (int) $attachment_id;
if ( ! wp_attachment_is_image( $attachment_id ) ) {
	echo "Invalid attachment: $attachment_id\n";
	return;
}

$content = get_post_field( 'post_content', $page->ID );
$content = ek_assign_block_image(
	$content,
	$block_name,
	$field_name,
	$field_key,
	$attachment_id,
	(int) $occurrence
);

wp_update_post(
	array(
		'ID'           => $page->ID,
		'post_content' => $content,
	)
);

echo "Set $block_name::$field_name on $page_slug (#$occurrence) = attachment $attachment_id\n";
