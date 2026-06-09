<?php
/**
 * Stat Band block render.
 *
 * @package ekatkova
 *
 * @var array  $block      Block settings.
 * @var string $content    Inner content.
 * @var bool   $is_preview Preview flag.
 * @var int    $post_id    Post ID.
 */

defined( 'ABSPATH' ) || exit;

$id = 'stat-band-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$dark_section = (bool) get_field( 'dark_section' );

$classes = 'section section--tight';
$classes .= $dark_section ? ' section--dark' : ' section--paper';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$stats = get_field( 'stats' );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<?php if ( is_array( $stats ) && $stats ) : ?>
			<div class="stat-band">
				<?php foreach ( $stats as $stat ) : ?>
					<?php
					$number = isset( $stat['number'] ) ? (string) $stat['number'] : '';
					$label  = isset( $stat['label'] ) ? (string) $stat['label'] : '';
					if ( ! $number && ! $label ) {
						continue;
					}
					?>
					<div class="stat-cell">
						<?php if ( $number ) : ?>
							<span class="stat-cell__n"><?php echo esc_html( $number ); ?></span>
						<?php endif; ?>
						<?php if ( $label ) : ?>
							<span class="stat-cell__l"><?php echo esc_html( $label ); ?></span>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
