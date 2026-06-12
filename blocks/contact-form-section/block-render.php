<?php
/**
 * Contact Form Section block render.
 *
 * @package ekatkova
 *
 * @var array  $block
 * @var string $content
 * @var bool   $is_preview
 * @var int    $post_id
 */

defined( 'ABSPATH' ) || exit;

$id = 'contact-form-section-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'contact-form-section-block section section--paper';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$eyebrow = (string) get_field( 'eyebrow' );
$title   = (string) get_field( 'title' );
$body    = (string) get_field( 'body' );
$variant = (string) get_field( 'variant' ) ?: 'general';

$cf7_keys = array(
	'general'   => 'cf7_form_general',
	'buyer'     => 'cf7_form_buyer',
	'valuation' => 'cf7_form_valuation',
);
$cf7_key      = isset( $cf7_keys[ $variant ] ) ? $cf7_keys[ $variant ] : 'cf7_form_general';
$cf7_shortcode = ekatkova_get_cf7_shortcode( $cf7_key );

$phone = (string) ekatkova_option( 'phone', '' );
$email = (string) ekatkova_option( 'email', '' );

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="contact">
			<div class="contact__copy">
				<?php if ( $eyebrow ) : ?>
					<span class="eyebrow"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
				<?php endif; ?>
				<?php if ( $title ) : ?>
					<h2 class="section-title"><?php echo ekatkova_render_title( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( $body ) : ?>
					<p class="section-sub"><?php echo ekatkova_render_text( $body ); ?></p>
				<?php endif; ?>

				<?php if ( $phone || $email ) : ?>
					<div class="contact__direct">
						<?php if ( $phone ) : ?>
							<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" class="contact__phone"><?php echo esc_html( $phone ); ?></a>
						<?php endif; ?>
						<?php if ( $email ) : ?>
							<a href="<?php echo esc_url( 'mailto:' . $email ); ?>" class="contact__email"><?php echo esc_html( $email ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $cf7_shortcode ) : ?>
				<div class="contact__form-wrap">
					<?php echo do_shortcode( $cf7_shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
