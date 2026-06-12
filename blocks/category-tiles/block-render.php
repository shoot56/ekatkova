<?php
/**
 * Category Tiles block render.
 *
 * @package ekatkova
 *
 * @var array  $block
 * @var string $content
 * @var bool   $is_preview
 * @var int    $post_id
 */

defined( 'ABSPATH' ) || exit;

$id = 'category-tiles-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'category-tiles-block section section--paper';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$eyebrow    = (string) get_field( 'eyebrow' );
$title      = (string) get_field( 'title' );
$link_label = (string) get_field( 'link_label' );
$link_url   = (string) get_field( 'link_url' );
$source     = (string) get_field( 'source' ) ?: 'taxonomy';

$tiles = array();

if ( 'manual' === $source ) {
	$manual = get_field( 'manual_tiles' );
	if ( is_array( $manual ) ) {
		foreach ( $manual as $row ) {
			$name = isset( $row['name'] ) ? (string) $row['name'] : '';
			$url  = isset( $row['url'] ) ? (string) $row['url'] : '';
			if ( ! $name || ! $url ) {
				continue;
			}
			$tiles[] = array(
				'count' => isset( $row['count'] ) ? (string) $row['count'] : '',
				'name'  => $name,
				'url'   => $url,
			);
		}
	}
} else {
	$terms = get_terms(
		array(
			'taxonomy'   => 'listing-type',
			'hide_empty' => false,
		)
	);
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$count_label = sprintf(
				/* translators: %d: listing count */
				_n( '%d listing', '%d listings', (int) $term->count, 'ekatkova' ),
				(int) $term->count
			);
			$tiles[] = array(
				'count' => $count_label,
				'name'  => $term->name,
				'url'   => get_term_link( $term ),
			);
		}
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

		<?php if ( $tiles ) : ?>
			<div class="categories">
				<?php foreach ( $tiles as $tile ) : ?>
					<a href="<?php echo esc_url( $tile['url'] ); ?>" class="cat-tile">
						<?php if ( $tile['count'] ) : ?>
							<span class="cat-tile__count"><?php echo esc_html( $tile['count'] ); ?></span>
						<?php endif; ?>
						<span class="cat-tile__name"><?php echo esc_html( $tile['name'] ); ?></span>
						<span class="cat-tile__arrow"><?php esc_html_e( 'View →', 'ekatkova' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
