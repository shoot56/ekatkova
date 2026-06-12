<?php
/**
 * Process Steps block render.
 *
 * @package ekatkova
 *
 * @var array    $block      Block settings and attributes.
 * @var string   $content    Inner HTML.
 * @var bool     $is_preview Preview flag.
 * @var int      $post_id    Post ID.
 */

defined( 'ABSPATH' ) || exit;

$id = 'process-steps-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'section process-steps';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$eyebrow = (string) get_field( 'eyebrow' );
$title   = (string) get_field( 'title' );
$columns = (string) get_field( 'columns' );
$columns = in_array( $columns, array( '3', '4' ), true ) ? $columns : '4';

$process_classes = 'process';
if ( '3' === $columns ) {
	$process_classes .= ' process--3';
}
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

		<?php if ( have_rows( 'steps' ) ) : ?>
			<div class="<?php echo esc_attr( $process_classes ); ?>">
				<?php
				while ( have_rows( 'steps' ) ) :
					the_row();
					$step_number = (string) get_sub_field( 'number' );
					$step_title  = (string) get_sub_field( 'title' );
					$step_body   = (string) get_sub_field( 'body' );
					?>
					<div class="process-step">
						<?php if ( $step_number ) : ?>
							<span class="process-step__num"><?php echo esc_html( $step_number ); ?></span>
						<?php endif; ?>
						<?php if ( $step_title ) : ?>
							<h3 class="process-step__title"><?php echo ekatkova_render_title( $step_title ); ?></h3>
						<?php endif; ?>
						<?php if ( $step_body ) : ?>
							<p class="process-step__body"><?php echo ekatkova_render_text( $step_body ); ?></p>
						<?php endif; ?>
					</div>
				<?php endwhile; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
