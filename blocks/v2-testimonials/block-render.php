<?php
/**
 * V2 Testimonials & Stats block render.
 *
 * @package ekatkova
 *
 * @var array $block Block settings.
 */

defined( 'ABSPATH' ) || exit;

$id = 'v2-testimonials-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'v2-section v2-section--dark v2-tst';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$eyebrow      = (string) get_field( 'eyebrow' );
$heading      = (string) get_field( 'heading' );
$testimonials = get_field( 'testimonials' );
$stats        = get_field( 'stats' );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="v2-section-head" data-aos="fade-up">
			<div class="v2-section-head__text">
				<?php if ( $eyebrow ) : ?>
					<span class="v2-eyebrow v2-eyebrow--light"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 class="v2-heading"><?php echo ekatkova_render_title( $heading ); ?></h2>
				<?php endif; ?>
			</div>
		</div>

		<div class="v2-tst__grid">
			<?php if ( is_array( $testimonials ) && $testimonials ) : ?>
				<div class="v2-tst__cards">
					<?php
					foreach ( $testimonials as $index => $t ) :
						$quote  = isset( $t['quote'] ) ? (string) $t['quote'] : '';
						$author = isset( $t['author'] ) ? (string) $t['author'] : '';
						$role   = isset( $t['role'] ) ? (string) $t['role'] : '';
						if ( ! $quote ) {
							continue;
						}
						?>
						<figure class="v2-tst__card" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( (string) ( $index * 80 ) ); ?>">
							<blockquote class="v2-tst__quote"><?php echo ekatkova_render_multiline_text( $quote ); ?></blockquote>
							<?php if ( $author || $role ) : ?>
								<figcaption class="v2-tst__author">
									<?php if ( $author ) : ?>
										<span class="v2-tst__name"><?php echo ekatkova_render_text( $author ); ?></span>
									<?php endif; ?>
									<?php if ( $role ) : ?>
										<span class="v2-tst__role"><?php echo ekatkova_render_text( $role ); ?></span>
									<?php endif; ?>
								</figcaption>
							<?php endif; ?>
						</figure>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( is_array( $stats ) && $stats ) : ?>
				<aside class="v2-tst__stats" data-aos="fade-up" data-aos-delay="160">
					<?php
					foreach ( $stats as $stat ) :
						$number = isset( $stat['number'] ) ? (string) $stat['number'] : '';
						$label  = isset( $stat['label'] ) ? (string) $stat['label'] : '';
						if ( ! $number && ! $label ) {
							continue;
						}
						?>
						<div class="v2-tst__stat">
							<?php if ( $number ) : ?>
								<span class="v2-tst__stat-n"><?php echo ekatkova_render_text( $number ); ?></span>
							<?php endif; ?>
							<?php if ( $label ) : ?>
								<span class="v2-tst__stat-l"><?php echo ekatkova_render_text( $label ); ?></span>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</aside>
			<?php endif; ?>
		</div>
	</div>
</section>
