<?php
/**
 * Listings archive filter bar.
 *
 * @package ekatkova
 */

$type          = isset( $_GET['type'] ) ? sanitize_text_field( wp_unslash( $_GET['type'] ) ) : '';
$neighbourhood = isset( $_GET['neighbourhood'] ) ? sanitize_text_field( wp_unslash( $_GET['neighbourhood'] ) ) : '';
$beds          = isset( $_GET['beds'] ) ? absint( $_GET['beds'] ) : 0;
$min_price     = isset( $_GET['min_price'] ) ? absint( $_GET['min_price'] ) : 0;
$max_price     = isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : 0;
$search        = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
$sort          = isset( $_GET['sort'] ) ? sanitize_text_field( wp_unslash( $_GET['sort'] ) ) : 'newest';

$types  = get_terms( array( 'taxonomy' => 'listing-type', 'hide_empty' => true ) );
$neighs = get_terms( array( 'taxonomy' => 'neighbourhood', 'hide_empty' => true ) );

$active_filters = array();
if ( $type ) {
	$active_filters[] = array( 'key' => 'type', 'label' => $type );
}
if ( $neighbourhood ) {
	$active_filters[] = array( 'key' => 'neighbourhood', 'label' => $neighbourhood );
}
if ( $beds ) {
	$active_filters[] = array( 'key' => 'beds', 'label' => $beds . '+ beds' );
}
if ( $min_price || $max_price ) {
	$active_filters[] = array(
		'key'   => 'price',
		'label' => '$' . number_format( $min_price ) . ' – $' . number_format( $max_price ?: 999999999 ),
	);
}
if ( $search ) {
	$active_filters[] = array( 'key' => 's', 'label' => '"' . $search . '"' );
}
?>

<form class="filters" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'listing' ) ); ?>" role="search" aria-label="<?php esc_attr_e( 'Filter listings', 'ekatkova' ); ?>">
	<div class="filters__inner">
		<div class="filter">
			<label class="filter__label" for="filter-type"><?php esc_html_e( 'Type', 'ekatkova' ); ?></label>
			<select class="filter__control" id="filter-type" name="type">
				<option value=""><?php esc_html_e( 'All types', 'ekatkova' ); ?></option>
				<?php if ( $types && ! is_wp_error( $types ) ) : ?>
					<?php foreach ( $types as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $type, $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</div>

		<div class="filter">
			<label class="filter__label" for="filter-neighbourhood"><?php esc_html_e( 'Neighbourhood', 'ekatkova' ); ?></label>
			<select class="filter__control" id="filter-neighbourhood" name="neighbourhood">
				<option value=""><?php esc_html_e( 'All areas', 'ekatkova' ); ?></option>
				<?php if ( $neighs && ! is_wp_error( $neighs ) ) : ?>
					<?php foreach ( $neighs as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $neighbourhood, $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</div>

		<div class="filter">
			<label class="filter__label" for="filter-beds"><?php esc_html_e( 'Beds', 'ekatkova' ); ?></label>
			<select class="filter__control" id="filter-beds" name="beds">
				<option value=""><?php esc_html_e( 'Any', 'ekatkova' ); ?></option>
				<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
					<option value="<?php echo esc_attr( (string) $i ); ?>" <?php selected( $beds, $i ); ?>><?php echo esc_html( (string) $i ); ?>+</option>
				<?php endfor; ?>
			</select>
		</div>

		<div class="filter">
			<label class="filter__label" for="filter-min-price"><?php esc_html_e( 'Min price', 'ekatkova' ); ?></label>
			<input class="filter__control" id="filter-min-price" type="number" name="min_price" value="<?php echo esc_attr( $min_price ?: '' ); ?>" placeholder="0" min="0" step="50000">
		</div>

		<div class="filter">
			<label class="filter__label" for="filter-max-price"><?php esc_html_e( 'Max price', 'ekatkova' ); ?></label>
			<input class="filter__control" id="filter-max-price" type="number" name="max_price" value="<?php echo esc_attr( $max_price ?: '' ); ?>" placeholder="Any" min="0" step="50000">
		</div>

		<div class="filter filter--search">
			<label class="filter__label" for="filter-search"><?php esc_html_e( 'Search', 'ekatkova' ); ?></label>
			<input class="filter__control" id="filter-search" type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Address, MLS#…', 'ekatkova' ); ?>">
		</div>

		<div class="filters__spacer"></div>

		<div class="filters__sort filter">
			<label class="filter__label" for="filter-sort"><?php esc_html_e( 'Sort', 'ekatkova' ); ?></label>
			<select class="filter__control" id="filter-sort" name="sort">
				<option value="newest" <?php selected( $sort, 'newest' ); ?>><?php esc_html_e( 'Newest', 'ekatkova' ); ?></option>
				<option value="price_asc" <?php selected( $sort, 'price_asc' ); ?>><?php esc_html_e( 'Price ↑', 'ekatkova' ); ?></option>
				<option value="price_desc" <?php selected( $sort, 'price_desc' ); ?>><?php esc_html_e( 'Price ↓', 'ekatkova' ); ?></option>
			</select>
		</div>

		<a class="filters__reset" href="<?php echo esc_url( get_post_type_archive_link( 'listing' ) ); ?>"><?php esc_html_e( 'Clear all', 'ekatkova' ); ?></a>
	</div>
</form>

<?php if ( $active_filters ) : ?>
<div class="active-filters">
	<?php foreach ( $active_filters as $filter ) : ?>
		<span class="chip">
			<?php echo esc_html( $filter['label'] ); ?>
			<button type="button" data-remove-filter="<?php echo esc_attr( $filter['key'] ); ?>" aria-label="<?php esc_attr_e( 'Remove filter', 'ekatkova' ); ?>">&times;</button>
		</span>
	<?php endforeach; ?>
</div>
<?php endif; ?>
