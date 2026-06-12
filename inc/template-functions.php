<?php
/**
 * Theme hooks and filters.
 *
 * @package ekatkova
 */

/**
 * Rename blog menu label to Journal while keeping archive title as Market Insights.
 *
 * @param string $translated Translated text.
 * @param string $text       Original text.
 * @param string $domain     Text domain.
 * @return string
 */
function ekatkova_blog_labels( $translated, $text, $domain ) {
	if ( 'ekatkova' !== $domain ) {
		return $translated;
	}

	$map = array(
		'Blog' => 'Journal',
	);

	return $map[ $text ] ?? $translated;
}
add_filter( 'gettext', 'ekatkova_blog_labels', 10, 3 );

/**
 * Posts per page on blog archive.
 *
 * @param WP_Query $query Main query.
 */
function ekatkova_blog_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_home() ) {
		$query->set( 'posts_per_page', 9 );
	}
}
add_action( 'pre_get_posts', 'ekatkova_blog_query' );

/**
 * Add body class when mobile menu could be used.
 *
 * @param array $classes Body classes.
 * @return array
 */
function ekatkova_body_classes( $classes ) {
	if ( ! is_admin() ) {
		$classes[] = 'ekatkova-theme';
	}
	return $classes;
}
add_filter( 'body_class', 'ekatkova_body_classes' );

/**
 * Disable CF7 autop so custom contact__field grid markup is preserved.
 *
 * @return bool
 */
function ekatkova_wpcf7_disable_autop() {
	return false;
}
add_filter( 'wpcf7_autop_or_not', 'ekatkova_wpcf7_disable_autop' );
