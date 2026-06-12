<?php
/**
 * Contact Page Grid block render.
 *
 * @package ekatkova
 *
 * @var array  $block
 * @var string $content
 * @var bool   $is_preview
 * @var int    $post_id
 */

defined( 'ABSPATH' ) || exit;

$id = 'contact-page-grid-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'contact-page-grid-block section section--paper';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$blocks      = get_field( 'blocks' );
$hours       = (string) get_field( 'hours' );
$languages   = (string) get_field( 'languages' );
$socials     = get_field( 'socials' );
$map_embed   = (string) get_field( 'map_embed' );
$show_map    = get_field( 'show_map' );
$show_map    = ( $show_map === null || $show_map === '' ) ? true : (bool) $show_map;

$cf7_shortcode = ekatkova_get_cf7_shortcode( 'cf7_form_general' );

$map_allowed = array(
	'iframe' => array(
		'src'             => true,
		'width'           => true,
		'height'          => true,
		'style'           => true,
		'frameborder'     => true,
		'allow'           => true,
		'allowfullscreen' => true,
		'loading'         => true,
		'referrerpolicy'  => true,
		'title'           => true,
	),
);

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="contact-grid">
			<div class="contact-info">
				<?php if ( is_array( $blocks ) ) : ?>
					<?php foreach ( $blocks as $block_row ) : ?>
						<?php
						$key     = isset( $block_row['key'] ) ? (string) $block_row['key'] : '';
						$value   = isset( $block_row['value'] ) ? (string) $block_row['value'] : '';
						$is_link = ! empty( $block_row['is_link'] );
						if ( ! $key || ! $value ) {
							continue;
						}
						?>
						<div class="contact-block">
							<span class="contact-block__k"><?php echo esc_html( $key ); ?></span>
							<?php if ( $is_link ) : ?>
								<?php
								$href = strpos( $value, '@' ) !== false && strpos( $value, ' ' ) === false
									? 'mailto:' . $value
									: ( preg_match( '/^\+?[\d\s().-]+$/', $value ) ? 'tel:' . preg_replace( '/[^0-9+]/', '', $value ) : $value );
								?>
								<a href="<?php echo esc_url( $href ); ?>" class="contact-block__big"><?php echo esc_html( $value ); ?></a>
							<?php else : ?>
								<span class="contact-block__v"><?php echo ekatkova_render_multiline_text( $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>

				<?php if ( $hours ) : ?>
					<div class="contact-block">
						<span class="contact-block__k"><?php esc_html_e( 'Hours', 'ekatkova' ); ?></span>
						<span class="contact-block__v"><?php echo ekatkova_render_multiline_text( $hours ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</div>
				<?php endif; ?>

				<?php if ( $languages ) : ?>
					<div class="contact-block">
						<span class="contact-block__k"><?php esc_html_e( 'Languages', 'ekatkova' ); ?></span>
						<span class="contact-block__v"><?php echo esc_html( $languages ); ?></span>
					</div>
				<?php endif; ?>

				<?php if ( is_array( $socials ) && $socials ) : ?>
					<div class="contact-block">
						<span class="contact-block__k"><?php esc_html_e( 'Follow', 'ekatkova' ); ?></span>
						<div class="contact-socials">
							<?php foreach ( $socials as $social ) : ?>
								<?php
								$label = isset( $social['label'] ) ? (string) $social['label'] : '';
								$url   = isset( $social['url'] ) ? (string) $social['url'] : '';
								if ( ! $label || ! $url ) {
									continue;
								}
								?>
								<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $cf7_shortcode ) : ?>
				<div class="contact__form-wrap">
					<?php echo do_shortcode( $cf7_shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $show_map && $map_embed ) : ?>
			<div class="contact-map">
				<?php if ( false !== stripos( $map_embed, '<iframe' ) ) : ?>
					<?php echo wp_kses( $map_embed, $map_allowed ); ?>
				<?php else : ?>
					<iframe src="<?php echo esc_url( $map_embed ); ?>" width="100%" height="100%" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php esc_attr_e( 'Office location map', 'ekatkova' ); ?>"></iframe>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
