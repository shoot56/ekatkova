<?php
/**
 * V2 Quote Band block render.
 *
 * @package ekatkova
 *
 * @var array $block Block settings.
 */

defined( 'ABSPATH' ) || exit;

$id = 'v2-quote-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'v2-section v2-section--light v2-quote';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$quote      = (string) get_field( 'quote' );
$body       = (string) get_field( 'body' );
$note_title = (string) get_field( 'note_title' );
$note_text  = (string) get_field( 'note_text' );
$link_label = (string) get_field( 'link_label' );
$link_url   = (string) get_field( 'link_url' );

$has_note = $note_title || $note_text || ( $link_label && $link_url );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container v2-quote__grid">
		<div class="v2-quote__main" data-aos="fade-up">
			<?php if ( $quote ) : ?>
				<blockquote class="v2-quote__text"><?php echo ekatkova_render_title( $quote ); ?></blockquote>
			<?php endif; ?>
			<?php if ( $body ) : ?>
				<p class="v2-quote__body"><?php echo ekatkova_render_multiline_text( $body ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $has_note ) : ?>
			<aside class="v2-quote__note" data-aos="fade-up" data-aos-delay="120">
				<?php if ( $note_title ) : ?>
					<span class="v2-quote__note-title"><?php echo ekatkova_render_text( $note_title ); ?></span>
				<?php endif; ?>
				<?php if ( $note_text ) : ?>
					<p class="v2-quote__note-text"><?php echo ekatkova_render_multiline_text( $note_text ); ?></p>
				<?php endif; ?>
				<?php if ( $link_label && $link_url ) : ?>
					<a href="<?php echo esc_url( $link_url ); ?>" class="v2-text-link"><?php echo esc_html( $link_label ); ?></a>
				<?php endif; ?>
			</aside>
		<?php endif; ?>
	</div>
</section>
