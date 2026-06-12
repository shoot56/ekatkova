<?php
/**
 * Feature Row block render.
 *
 * @package ekatkova
 *
 * @var array  $block      Block settings.
 * @var string $content    Inner content.
 * @var bool   $is_preview Preview flag.
 * @var int    $post_id    Post ID.
 */

defined( 'ABSPATH' ) || exit;

$id = 'feature-row-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$flip = (bool) get_field( 'flip' );

$row_classes = 'feature-row';
if ( $flip ) {
	$row_classes .= ' feature-row--flip';
}

$section_classes = 'section section--paper feature-row-block';
if ( ! empty( $block['className'] ) ) {
	$section_classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $section_classes ) );

$eyebrow    = (string) get_field( 'eyebrow' );
$title      = (string) get_field( 'title' );
$body       = (string) get_field( 'body' );
$image      = get_field( 'image' );
$list       = get_field( 'list' );
$cta_label  = (string) get_field( 'cta_label' );
$cta_url    = (string) get_field( 'cta_url' );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="<?php echo esc_attr( $row_classes ); ?>">
			<div class="feature-row__media ph-image">
				<?php
				if ( is_array( $image ) && ! empty( $image['ID'] ) ) {
					echo wp_get_attachment_image(
						(int) $image['ID'],
						'large',
						false,
						array(
							'style'   => 'width:100%;height:100%;object-fit:cover;position:absolute;inset:0;',
							'loading' => 'lazy',
						)
					);
				}
				?>
			</div>

			<div class="feature-row__copy">
				<?php if ( $eyebrow ) : ?>
					<span class="eyebrow"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
				<?php endif; ?>

				<?php if ( $title ) : ?>
					<h3 class="feature-row__title"><?php echo ekatkova_render_title( $title ); ?></h3>
				<?php endif; ?>

				<?php if ( $body ) : ?>
					<p class="feature-row__body"><?php echo ekatkova_render_text( $body ); ?></p>
				<?php endif; ?>

				<?php if ( is_array( $list ) && $list ) : ?>
					<ul class="feature-row__list">
						<?php foreach ( $list as $item ) : ?>
							<?php
							$text = isset( $item['text'] ) ? (string) $item['text'] : '';
							if ( ! $text ) {
								continue;
							}
							?>
							<li><?php echo ekatkova_render_text( $text ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<?php if ( $cta_label && $cta_url ) : ?>
					<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--secondary"><?php echo esc_html( $cta_label ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
