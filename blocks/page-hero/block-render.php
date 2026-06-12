<?php
/**
 * Page Hero block render.
 *
 * @package ekatkova
 *
 * @var array  $block      Block settings.
 * @var string $content    Inner content.
 * @var bool   $is_preview Preview flag.
 * @var int    $post_id    Post ID.
 */

defined( 'ABSPATH' ) || exit;

$id = 'page-hero-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$layout = (string) get_field( 'layout' );
if ( ! $layout ) {
	$layout = 'split';
}

$classes = 'page-hero';
if ( 'split' === $layout ) {
	$classes .= ' page-hero--split';
}
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$eyebrow    = (string) get_field( 'eyebrow' );
$title      = (string) get_field( 'title' );
$lead       = (string) get_field( 'lead' );
$image      = get_field( 'image' );
$cta1_label = (string) get_field( 'cta1_label' );
$cta1_url   = (string) get_field( 'cta1_url' );
$cta2_label = (string) get_field( 'cta2_label' );
$cta2_url   = (string) get_field( 'cta2_url' );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<?php if ( 'split' === $layout ) : ?>
			<div class="page-hero__grid">
				<div class="page-hero__copy">
					<?php if ( $eyebrow ) : ?>
						<span class="eyebrow page-hero__eyebrow"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
					<?php endif; ?>

					<?php if ( $title ) : ?>
						<h1 class="page-hero__title"><?php echo ekatkova_render_title( $title ); ?></h1>
					<?php endif; ?>

					<?php if ( $lead ) : ?>
						<p class="page-hero__lead"><?php echo esc_html( $lead ); ?></p>
					<?php endif; ?>

					<?php if ( $cta1_label || $cta2_label ) : ?>
						<div class="page-hero__ctas">
							<?php if ( $cta1_label && $cta1_url ) : ?>
								<a href="<?php echo esc_url( $cta1_url ); ?>" class="btn btn--primary"><?php echo esc_html( $cta1_label ); ?></a>
							<?php endif; ?>
							<?php if ( $cta2_label && $cta2_url ) : ?>
								<a href="<?php echo esc_url( $cta2_url ); ?>" class="btn btn--secondary"><?php echo esc_html( $cta2_label ); ?></a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="page-hero__image ph-image">
					<?php
					if ( is_array( $image ) && ! empty( $image['ID'] ) ) {
						echo wp_get_attachment_image(
							(int) $image['ID'],
							'hero-portrait',
							false,
							array(
								'style' => 'width:100%;height:100%;object-fit:cover;position:absolute;inset:0;',
								'loading' => 'eager',
							)
						);
					}
					?>
				</div>
			</div>
		<?php else : ?>
			<div class="page-hero__copy">
				<?php if ( $eyebrow ) : ?>
					<span class="eyebrow page-hero__eyebrow"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
				<?php endif; ?>

				<?php if ( $title ) : ?>
					<h1 class="page-hero__title"><?php echo ekatkova_render_title( $title ); ?></h1>
				<?php endif; ?>

				<?php if ( $lead ) : ?>
					<p class="page-hero__lead"><?php echo esc_html( $lead ); ?></p>
				<?php endif; ?>

				<?php if ( $cta1_label || $cta2_label ) : ?>
					<div class="page-hero__ctas">
						<?php if ( $cta1_label && $cta1_url ) : ?>
							<a href="<?php echo esc_url( $cta1_url ); ?>" class="btn btn--primary"><?php echo esc_html( $cta1_label ); ?></a>
						<?php endif; ?>
						<?php if ( $cta2_label && $cta2_url ) : ?>
							<a href="<?php echo esc_url( $cta2_url ); ?>" class="btn btn--secondary"><?php echo esc_html( $cta2_label ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
