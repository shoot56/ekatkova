<?php
/**
 * Blog Posts Grid block render.
 *
 * @package ekatkova
 *
 * @var array  $block
 * @var string $content
 * @var bool   $is_preview
 * @var int    $post_id
 */

defined( 'ABSPATH' ) || exit;

$id = 'blog-posts-grid-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'blog-posts-grid-block section';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$eyebrow    = (string) get_field( 'eyebrow' );
$title      = (string) get_field( 'title' );
$link_label = (string) get_field( 'link_label' );
$link_url   = (string) get_field( 'link_url' );
$source     = (string) get_field( 'source' ) ?: 'recent';
$count      = (int) get_field( 'count' );
$count      = $count > 0 ? $count : 3;

$post_ids = array();

if ( 'manual' === $source ) {
	$manual = get_field( 'manual_posts' );
	if ( is_array( $manual ) ) {
		foreach ( $manual as $item ) {
			$post_ids[] = is_object( $item ) ? (int) $item->ID : (int) $item;
		}
	}
} else {
	$query_args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => $count,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( 'category' === $source ) {
		$category = get_field( 'category' );
		$cat_id   = is_object( $category ) ? (int) $category->term_id : (int) $category;
		if ( $cat_id ) {
			$query_args['cat'] = $cat_id;
		}
	}

	$query = new WP_Query( $query_args );
	if ( $query->have_posts() ) {
		$post_ids = $query->posts;
	}
	wp_reset_postdata();
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<?php if ( $eyebrow || $title || ( $link_label && $link_url ) ) : ?>
			<div class="section__head section__head--row">
				<?php if ( $eyebrow || $title ) : ?>
					<div>
						<?php if ( $eyebrow ) : ?>
							<span class="eyebrow"><?php echo ekatkova_render_text( $eyebrow ); ?></span>
						<?php endif; ?>
						<?php if ( $title ) : ?>
							<h2 class="section-title"><?php echo ekatkova_render_title( $title ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $link_label && $link_url ) : ?>
					<a href="<?php echo esc_url( $link_url ); ?>" class="text-link"><?php echo esc_html( $link_label ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $post_ids ) : ?>
			<div class="blog-grid">
				<?php foreach ( $post_ids as $blog_post_id ) : ?>
					<?php ekatkova_render_blog_card( $blog_post_id ); ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
