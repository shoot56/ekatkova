<?php
/**
 * V2 Hero block render.
 *
 * @package ekatkova
 *
 * @var array  $block      Block settings.
 * @var string $content    Inner content.
 * @var bool   $is_preview Preview flag.
 * @var int    $post_id    Post ID.
 */

defined( 'ABSPATH' ) || exit;

$id = 'v2-hero-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'v2-hero';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$eyebrow    = (string) get_field( 'eyebrow' );
$title      = (string) get_field( 'title' );
$lead       = (string) get_field( 'lead' );
$cta1_label = (string) get_field( 'cta1_label' );
$cta1_url   = (string) get_field( 'cta1_url' );
$cta2_label = (string) get_field( 'cta2_label' );
$cta2_url   = (string) get_field( 'cta2_url' );
$image      = get_field( 'bg_image' );
$cards      = get_field( 'cards' );

$bg_url = '';
if ( is_array( $image ) && ! empty( $image['ID'] ) ) {
	$bg_url = (string) wp_get_attachment_image_url( (int) $image['ID'], 'full' );
} elseif ( is_string( $image ) && $image ) {
	$bg_url = $image;
}

$style_attr = $bg_url ? ' style="background-image:url(' . esc_url( $bg_url ) . ');"' : '';
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="v2-hero__bg"<?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>></div>
	<div class="v2-hero__overlay"></div>

	<div class="container v2-hero__inner">
		<div class="v2-hero__content" data-aos="fade-up">
			<?php if ( $eyebrow ) : ?>
				<span class="v2-eyebrow v2-eyebrow--light"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<h1 class="v2-hero__title"><?php echo ekatkova_render_title( $title ); ?></h1>
			<?php endif; ?>

			<?php if ( $lead ) : ?>
				<p class="v2-hero__lead"><?php echo ekatkova_render_multiline_text( $lead ); ?></p>
			<?php endif; ?>

			<?php if ( ( $cta1_label && $cta1_url ) || ( $cta2_label && $cta2_url ) ) : ?>
				<div class="v2-hero__ctas">
					<?php if ( $cta1_label && $cta1_url ) : ?>
						<a href="<?php echo esc_url( $cta1_url ); ?>" class="v2-btn v2-btn--primary"><?php echo esc_html( $cta1_label ); ?></a>
					<?php endif; ?>
					<?php if ( $cta2_label && $cta2_url ) : ?>
						<a href="<?php echo esc_url( $cta2_url ); ?>" class="v2-btn v2-btn--ghost"><?php echo esc_html( $cta2_label ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( is_array( $cards ) && $cards ) : ?>
			<aside class="v2-hero__cards" data-aos="fade-up" data-aos-delay="150">
				<?php foreach ( $cards as $card ) : ?>
					<?php
					$card_title = isset( $card['card_title'] ) ? (string) $card['card_title'] : '';
					$card_text  = isset( $card['card_text'] ) ? (string) $card['card_text'] : '';
					if ( ! $card_title && ! $card_text ) {
						continue;
					}
					?>
					<div class="v2-hero__card">
						<?php if ( $card_title ) : ?>
							<span class="v2-hero__card-title"><?php echo ekatkova_render_text( $card_title ); ?></span>
						<?php endif; ?>
						<?php if ( $card_text ) : ?>
							<p class="v2-hero__card-text"><?php echo ekatkova_render_multiline_text( $card_text ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</aside>
		<?php endif; ?>
	</div>
</section>
