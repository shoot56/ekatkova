<?php
/**
 * V2 Insights Grid block render.
 *
 * @package ekatkova
 *
 * @var array $block Block settings.
 */

defined( 'ABSPATH' ) || exit;

$id = 'v2-insights-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'v2-section v2-section--light v2-insights';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

$eyebrow    = (string) get_field( 'eyebrow' );
$heading    = (string) get_field( 'heading' );
$link_label = (string) get_field( 'link_label' );
$link_url   = (string) get_field( 'link_url' );
$count      = (int) get_field( 'count' );
if ( $count < 1 ) {
	$count = 4;
}

$query = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => $count,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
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

		<?php if ( $query->have_posts() ) : ?>
			<div class="v2-insights__grid">
				<?php
				$delay = 0;
				while ( $query->have_posts() ) :
					$query->the_post();
					$cats = get_the_category();
					$cat  = $cats ? $cats[0]->name : '';
					?>
					<a class="v2-insights__card" href="<?php the_permalink(); ?>" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( (string) $delay ); ?>">
						<span class="v2-insights__media ph-image">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'blog-card', array( 'class' => 'v2-insights__img', 'loading' => 'lazy' ) ); ?>
							<?php endif; ?>
						</span>
						<span class="v2-insights__meta">
							<?php if ( $cat ) : ?>
								<span class="v2-insights__cat"><?php echo esc_html( $cat ); ?></span>
							<?php endif; ?>
							<span class="v2-insights__date"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
						</span>
						<span class="v2-insights__title"><?php echo esc_html( get_the_title() ); ?></span>
					</a>
					<?php
					$delay += 80;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
