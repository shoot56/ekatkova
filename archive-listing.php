<?php
/**
 * Listings archive.
 *
 * @package ekatkova
 */

$paged         = max( 1, get_query_var( 'paged' ) );
$type          = isset( $_GET['type'] ) ? sanitize_text_field( wp_unslash( $_GET['type'] ) ) : '';
$neighbourhood = isset( $_GET['neighbourhood'] ) ? sanitize_text_field( wp_unslash( $_GET['neighbourhood'] ) ) : '';
$beds          = isset( $_GET['beds'] ) ? absint( $_GET['beds'] ) : 0;
$min_price     = isset( $_GET['min_price'] ) ? absint( $_GET['min_price'] ) : 0;
$max_price     = isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : 0;
$search        = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
$sort          = isset( $_GET['sort'] ) ? sanitize_text_field( wp_unslash( $_GET['sort'] ) ) : 'newest';

$args = array(
	'post_type'      => 'listing',
	'post_status'    => 'publish',
	'posts_per_page' => 9,
	'paged'          => $paged,
);

if ( $search ) {
	$args['s'] = $search;
}

$tax_query  = array();
$meta_query = array();

if ( $type ) {
	$tax_query[] = array(
		'taxonomy' => 'listing-type',
		'field'    => 'slug',
		'terms'    => $type,
	);
}
if ( $neighbourhood ) {
	$tax_query[] = array(
		'taxonomy' => 'neighbourhood',
		'field'    => 'slug',
		'terms'    => $neighbourhood,
	);
}
if ( $tax_query ) {
	$args['tax_query'] = $tax_query;
}

if ( $beds ) {
	$meta_query[] = array(
		'key'     => 'beds',
		'value'   => $beds,
		'compare' => '>=',
		'type'    => 'NUMERIC',
	);
}
if ( $min_price ) {
	$meta_query[] = array(
		'key'     => 'price',
		'value'   => $min_price,
		'compare' => '>=',
		'type'    => 'NUMERIC',
	);
}
if ( $max_price ) {
	$meta_query[] = array(
		'key'     => 'price',
		'value'   => $max_price,
		'compare' => '<=',
		'type'    => 'NUMERIC',
	);
}
if ( $meta_query ) {
	$args['meta_query'] = array_merge( array( 'relation' => 'AND' ), $meta_query );
}

if ( 'price_asc' === $sort ) {
	$args['meta_key'] = 'price';
	$args['orderby']  = 'meta_value_num';
	$args['order']    = 'ASC';
} elseif ( 'price_desc' === $sort ) {
	$args['meta_key'] = 'price';
	$args['orderby']  = 'meta_value_num';
	$args['order']    = 'DESC';
} else {
	$args['orderby'] = 'date';
	$args['order']   = 'DESC';
}

$listings = new WP_Query( $args );

get_header();
?>

<section class="page-head">
	<div class="container">
		<div class="page-head__inner">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Toronto · GTA', 'ekatkova' ); ?></span>
				<h1 class="section-title"><?php esc_html_e( 'Current ', 'ekatkova' ); ?><em><?php esc_html_e( 'listings', 'ekatkova' ); ?></em>.</h1>
			</div>
			<p class="page-head__count">
				<b><?php echo esc_html( (string) $listings->found_posts ); ?></b>
				<?php
				printf(
					esc_html( _n( 'property', 'properties', $listings->found_posts, 'ekatkova' ) )
				);
				?>
			</p>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/listing/filter-bar' ); ?>

<section class="results">
	<div class="container">
		<?php if ( $listings->have_posts() ) : ?>
			<div class="results-grid">
				<?php
				while ( $listings->have_posts() ) :
					$listings->the_post();
					ekatkova_render_listing_card( get_the_ID() );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php ekatkova_pagination( $listings ); ?>
		<?php else : ?>
			<p class="section-sub"><?php esc_html_e( 'No listings match your filters. Try adjusting your search.', 'ekatkova' ); ?></p>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'listing' ) ); ?>" class="btn btn--secondary" style="margin-top:24px;display:inline-block;">
				<?php esc_html_e( 'Clear filters', 'ekatkova' ); ?>
			</a>
		<?php endif; ?>
	</div>
</section>

<?php
$cta_title = ekatkova_option( 'listings_cta_title', 'Not finding what you need?' );
$cta_btn   = ekatkova_option( 'listings_cta_button', 'Tell us what you are looking for' );
$cta_url   = ekatkova_option( 'contact_page', home_url( '/contact/' ) );
?>
<aside class="site-cta-strip">
	<div class="site-cta-strip__inner">
		<div>
			<span class="site-cta-strip__eyebrow"><?php esc_html_e( 'Personal search', 'ekatkova' ); ?></span>
			<p class="site-cta-strip__title"><?php echo wp_kses( $cta_title, ekatkova_title_kses() ); ?></p>
		</div>
		<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--primary"><?php echo esc_html( $cta_btn ); ?></a>
	</div>
</aside>

<?php
get_footer();
