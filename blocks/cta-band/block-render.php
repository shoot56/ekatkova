<?php
/**
 * CTA Band block render.
 *
 * @package ekatkova
 *
 * @var array  $block      Block settings.
 * @var string $content    Inner content.
 * @var bool   $is_preview Preview flag.
 * @var int    $post_id    Post ID.
 */

defined( 'ABSPATH' ) || exit;

$id = 'cta-band-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$dark_section = (bool) get_field( 'dark_section' );

$classes = 'section';
$classes .= $dark_section ? ' section--dark' : ' section--paper';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$title        = (string) get_field( 'title' );
$button_label = (string) get_field( 'button_label' );
$button_url   = (string) get_field( 'button_url' );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="cta-band">
			<?php if ( $title ) : ?>
				<h2 class="cta-band__title"><?php echo wp_kses( $title, ekatkova_title_kses() ); ?></h2>
			<?php endif; ?>

			<?php if ( $button_label && $button_url ) : ?>
				<a href="<?php echo esc_url( $button_url ); ?>" class="btn btn--accent"><?php echo esc_html( $button_label ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
