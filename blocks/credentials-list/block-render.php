<?php
/**
 * Credentials List block render.
 *
 * @package ekatkova
 *
 * @var array    $block      Block settings and attributes.
 * @var string   $content    Inner HTML.
 * @var bool     $is_preview Preview flag.
 * @var int      $post_id    Post ID.
 */

defined( 'ABSPATH' ) || exit;

$id = 'credentials-list-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'section credentials-list';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<?php if ( have_rows( 'items' ) ) : ?>
			<ul class="creds">
				<?php
				while ( have_rows( 'items' ) ) :
					the_row();
					$key   = (string) get_sub_field( 'key' );
					$value = (string) get_sub_field( 'value' );
					?>
					<li>
						<?php if ( $key ) : ?>
							<span class="creds__k"><?php echo ekatkova_render_text( $key ); ?></span>
						<?php endif; ?>
						<?php if ( $value ) : ?>
							<span class="creds__v"><?php echo ekatkova_render_text( $value ); ?></span>
						<?php endif; ?>
					</li>
				<?php endwhile; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
