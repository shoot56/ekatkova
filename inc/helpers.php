<?php
/**
 * Shared helpers.
 *
 * @package ekatkova
 */

/**
 * Get site option field with fallback.
 *
 * @param string $key      Field name.
 * @param mixed  $fallback Fallback value.
 * @return mixed
 */
function ekatkova_option( $key, $fallback = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $fallback;
	}
	$value = get_field( $key, 'option' );
	return ( $value !== null && $value !== '' && $value !== false ) ? $value : $fallback;
}

/**
 * Format listing price for display.
 *
 * @param mixed  $price       Numeric price.
 * @param string $price_label Optional override label.
 * @return string
 */
function ekatkova_format_price( $price, $price_label = '' ) {
	if ( $price_label ) {
		return $price_label;
	}
	if ( ! $price ) {
		return '';
	}
	return '$' . number_format( (float) $price );
}

/**
 * Get CF7 shortcode from options key.
 *
 * @param string $option_key Options field key.
 * @return string
 */
function ekatkova_get_cf7_shortcode( $option_key ) {
	$form_id = (int) ekatkova_option( $option_key, 0 );
	if ( ! $form_id || ! shortcode_exists( 'contact-form-7' ) ) {
		return '';
	}
	return '[contact-form-7 id="' . $form_id . '"]';
}

/**
 * Get listing image URL.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Image size.
 * @return string
 */
function ekatkova_listing_image( $post_id, $size = 'listing-card' ) {
	$thumb = get_the_post_thumbnail_url( $post_id, $size );
	if ( $thumb ) {
		return $thumb;
	}
	$gallery = get_field( 'gallery', $post_id );
	if ( is_array( $gallery ) && ! empty( $gallery[0]['url'] ) ) {
		return $gallery[0]['url'];
	}
	return '';
}

/**
 * Get listing display price.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function ekatkova_listing_price( $post_id ) {
	return ekatkova_format_price(
		get_field( 'price', $post_id ),
		(string) get_field( 'price_label', $post_id )
	);
}

/**
 * Get listing neighbourhood + type label.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function ekatkova_listing_location_label( $post_id ) {
	$parts = array();
	$neigh = get_the_terms( $post_id, 'neighbourhood' );
	if ( $neigh && ! is_wp_error( $neigh ) ) {
		$parts[] = $neigh[0]->name;
	}
	$types = get_the_terms( $post_id, 'listing-type' );
	if ( $types && ! is_wp_error( $types ) ) {
		$parts[] = $types[0]->name;
	}
	return implode( ' · ', $parts );
}

/**
 * Render a listing card.
 *
 * @param int $post_id Post ID.
 */
function ekatkova_render_listing_card( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id ) {
		return;
	}

	$status  = (string) get_field( 'listing_status', $post_id );
	$address = (string) get_field( 'address', $post_id );
	$price   = ekatkova_listing_price( $post_id );
	$beds    = get_field( 'beds', $post_id );
	$baths   = get_field( 'baths', $post_id );
	$sqft    = get_field( 'sqft', $post_id );
	$image   = ekatkova_listing_image( $post_id, 'listing-card' );
	$label   = ekatkova_listing_location_label( $post_id );
	?>
	<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="listing-card">
		<div class="listing-card__photo ph-image" style="position:relative;overflow:hidden;">
			<?php if ( $status ) : ?>
				<span class="listing-card__tag"><?php echo esc_html( $status ); ?></span>
			<?php endif; ?>
			<?php if ( $image ) : ?>
				<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>" loading="lazy" width="720" height="540" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
			<?php endif; ?>
		</div>
		<div class="listing-card__body">
			<?php if ( $label ) : ?>
				<span class="listing-card__neigh"><?php echo esc_html( $label ); ?></span>
			<?php endif; ?>
			<span class="listing-card__addr"><?php echo esc_html( $address ?: get_the_title( $post_id ) ); ?></span>
			<?php if ( $price ) : ?>
				<span class="listing-card__price"><?php echo esc_html( $price ); ?></span>
			<?php endif; ?>
			<div class="listing-card__specs">
				<?php if ( $beds ) : ?>
					<span><b><?php echo esc_html( (string) $beds ); ?></b> bed</span>
				<?php endif; ?>
				<?php if ( $baths ) : ?>
					<span><b><?php echo esc_html( (string) $baths ); ?></b> bath</span>
				<?php endif; ?>
				<?php if ( $sqft ) : ?>
					<span><b><?php echo esc_html( number_format( (int) $sqft ) ); ?></b> sqft</span>
				<?php endif; ?>
			</div>
		</div>
	</a>
	<?php
}

/**
 * Render a blog card.
 *
 * @param int $post_id Post ID.
 */
