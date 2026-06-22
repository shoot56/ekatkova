<?php
/**
 * Deactivate and optionally delete the legacy "Listings" ACF field group.
 *
 * That group (group_59317943dd1b5) is from an older build. It adds required
 * fields the theme does not use and hides the featured image / editor.
 *
 * Run: wp eval-file inc/deactivate-legacy-listing-acf.php
 * Delete permanently: wp eval-file inc/deactivate-legacy-listing-acf.php -- --delete
 *
 * @package ekatkova
 */

if ( ! defined( 'ABSPATH' ) ) {
	echo "Run via WP-CLI inside WordPress.\n";
	return;
}

$legacy_key = 'group_59317943dd1b5';
$delete     = in_array( '--delete', $args ?? array(), true );

if ( ! function_exists( 'acf_get_field_group' ) ) {
	echo "ACF is not active.\n";
	return;
}

$group = acf_get_field_group( $legacy_key );

if ( ! $group ) {
	echo "Legacy group not found — already removed.\n";
	return;
}

echo "Legacy group: {$group['title']} ({$legacy_key})\n";

$fields = acf_get_fields( $legacy_key );
if ( is_array( $fields ) ) {
	echo "Fields:\n";
	foreach ( $fields as $field ) {
		$required = ! empty( $field['required'] ) ? ' [required]' : '';
		echo "  - {$field['name']} ({$field['type']}){$required}\n";
	}
}

if ( $delete ) {
	if ( function_exists( 'acf_delete_field_group' ) ) {
		acf_delete_field_group( $legacy_key );
		echo "\nDeleted legacy field group.\n";
	} else {
		echo "\nacf_delete_field_group() unavailable.\n";
	}
	return;
}

$group['active'] = false;
acf_update_field_group( $group );

echo "\nDeactivated legacy field group.\n";
echo "Theme also excludes it via acf/get_field_groups filter in inc/acf.php.\n";
