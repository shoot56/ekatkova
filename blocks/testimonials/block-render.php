<?php
/**
 * Testimonials block render.
 *
 * @package ekatkova
 *
 * @var array  $block
 * @var string $content
 * @var bool   $is_preview
 * @var int    $post_id
 */

defined( 'ABSPATH' ) || exit;

$id = 'testimonials-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$dark_section = get_field( 'dark_section' );
$dark_section = ( $dark_section === null || $dark_section === '' ) ? true : (bool) $dark_section;

$classes = 'testimonials-block section';
if ( $dark_section ) {
	$classes .= ' section--dark';
}
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$eyebrow = (string) get_field( 'eyebrow' );
$title   = (string) get_field( 'title' );
$source  = (string) get_field( 'source' ) ?: 'repeater';

$items = array();

if ( 'cpt' === $source ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'testimonial',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$location      = (string) get_field( 'location', get_the_ID() );
			$property_type = (string) get_field( 'property_type', get_the_ID() );
			$where_parts   = array_filter( array( $location, $property_type ) );
			$items[]       = array(
				'quote'         => get_the_content(),
				'name'          => get_the_title(),
				'location'      => $location,
				'property_type' => $property_type,
				'where'         => implode( ' · ', $where_parts ),
			);
		}
		wp_reset_postdata();
	}
} else {
	$repeater = get_field( 'items' );
	if ( is_array( $repeater ) ) {
		foreach ( $repeater as $row ) {
			$location      = isset( $row['location'] ) ? (string) $row['location'] : '';
			$property_type = isset( $row['property_type'] ) ? (string) $row['property_type'] : '';
			$where_parts   = array_filter( array( $location, $property_type ) );
			$items[]       = array(
				'quote'         => isset( $row['quote'] ) ? (string) $row['quote'] : '',
				'name'          => isset( $row['name'] ) ? (string) $row['name'] : '',
				'location'      => $location,
				'property_type' => $property_type,
				'where'         => implode( ' · ', $where_parts ),
			);
		}
	}
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<?php if ( $eyebrow || $title ) : ?>
			<div class="section__head section__head--row">
				<div>
					<?php if ( $eyebrow ) : ?>
						<span class="eyebrow"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
					<?php endif; ?>
					<?php if ( $title ) : ?>
						<h2 class="section-title"><?php echo ekatkova_render_title( $title ); ?></h2>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( $items ) : ?>
			<div class="testimonials__grid">
				<?php foreach ( $items as $item ) : ?>
					<?php if ( empty( $item['quote'] ) ) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<article class="testimonial">
						<p class="testimonial__quote"><?php echo ekatkova_render_text( wp_strip_all_tags( $item['quote'] ) ); ?></p>
						<?php if ( ! empty( $item['name'] ) || ! empty( $item['where'] ) ) : ?>
							<div class="testimonial__author">
								<?php if ( ! empty( $item['name'] ) ) : ?>
									<span class="testimonial__name"><?php echo ekatkova_render_text( $item['name'] ); ?></span>
								<?php endif; ?>
								<?php if ( ! empty( $item['where'] ) ) : ?>
									<span class="testimonial__where"><?php echo ekatkova_render_text( $item['where'] ); ?></span>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
