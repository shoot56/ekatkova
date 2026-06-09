<?php
/**
 * Archive fallback — delegates to blog home layout for posts.
 *
 * @package ekatkova
 */

if ( is_post_type_archive( 'listing' ) ) {
	locate_template( 'archive-listing.php', true );
	return;
}

locate_template( 'home.php', true );
