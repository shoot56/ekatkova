<?php
/**
 * About Snippet block render.
 *
 * @package ekatkova
 *
 * @var array    $block      Block settings and attributes.
 * @var string   $content    Inner HTML.
 * @var bool     $is_preview Preview flag.
 * @var int      $post_id    Post ID.
 */

defined( 'ABSPATH' ) || exit;

$id = 'about-snippet-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'section section--paper about-snippet-block';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$eyebrow    = (string) get_field( 'eyebrow' );
$quote      = (string) get_field( 'quote' );
$body       = (string) get_field( 'body' );
$image      = get_field( 'image' );
$signature  = (string) get_field( 'signature' );
$cta_label  = (string) get_field( 'cta_label' );
$cta_url    = (string) get_field( 'cta_url' );
$image_id   = is_array( $image ) && ! empty( $image['ID'] ) ? (int) $image['ID'] : 0;
$image_alt  = is_array( $image ) && ! empty( $image['alt'] ) ? (string) $image['alt'] : '';
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="about-snippet">
			<div class="about-snippet__image ph-image">
				<?php if ( $image_id ) : ?>
					<?php
					echo wp_get_attachment_image(
						$image_id,
						'large',
						false,
						array(
							'alt'     => $image_alt,
							'loading' => 'lazy',
							'style'   => 'width:100%;height:100%;object-fit:cover;',
						)
					);
					?>
				<?php endif; ?>
			</div>
			<div class="about-snippet__copy">
				<?php if ( $eyebrow ) : ?>
					<span class="eyebrow"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
				<?php endif; ?>
				<?php if ( $quote ) : ?>
					<p class="about-snippet__quote"><?php echo ekatkova_render_text( $quote ); ?></p>
				<?php endif; ?>
				<?php if ( $body ) : ?>
					<p class="about-snippet__body"><?php echo ekatkova_render_text( $body ); ?></p>
				<?php endif; ?>
				<?php if ( $signature ) : ?>
					<p class="about-snippet__sig"><?php echo ekatkova_render_text( $signature ); ?></p>
				<?php endif; ?>
				<?php if ( $cta_label && $cta_url ) : ?>
					<a href="<?php echo esc_url( $cta_url ); ?>" class="about-snippet__cta btn btn--secondary"><?php echo esc_html( $cta_label ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
