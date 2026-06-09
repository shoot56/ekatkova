<?php
/**
 * Fallback template.
 *
 * @package ekatkova
 */

get_header();
?>

<div class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class(); ?>>
					<h1 class="section-title"><?php the_title(); ?></h1>
					<div class="prose-block"><?php the_content(); ?></div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No content found.', 'ekatkova' ); ?></p>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
