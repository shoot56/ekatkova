<?php
/**
 * V2 Opportunities Grid block render.
 *
 * @package ekatkova
 *
 * @var array  $block      Block settings.
 * @var bool   $is_preview Preview flag.
 */

defined( 'ABSPATH' ) || exit;

$id = 'v2-opportunities-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'v2-section v2-section--light v2-opps';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$eyebrow    = (string) get_field( 'eyebrow' );
$heading    = (string) get_field( 'heading' );
$link_label = (string) get_field( 'link_label' );
$link_url   = (string) get_field( 'link_url' );
$tiles      = get_field( 'tiles' );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="v2-section-head" data-aos="fade-up">
			<div class="v2-section-head__text">
				<?php if ( $eyebrow ) : ?>
					<span class="v2-eyebrow"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 class="v2-heading"><?php echo ekatkova_render_title( $heading ); ?></h2>
				<?php endif; ?>
			</div>
			<?php if ( $link_label && $link_url ) : ?>
				<a href="<?php echo esc_url( $link_url ); ?>" class="v2-text-link"><?php echo esc_html( $link_label ); ?></a>
			<?php endif; ?>
		</div>

		<?php if ( is_array( $tiles ) && $tiles ) : ?>
			<div class="v2-opps__grid">
				<?php
				foreach ( $tiles as $index => $tile ) :
					$tile_title = isset( $tile['title'] ) ? (string) $tile['title'] : '';
					$tile_sub   = isset( $tile['subtitle'] ) ? (string) $tile['subtitle'] : '';
					$tile_url   = isset( $tile['url'] ) ? (string) $tile['url'] : '';
					$tile_img   = isset( $tile['image'] ) ? $tile['image'] : null;

					$img_url = '';
					if ( is_array( $tile_img ) && ! empty( $tile_img['ID'] ) ) {
						$img_url = (string) wp_get_attachment_image_url( (int) $tile_img['ID'], 'large' );
					}

					$tag      = $tile_url ? 'a' : 'div';
					$href     = $tile_url ? ' href="' . esc_url( $tile_url ) . '"' : '';
					$aos_delay = ( $index % 3 ) * 80;
					?>
					<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="v2-opps__tile ph-image"<?php echo $href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-aos="fade-up" data-aos-delay="<?php echo esc_attr( (string) $aos_delay ); ?>">
						<?php if ( $img_url ) : ?>
							<img class="v2-opps__img" src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $tile_title ); ?>" loading="lazy" width="480" height="640">
						<?php endif; ?>
						<span class="v2-opps__shade"></span>
						<span class="v2-opps__label">
							<?php if ( $tile_title ) : ?>
								<span class="v2-opps__name"><?php echo ekatkova_render_text( $tile_title ); ?></span>
							<?php endif; ?>
							<?php if ( $tile_sub ) : ?>
								<span class="v2-opps__sub"><?php echo ekatkova_render_text( $tile_sub ); ?></span>
							<?php endif; ?>
						</span>
					</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
