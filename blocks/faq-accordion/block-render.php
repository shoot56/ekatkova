<?php
/**
 * FAQ Accordion block render.
 *
 * @package ekatkova
 *
 * @var array    $block      Block settings and attributes.
 * @var string   $content    Inner HTML.
 * @var bool     $is_preview Preview flag.
 * @var int      $post_id    Post ID.
 */

defined( 'ABSPATH' ) || exit;

$id = 'faq-accordion-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'section faq-accordion';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$eyebrow = (string) get_field( 'eyebrow' );
$title   = (string) get_field( 'title' );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<?php if ( $eyebrow || $title ) : ?>
			<div class="section__head">
				<?php if ( $eyebrow ) : ?>
					<span class="eyebrow"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
				<?php endif; ?>
				<?php if ( $title ) : ?>
					<h2 class="section-title"><?php echo ekatkova_render_title( $title ); ?></h2>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( have_rows( 'items' ) ) : ?>
			<div class="faq">
				<?php
				$item_index = 0;
				while ( have_rows( 'items' ) ) :
					the_row();
					$question = (string) get_sub_field( 'question' );
					$answer   = (string) get_sub_field( 'answer' );
					$is_open  = 0 === $item_index;
					++$item_index;
					?>
					<details class="faq__item"<?php echo $is_open ? ' open' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php if ( $question ) : ?>
							<summary><?php echo ekatkova_render_text( $question ); ?></summary>
						<?php endif; ?>
						<?php if ( $answer ) : ?>
							<div class="faq__body"><?php echo wp_kses_post( $answer ); ?></div>
						<?php endif; ?>
					</details>
				<?php endwhile; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
