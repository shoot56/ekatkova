<?php
/**
 * Blog archive — Market Insights.
 *
 * @package ekatkova
 */

get_header();

$paged    = max( 1, get_query_var( 'paged' ) );
$cat_slug = isset( $_GET['category'] ) ? sanitize_text_field( wp_unslash( $_GET['category'] ) ) : '';
$categories = get_categories( array( 'hide_empty' => true ) );

$featured_query = new WP_Query(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'no_found_rows'  => true,
	)
);

$grid_args = array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => 9,
	'paged'          => $paged,
);
if ( $cat_slug ) {
	$grid_args['category_name'] = $cat_slug;
}
if ( $featured_query->have_posts() && 1 === $paged && ! $cat_slug ) {
	$grid_args['post__not_in'] = array( $featured_query->posts[0]->ID );
	$grid_args['posts_per_page'] = 8;
}
$grid_query = new WP_Query( $grid_args );

$newsletter_cf7 = ekatkova_get_cf7_shortcode( 'cf7_form_newsletter' );
?>

<section class="blog-head">
	<div class="container">
		<div class="blog-head__inner">
			<span class="eyebrow"><?php esc_html_e( 'Journal', 'ekatkova' ); ?></span>
			<h1 class="section-title"><?php esc_html_e( 'Market ', 'ekatkova' ); ?><em><?php esc_html_e( 'Insights', 'ekatkova' ); ?></em>.</h1>
			<p class="section-sub"><?php esc_html_e( 'Analysis, buyer and seller guidance, and neighbourhood notes from Toronto and the GTA.', 'ekatkova' ); ?></p>
		</div>
	</div>
</section>

<div class="container">
	<nav class="blog-cats" aria-label="<?php esc_attr_e( 'Categories', 'ekatkova' ); ?>">
		<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>" class="blog-cat<?php echo $cat_slug ? '' : ' is-active'; ?>"><?php esc_html_e( 'All', 'ekatkova' ); ?></a>
		<?php foreach ( $categories as $cat ) : ?>
			<a href="<?php echo esc_url( add_query_arg( 'category', $cat->slug, get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ) ); ?>" class="blog-cat<?php echo $cat_slug === $cat->slug ? ' is-active' : ''; ?>"><?php echo esc_html( $cat->name ); ?></a>
		<?php endforeach; ?>
	</nav>
</div>

<?php if ( $featured_query->have_posts() && 1 === $paged && ! $cat_slug ) : ?>
<section class="blog-featured">
	<div class="container">
		<?php
		$featured_query->the_post();
		$cats = get_the_category();
		?>
		<a href="<?php the_permalink(); ?>" class="blog-featured__card">
			<div class="blog-featured__media ph-image">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large', array( 'style' => 'width:100%;height:100%;object-fit:cover;position:absolute;inset:0;' ) ); ?>
				<?php endif; ?>
			</div>
			<div>
				<div class="blog-featured__meta">
					<?php if ( $cats ) : ?><span><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
					<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
				</div>
				<h2 class="blog-featured__title"><?php the_title(); ?></h2>
				<p class="blog-featured__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 35 ) ); ?></p>
				<span class="blog-featured__more text-link"><?php esc_html_e( 'Read article →', 'ekatkova' ); ?></span>
			</div>
		</a>
		<?php wp_reset_postdata(); ?>
	</div>
</section>
<?php endif; ?>

<section class="blog-archive">
	<div class="container">
		<?php if ( $grid_query->have_posts() ) : ?>
			<div class="blog-grid">
				<?php
				while ( $grid_query->have_posts() ) :
					$grid_query->the_post();
					ekatkova_render_blog_card( get_the_ID() );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php ekatkova_pagination( $grid_query ); ?>
		<?php else : ?>
			<p class="section-sub"><?php esc_html_e( 'No articles found.', 'ekatkova' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<section class="section section--paper">
	<div class="container">
		<div class="newsletter">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Stay informed', 'ekatkova' ); ?></span>
				<h2 class="newsletter__title"><?php esc_html_e( 'Market updates, ', 'ekatkova' ); ?><em><?php esc_html_e( 'in your inbox', 'ekatkova' ); ?></em>.</h2>
				<p class="newsletter__body"><?php esc_html_e( 'Occasional notes on Toronto and GTA real estate — no spam, unsubscribe anytime.', 'ekatkova' ); ?></p>
			</div>
			<div>
				<?php if ( $newsletter_cf7 ) : ?>
					<?php echo do_shortcode( $newsletter_cf7 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<form class="newsletter__form" action="#" method="post" onsubmit="return false;">
						<input class="newsletter__input" type="email" placeholder="<?php esc_attr_e( 'Your email', 'ekatkova' ); ?>" aria-label="<?php esc_attr_e( 'Email', 'ekatkova' ); ?>">
						<button class="newsletter__submit" type="submit"><?php esc_html_e( 'Subscribe →', 'ekatkova' ); ?></button>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
