<?php
/**
 * Site CTA Strip block render.
 *
 * @package ekatkova
 *
 * @var array  $block
 * @var string $content
 * @var bool   $is_preview
 * @var int    $post_id
 */

defined( 'ABSPATH' ) || exit;

$id = 'site-cta-strip-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'site-cta-strip-block site-cta-strip';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$eyebrow      = (string) get_field( 'eyebrow' );
$title        = (string) get_field( 'title' );
$button_label = (string) get_field( 'button_label' );
$button_url   = (string) get_field( 'button_url' );

$title_id = $id . '-title';

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class'            => $classes,
		'aria-labelledby'  => $title ? $title_id : null,
	)
);
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="site-cta-strip__inner">
		<div>
			<?php if ( $eyebrow ) : ?>
				<span class="site-cta-strip__eyebrow"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h2 id="<?php echo esc_attr( $title_id ); ?>" class="site-cta-strip__title"><?php echo ekatkova_render_title( $title ); ?></h2>
			<?php endif; ?>
		</div>
		<?php if ( $button_label && $button_url ) : ?>
			<a href="<?php echo esc_url( $button_url ); ?>" class="btn btn--accent"><?php echo esc_html( $button_label ); ?></a>
		<?php endif; ?>
	</div>
</section>