function ekatkova_render_blog_card( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id ) {
		return;
	}

	$cats = get_the_category( $post_id );
	$cat  = $cats ? $cats[0]->name : '';
	?>
	<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="blog-card">
		<div class="blog-card__image ph-image">
			<?php if ( has_post_thumbnail( $post_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $post_id, 'blog-card', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
			<?php endif; ?>
		</div>
		<div class="blog-card__meta">
			<?php if ( $cat ) : ?>
				<span><?php echo esc_html( $cat ); ?></span>
			<?php endif; ?>
			<span><?php echo esc_html( get_the_date( 'M j, Y', $post_id ) ); ?></span>
		</div>
		<h3 class="blog-card__title"><?php echo esc_html( get_the_title( $post_id ) ); ?></h3>
		<p class="blog-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $post_id ), 22 ) ); ?></p>
		<span class="blog-card__more text-link"><?php esc_html_e( 'Read article →', 'ekatkova' ); ?></span>
	</a>
	<?php
}

/**
 * Allowed HTML for titles with emphasis.
 *
 * @return array
 */
function ekatkova_title_kses() {
	return array(
		'em' => array(),
		'i'  => array(),
		'br' => array(),
	);
}

/**
 * Decode broken JSON unicode literals stored as plain text (u003c → <).
 *
 * @param string $text Field value.
 * @return string
 */
function ekatkova_decode_block_text( $text ) {
	$text = (string) $text;

	if ( strpos( $text, 'u00' ) !== false ) {
		$text = preg_replace_callback(
			'/u([0-9a-fA-F]{4})/',
			static function ( $matches ) {
				return mb_convert_encoding( pack( 'n', hexdec( $matches[1] ) ), 'UTF-8', 'UTF-16BE' );
			},
			$text
		);
	}

	$text = str_replace( array( '\\n', '\n' ), "\n", $text );

	// Restore newlines when JSON stripping removed the backslash from \n.
	$text = preg_replace( '/([a-zA-Z])n(\d)/', '$1' . "\n" . '$2', $text );
	$text = preg_replace( '/(\d)n([A-Z])/', '$1' . "\n" . '$2', $text );

	return $text;
}

/**
 * Render a block title with emphasis tags.
 *
 * @param string $title Title field.
 * @return string
 */
function ekatkova_render_title( $title ) {
	return wp_kses( ekatkova_decode_block_text( $title ), ekatkova_title_kses() );
}

/**
 * Render plain block text with decoded entities.
 *
 * @param string $text Text field.
 * @return string
 */
function ekatkova_render_text( $text ) {
	return esc_html( ekatkova_decode_block_text( $text ) );
}

/**
 * Render multiline block text with decoded newlines.
 *
 * @param string $text Text field.
 * @return string
 */
function ekatkova_render_multiline_text( $text ) {
	return nl2br( esc_html( ekatkova_decode_block_text( $text ) ), false );
}

/**
 * Nav fallback for header.
 */
function ekatkova_header_nav_fallback() {
	$links = array(
		__( 'Home', 'ekatkova' )       => home_url( '/' ),
		__( 'About', 'ekatkova' )      => home_url( '/about/' ),
		__( 'Buy', 'ekatkova' )        => home_url( '/buy/' ),
		__( 'Sell', 'ekatkova' )       => home_url( '/sell/' ),
		__( 'Listings', 'ekatkova' )   => get_post_type_archive_link( 'listing' ) ?: home_url( '/listings/' ),
		__( 'Journal', 'ekatkova' )    => get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/journal/' ),
	);
	echo '<ul class="site-nav">';
	foreach ( $links as $label => $url ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Footer nav fallback.
 *
 * @param string $which Which footer menu.
 */
function ekatkova_footer_nav_fallback( $which = 'navigate' ) {
	if ( 'discover' === $which ) {
		$links = array(
			__( 'Neighbourhoods', 'ekatkova' )    => home_url( '/listings/' ),
			__( 'Market Insights', 'ekatkova' )   => get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/journal/' ),
			__( 'Pre-Construction', 'ekatkova' )  => add_query_arg( 'type', 'pre-construction', get_post_type_archive_link( 'listing' ) ?: home_url( '/listings/' ) ),
			__( 'Commercial', 'ekatkova' )        => add_query_arg( 'type', 'commercial', get_post_type_archive_link( 'listing' ) ?: home_url( '/listings/' ) ),
		);
	} else {
		$links = array(
			__( 'About', 'ekatkova' )    => home_url( '/about/' ),
			__( 'Buy', 'ekatkova' )      => home_url( '/buy/' ),
			__( 'Sell', 'ekatkova' )     => home_url( '/sell/' ),
			__( 'Listings', 'ekatkova' ) => get_post_type_archive_link( 'listing' ) ?: home_url( '/listings/' ),
		);
	}
	echo '<ul class="site-footer__menu">';
	foreach ( $links as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
