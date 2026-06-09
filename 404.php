<?php
/**
 * 404 template.
 *
 * @package ekatkova
 */

get_header();
?>

<section class="section">
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Page not found', 'ekatkova' ); ?></span>
		<h1 class="section-title"><?php esc_html_e( 'This page could not be found.', 'ekatkova' ); ?></h1>
		<p class="section-sub"><?php esc_html_e( 'The listing or page you are looking for may have been removed or the URL has changed.', 'ekatkova' ); ?></p>
		<div style="margin-top:32px;display:flex;gap:12px;flex-wrap:wrap;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary"><?php esc_html_e( 'Back home', 'ekatkova' ); ?></a>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'listing' ) ?: home_url( '/listings/' ) ); ?>" class="btn btn--secondary"><?php esc_html_e( 'View listings', 'ekatkova' ); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();
