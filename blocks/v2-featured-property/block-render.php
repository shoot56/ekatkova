<?php
/**
 * V2 Featured Property block render.
 *
 * @package ekatkova
 *
 * @var array $block Block settings.
 */

defined( 'ABSPATH' ) || exit;

$id = 'v2-featured-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'v2-section v2-section--dark v2-featured';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$eyebrow   = (string) get_field( 'eyebrow' );
$title     = (string) get_field( 'title' );
$location  = (string) get_field( 'location' );
$beds      = (string) get_field( 'beds' );
$baths     = (string) get_field( 'baths' );
$area      = (string) get_field( 'area' );
$price     = (string) get_field( 'price' );
$cta_label = (string) get_field( 'cta_label' );
$cta_url   = (string) get_field( 'cta_url' );
$image     = get_field( 'image' );

$img_url = '';
if ( is_array( $image ) && ! empty( $image['ID'] ) ) {
	$img_url = (string) wp_get_attachment_image_url( (int) $image['ID'], 'large' );
}

$specs = array();
if ( $beds ) {
	$specs[] = array( 'value' => $beds, 'label' => __( 'Beds', 'ekatkova' ) );
}
if ( $baths ) {
	$specs[] = array( 'value' => $baths, 'label' => __( 'Baths', 'ekatkova' ) );
}
if ( $area ) {
	$specs[] = array( 'value' => $area, 'label' => __( 'Sq Ft', 'ekatkova' ) );
}
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container v2-featured__grid">
		<div class="v2-featured__content" data-aos="fade-up">
			<?php if ( $eyebrow ) : ?>
				<span class="v2-eyebrow v2-eyebrow--light"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h2 class="v2-heading v2-featured__title"><?php echo ekatkova_render_title( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( $location ) : ?>
				<p class="v2-featured__location"><?php echo ekatkova_render_text( $location ); ?></p>
			<?php endif; ?>

			<?php if ( $specs ) : ?>
				<ul class="v2-featured__specs">
					<?php foreach ( $specs as $spec ) : ?>
						<li>
							<span class="v2-featured__spec-val"><?php echo esc_html( $spec['value'] ); ?></span>
							<span class="v2-featured__spec-lbl"><?php echo esc_html( $spec['label'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( $price ) : ?>
				<p class="v2-featured__price"><?php echo ekatkova_render_text( $price ); ?></p>
			<?php endif; ?>

			<?php if ( $cta_label && $cta_url ) : ?>
				<a href="<?php echo esc_url( $cta_url ); ?>" class="v2-btn v2-btn--primary"><?php echo esc_html( $cta_label ); ?></a>
			<?php endif; ?>
		</div>

		<div class="v2-featured__media ph-image" data-aos="fade-up" data-aos-delay="120">
			<?php if ( $img_url ) : ?>
				<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( $title ) ); ?>" loading="lazy" width="900" height="640">
			<?php endif; ?>
		</div>
	</div>
</section>
