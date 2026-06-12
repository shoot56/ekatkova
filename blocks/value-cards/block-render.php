<?php
/**
 * Value Cards block render.
 *
 * @package ekatkova
 *
 * @var array    $block      Block settings and attributes.
 * @var string   $content    Inner HTML.
 * @var bool     $is_preview Preview flag.
 * @var int      $post_id    Post ID.
 */

defined( 'ABSPATH' ) || exit;

$id = 'value-cards-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'section value-cards';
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

		<?php if ( have_rows( 'cards' ) ) : ?>
			<div class="value-grid">
				<?php
				while ( have_rows( 'cards' ) ) :
					the_row();
					$card_key   = (string) get_sub_field( 'key' );
					$card_title = (string) get_sub_field( 'title' );
					$card_body  = (string) get_sub_field( 'body' );
					?>
					<div class="value-card">
						<?php if ( $card_key ) : ?>
							<span class="value-card__k"><?php echo esc_html( $card_key ); ?></span>
						<?php endif; ?>
						<?php if ( $card_title ) : ?>
							<h3 class="value-card__title"><?php echo ekatkova_render_title( $card_title ); ?></h3>
						<?php endif; ?>
						<?php if ( $card_body ) : ?>
							<p class="value-card__body"><?php echo ekatkova_render_text( $card_body ); ?></p>
						<?php endif; ?>
					</div>
				<?php endwhile; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
