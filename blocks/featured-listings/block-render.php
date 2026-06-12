<?php
/**
 * Featured Listings block render.
 *
 * @package ekatkova
 *
 * @var array  $block
 * @var string $content
 * @var bool   $is_preview
 * @var int    $post_id
 */

defined( 'ABSPATH' ) || exit;

$id = 'featured-listings-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'featured-listings-block section';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$eyebrow    = (string) get_field( 'eyebrow' );
$title      = (string) get_field( 'title' );
$link_label = (string) get_field( 'link_label' );
$link_url   = (string) get_field( 'link_url' );
$source     = (string) get_field( 'source' ) ?: 'latest';
$count      = (int) get_field( 'count' );
$count      = $count > 0 ? $count : 3;

$listing_ids = array();

if ( 'manual' === $source ) {
	$manual = get_field( 'manual_listings' );
	if ( is_array( $manual ) ) {
		foreach ( $manual as $item ) {
			$listing_ids[] = is_object( $item ) ? (int) $item->ID : (int) $item;
		}
	}
} else {
	$query_args = array(
		'post_type'      => 'listing',
		'post_status'    => 'publish',
		'posts_per_page' => $count,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	);

	if ( 'featured' === $source ) {
		$query_args['meta_query'] = array(
			array(
				'key'   => 'is_featured',
				'value' => '1',
			),
		);
	} else {
		$query_args['orderby'] = 'date';
		$query_args['order']   = 'DESC';
	}

	$query = new WP_Query( $query_args );
	if ( $query->have_posts() ) {
		$listing_ids = $query->posts;
	}
	wp_reset_postdata();

	if ( 'featured' === $source && count( $listing_ids ) < $count ) {
		$fallback = new WP_Query(
			array(
				'post_type'      => 'listing',
				'post_status'    => 'publish',
				'posts_per_page' => $count,
				'post__not_in'   => $listing_ids,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		if ( $fallback->have_posts() ) {
			$listing_ids = array_slice( array_merge( $listing_ids, $fallback->posts ), 0, $count );
		}
		wp_reset_postdata();
	}
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<?php if ( $eyebrow || $title || ( $link_label && $link_url ) ) : ?>
			<div class="section__head section__head--row">
				<?php if ( $eyebrow || $title ) : ?>
					<div>
						<?php if ( $eyebrow ) : ?>
							<span class="eyebrow"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
						<?php endif; ?>
						<?php if ( $title ) : ?>
							<h2 class="section-title"><?php echo ekatkova_render_title( $title ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $link_label && $link_url ) : ?>
					<a href="<?php echo esc_url( $link_url ); ?>" class="text-link"><?php echo esc_html( $link_label ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $listing_ids ) : ?>
			<div class="listings-grid">
				<?php foreach ( $listing_ids as $listing_id ) : ?>
					<?php ekatkova_render_listing_card( $listing_id ); ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
