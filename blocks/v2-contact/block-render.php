<?php
/**
 * V2 Contact CTA block render.
 *
 * @package ekatkova
 *
 * @var array $block Block settings.
 */

defined( 'ABSPATH' ) || exit;

$id = 'v2-contact-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'v2-section v2-section--deep v2-contact';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$eyebrow        = (string) get_field( 'eyebrow' );
$heading        = (string) get_field( 'heading' );
$body           = (string) get_field( 'body' );
$items          = get_field( 'contact_items' );
$form_shortcode = (string) get_field( 'form_shortcode' );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container v2-contact__grid">
		<div class="v2-contact__intro" data-aos="fade-up">
			<?php if ( $eyebrow ) : ?>
				<span class="v2-eyebrow v2-eyebrow--light"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 class="v2-heading v2-contact__heading"><?php echo ekatkova_render_title( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $body ) : ?>
				<p class="v2-lead"><?php echo ekatkova_render_multiline_text( $body ); ?></p>
			<?php endif; ?>

			<?php if ( is_array( $items ) && $items ) : ?>
				<ul class="v2-contact__items">
					<?php
					foreach ( $items as $item ) :
						$label = isset( $item['label'] ) ? (string) $item['label'] : '';
						$value = isset( $item['value'] ) ? (string) $item['value'] : '';
						$url   = isset( $item['url'] ) ? (string) $item['url'] : '';
						if ( ! $value ) {
							continue;
						}
						?>
						<li class="v2-contact__item">
							<?php if ( $label ) : ?>
								<span class="v2-contact__item-label"><?php echo ekatkova_render_text( $label ); ?></span>
							<?php endif; ?>
							<?php if ( $url ) : ?>
								<a class="v2-contact__item-value" href="<?php echo esc_url( $url ); ?>"><?php echo ekatkova_render_text( $value ); ?></a>
							<?php else : ?>
								<span class="v2-contact__item-value"><?php echo ekatkova_render_text( $value ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php if ( $form_shortcode ) : ?>
			<div class="v2-contact__form" data-aos="fade-up" data-aos-delay="120">
				<?php echo do_shortcode( $form_shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>
</section>
