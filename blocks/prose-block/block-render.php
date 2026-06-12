<?php
/**
 * Prose Block render.
 *
 * @package ekatkova
 *
 * @var array  $block      Block settings.
 * @var string $content    Inner content.
 * @var bool   $is_preview Preview flag.
 * @var int    $post_id    Post ID.
 */

defined( 'ABSPATH' ) || exit;

$id = 'prose-block-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$centered = (bool) get_field( 'centered' );
$dropcap  = get_field( 'dropcap' );
if ( null === $dropcap ) {
	$dropcap = true;
}

$section_classes = 'section';
if ( ! empty( $block['className'] ) ) {
	$section_classes .= ' ' . $block['className'];
}

$prose_classes = 'prose-block';
if ( $centered ) {
	$prose_classes .= ' is-centered';
}
if ( ! $dropcap ) {
	$prose_classes .= ' no-dropcap';
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $section_classes ) );

$content = ekatkova_decode_block_text( (string) get_field( 'content' ) );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<?php if ( $content ) : ?>
			<div class="<?php echo esc_attr( $prose_classes ); ?>">
				<?php echo wp_kses_post( $content ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
