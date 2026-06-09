<?php
/**
 * Search results.
 *
 * @package ekatkova
 */

get_header();
?>

<section class="section">
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Search', 'ekatkova' ); ?></span>
		<h1 class="section-title"><?php printf( esc_html__( 'Results for "%s"', 'ekatkova' ), esc_html( get_search_query() ) ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<div class="blog-grid" style="margin-top:48px;">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php ekatkova_render_blog_card( get_the_ID() ); ?>
				<?php endwhile; ?>
			</div>
			<?php ekatkova_pagination(); ?>
		<?php else : ?>
			<p class="section-sub"><?php esc_html_e( 'No results found.', 'ekatkova' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
