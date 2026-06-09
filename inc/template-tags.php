<?php
/**
 * Template tags.
 *
 * @package ekatkova
 */

/**
 * Display pagination with prototype markup.
 *
 * @param WP_Query|null $query Query object.
 */
function ekatkova_pagination( $query = null ) {
	global $wp_query;
	$query = $query ?: $wp_query;

	if ( $query->max_num_pages <= 1 ) {
		return;
	}

	$paged = max( 1, get_query_var( 'paged' ) ?: get_query_var( 'page' ) );

	echo '<nav class="pagination" aria-label="' . esc_attr__( 'Pages', 'ekatkova' ) . '">';

	$base = str_replace( PHP_INT_MAX, '%#%', esc_url( get_pagenum_link( PHP_INT_MAX ) ) );
	$prev = str_replace( '%#%', (string) ( $paged - 1 ), $base );
	$next = str_replace( '%#%', (string) ( $paged + 1 ), $base );

	// Preserve current query string filters on archive pages.
	$args = array();
	if ( ! empty( $_GET ) ) {
		foreach ( wp_unslash( $_GET ) as $key => $value ) {
			if ( 'paged' === $key || 'page' === $key ) {
				continue;
			}
			$args[ sanitize_key( $key ) ] = sanitize_text_field( $value );
		}
		if ( $args ) {
			$prev = add_query_arg( $args, $prev );
			$next = add_query_arg( $args, $next );
		}
	}

	if ( $paged > 1 ) {
		echo '<a href="' . esc_url( $prev ) . '" class="pag-nav">' . esc_html__( 'Prev', 'ekatkova' ) . '</a>';
	} else {
		echo '<span class="pag-nav is-disabled">' . esc_html__( 'Prev', 'ekatkova' ) . '</span>';
	}

	for ( $i = 1; $i <= $query->max_num_pages; $i++ ) {
		if ( (int) $i === (int) $paged ) {
			echo '<span class="is-current" aria-current="page">' . esc_html( (string) $i ) . '</span>';
		} else {
			$link = str_replace( '%#%', (string) $i, $base );
			if ( ! empty( $args ) ) {
				$link = add_query_arg( $args, $link );
			}
			echo '<a href="' . esc_url( $link ) . '">' . esc_html( (string) $i ) . '</a>';
		}
	}

	if ( $paged < $query->max_num_pages ) {
		echo '<a href="' . esc_url( $next ) . '" class="pag-nav">' . esc_html__( 'Next', 'ekatkova' ) . '</a>';
	} else {
		echo '<span class="pag-nav is-disabled">' . esc_html__( 'Next', 'ekatkova' ) . '</span>';
	}

	echo '</nav>';
}
