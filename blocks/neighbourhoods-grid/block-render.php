<?php
/**
 * Neighbourhoods Grid block render.
 *
 * @package ekatkova
 *
 * @var array  $block
 * @var string $content
 * @var bool   $is_preview
 * @var int    $post_id
 */

defined( 'ABSPATH' ) || exit;

$id = 'neighbourhoods-grid-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'neighbourhoods-grid-block section section--paper';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$eyebrow = (string) get_field( 'eyebrow' );
$title   = (string) get_field( 'title' );
$items   = get_field( 'items' );

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<?php if ( $eyebrow || $title ) : ?>
			<div class="section__head section__head--row">
				<div>
					<?php if ( $eyebrow ) : ?>
						<span class="eyebrow"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
					<?php endif; ?>
					<?php if ( $title ) : ?>
						<h2 class="section-title"><?php echo ekatkova_render_title( $title ); ?></h2>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( is_array( $items ) && $items ) : ?>
			<div class="neighs">
				<?php foreach ( $items as $item ) : ?>
					<?php
					$name         = isset( $item['name'] ) ? (string) $item['name'] : '';
					$region       = isset( $item['region'] ) ? (string) $item['region'] : '';
					$avg_price    = isset( $item['avg_price'] ) ? (string) $item['avg_price'] : '';
					$active_count = isset( $item['active_count'] ) ? (string) $item['active_count'] : '';
					$url          = isset( $item['url'] ) ? (string) $item['url'] : '';
					$size         = isset( $item['size'] ) && 'large' === $item['size'] ? 'large' : 'small';
					$image        = isset( $item['image'] ) ? $item['image'] : null;
					$image_url    = '';
					$image_alt    = $name;

					if ( is_array( $image ) && ! empty( $image['url'] ) ) {
						$image_url = $image['url'];
						$image_alt = ! empty( $image['alt'] ) ? $image['alt'] : $name;
					} elseif ( is_numeric( $image ) ) {
						$image_url = wp_get_attachment_image_url( (int) $image, 'large' );
						$image_alt = get_post_meta( (int) $image, '_wp_attachment_image_alt', true ) ?: $name;
					}

					if ( ! $name || ! $url ) {
						continue;
					}

					$card_class = 'neigh-card neigh-card--' . ( 'large' === $size ? 'lg' : 'sm' );
					?>
					<a href="<?php echo esc_url( $url ); ?>" class="<?php echo esc_attr( $card_class ); ?>">
						<div class="neigh-card__image ph-image">
							<?php if ( $image_url ) : ?>
								<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" loading="lazy" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
							<?php endif; ?>
						</div>
						<div class="neigh-card__body">
							<?php if ( $region && 'large' === $size ) : ?>
								<span class="eyebrow"><?php echo esc_html( $region ); ?></span>
							<?php endif; ?>
							<span class="neigh-card__name"><?php echo esc_html( $name ); ?></span>
							<?php if ( $avg_price || $active_count ) : ?>
								<div class="neigh-card__meta">
									<?php if ( $avg_price ) : ?>
										<span><?php esc_html_e( 'Avg', 'ekatkova' ); ?> <b><?php echo esc_html( $avg_price ); ?></b></span>
									<?php endif; ?>
									<?php if ( $active_count ) : ?>
										<span><?php echo esc_html( $active_count ); ?></span>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
