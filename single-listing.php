<?php
/**
 * Single listing template.
 *
 * @package ekatkova
 */

get_header();

while ( have_posts() ) :
	the_post();

	$status    = (string) get_field( 'listing_status' );
	$address   = (string) get_field( 'address' );
	$price     = ekatkova_listing_price( get_the_ID() );
	$mls       = (string) get_field( 'mls_number' );
	$location  = ekatkova_listing_location_label( get_the_ID() );
	$beds      = get_field( 'beds' );
	$baths     = get_field( 'baths' );
	$sqft      = get_field( 'sqft' );
	$year      = get_field( 'year_built' );
	$parking   = (string) get_field( 'parking' );
	$maint     = (string) get_field( 'maintenance' );
	$gallery   = get_field( 'gallery' );
	$features  = get_field( 'features' );
	$details   = get_field( 'details_table' );
	$map       = get_field( 'map_location' );
	$phone     = ekatkova_option( 'phone', '647.273.5450' );
	$phone_href = 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
	$email     = ekatkova_option( 'email', 'elina@elinakatkova.ca' );
	$agent_img = ekatkova_option( 'agent_photo' );
	$cf7       = ekatkova_get_cf7_shortcode( 'cf7_form_inquiry' );

	$neigh_terms = get_the_terms( get_the_ID(), 'neighbourhood' );
	$neigh_id    = ( $neigh_terms && ! is_wp_error( $neigh_terms ) ) ? $neigh_terms[0]->term_id : 0;
	?>

	<div class="breadcrumb container">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ekatkova' ); ?></a>
		<span class="sep">/</span>
		<a href="<?php echo esc_url( get_post_type_archive_link( 'listing' ) ); ?>"><?php esc_html_e( 'Listings', 'ekatkova' ); ?></a>
		<span class="sep">/</span>
		<span class="current"><?php echo esc_html( $address ?: get_the_title() ); ?></span>
	</div>

	<section class="listing-single">
		<div class="container">
			<?php if ( $gallery && is_array( $gallery ) ) : ?>
				<div class="gallery">
					<div class="gallery__main ph-image">
						<img src="<?php echo esc_url( $gallery[0]['url'] ); ?>" alt="<?php echo esc_attr( $gallery[0]['alt'] ?: get_the_title() ); ?>" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
					</div>
					<?php if ( count( $gallery ) > 1 ) : ?>
					<div class="gallery__side">
						<?php for ( $i = 1; $i <= min( 2, count( $gallery ) - 1 ); $i++ ) : ?>
							<div class="gallery__thumb ph-image">
								<img src="<?php echo esc_url( $gallery[ $i ]['sizes']['medium_large'] ?? $gallery[ $i ]['url'] ); ?>" alt="" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
								<?php if ( $i === 2 && count( $gallery ) > 3 ) : ?>
									<a href="#" class="gallery__more"><?php printf( esc_html__( 'View all %d photos', 'ekatkova' ), count( $gallery ) ); ?></a>
								<?php endif; ?>
							</div>
						<?php endfor; ?>
					</div>
					<?php endif; ?>
				</div>
			<?php elseif ( has_post_thumbnail() ) : ?>
				<div class="gallery">
					<div class="gallery__main ph-image">
						<?php the_post_thumbnail( 'listing-gallery', array( 'style' => 'width:100%;height:100%;object-fit:cover;position:absolute;inset:0;' ) ); ?>
					</div>
				</div>
			<?php endif; ?>

			<div class="listing-head">
				<div>
					<?php if ( $status ) : ?>
						<span class="listing-head__status"><?php echo esc_html( $status ); ?></span>
					<?php endif; ?>
					<?php if ( $location || $mls ) : ?>
						<div class="listing-head__neigh">
							<?php echo esc_html( trim( $location . ( $mls ? ' · MLS# ' . $mls : '' ) ) ); ?>
						</div>
					<?php endif; ?>
					<h1 class="listing-head__title"><?php echo esc_html( $address ?: get_the_title() ); ?></h1>
				</div>
				<?php if ( $price ) : ?>
					<div class="listing-head__price"><?php echo esc_html( $price ); ?></div>
				<?php endif; ?>
			</div>

			<div class="spec-strip">
				<?php if ( $beds ) : ?>
					<div class="spec"><span class="spec__v"><?php echo esc_html( (string) $beds ); ?></span><span class="spec__k"><?php esc_html_e( 'Bedrooms', 'ekatkova' ); ?></span></div>
				<?php endif; ?>
				<?php if ( $baths ) : ?>
					<div class="spec"><span class="spec__v"><?php echo esc_html( (string) $baths ); ?></span><span class="spec__k"><?php esc_html_e( 'Bathrooms', 'ekatkova' ); ?></span></div>
				<?php endif; ?>
				<?php if ( $sqft ) : ?>
					<div class="spec"><span class="spec__v"><?php echo esc_html( number_format( (int) $sqft ) ); ?></span><span class="spec__k"><?php esc_html_e( 'Sq Ft', 'ekatkova' ); ?></span></div>
				<?php endif; ?>
				<?php if ( $year ) : ?>
					<div class="spec"><span class="spec__v"><?php echo esc_html( (string) $year ); ?></span><span class="spec__k"><?php esc_html_e( 'Built', 'ekatkova' ); ?></span></div>
				<?php endif; ?>
				<?php if ( $parking ) : ?>
					<div class="spec"><span class="spec__v"><?php echo esc_html( $parking ); ?></span><span class="spec__k"><?php esc_html_e( 'Parking', 'ekatkova' ); ?></span></div>
				<?php endif; ?>
				<?php if ( $maint ) : ?>
					<div class="spec"><span class="spec__v"><?php echo esc_html( $maint ); ?></span><span class="spec__k"><?php esc_html_e( 'Maintenance', 'ekatkova' ); ?></span></div>
				<?php endif; ?>
			</div>

			<div class="listing-body">
				<div class="listing-body__main">
					<?php if ( get_the_content() ) : ?>
					<div class="listing-section">
						<h2 class="listing-section__title"><?php esc_html_e( 'About this property', 'ekatkova' ); ?></h2>
						<div class="listing-prose"><?php the_content(); ?></div>
					</div>
					<?php endif; ?>

					<?php if ( $features && is_array( $features ) ) : ?>
					<div class="listing-section">
						<h2 class="listing-section__title"><?php esc_html_e( 'Features', 'ekatkova' ); ?></h2>
						<ul class="features">
							<?php foreach ( $features as $row ) : ?>
								<?php if ( ! empty( $row['feature'] ) ) : ?>
									<li><?php echo esc_html( $row['feature'] ); ?></li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					</div>
					<?php endif; ?>

					<?php if ( $details && is_array( $details ) ) : ?>
					<div class="listing-section">
						<h2 class="listing-section__title"><?php esc_html_e( 'Details', 'ekatkova' ); ?></h2>
						<table class="details-table">
							<?php foreach ( $details as $row ) : ?>
								<?php if ( ! empty( $row['label'] ) ) : ?>
								<tr>
									<th><?php echo esc_html( $row['label'] ); ?></th>
									<td><?php echo esc_html( $row['value'] ?? '' ); ?></td>
								</tr>
								<?php endif; ?>
							<?php endforeach; ?>
						</table>
					</div>
					<?php endif; ?>

					<?php if ( $map && ! empty( $map['lat'] ) ) : ?>
					<div class="listing-section">
						<h2 class="listing-section__title"><?php esc_html_e( 'Location', 'ekatkova' ); ?></h2>
						<div class="listing-map ph-image">
							<iframe
								title="<?php esc_attr_e( 'Map', 'ekatkova' ); ?>"
								src="<?php echo esc_url( 'https://maps.google.com/maps?q=' . rawurlencode( $map['address'] ?? $address ) . '&output=embed' ); ?>"
								style="border:0;width:100%;height:100%;position:absolute;inset:0;"
								loading="lazy"
								referrerpolicy="no-referrer-when-downgrade"></iframe>
						</div>
					</div>
					<?php endif; ?>
				</div>

				<aside class="listing-aside">
					<div class="agent-card">
						<div class="agent-card__top">
							<?php if ( is_array( $agent_img ) && ! empty( $agent_img['url'] ) ) : ?>
								<img class="agent-card__photo ph-image" src="<?php echo esc_url( $agent_img['sizes']['thumbnail'] ?? $agent_img['url'] ); ?>" alt="<?php echo esc_attr( ekatkova_option( 'brand_name', 'Elina Katkova' ) ); ?>" width="64" height="64" style="object-fit:cover;">
							<?php else : ?>
								<div class="agent-card__photo ph-image"></div>
							<?php endif; ?>
							<div>
								<div class="agent-card__name"><?php echo esc_html( ekatkova_option( 'brand_name', 'Elina Katkova' ) ); ?></div>
								<div class="agent-card__role"><?php echo esc_html( ekatkova_option( 'brand_role', 'Broker' ) ); ?></div>
							</div>
						</div>
						<a href="<?php echo esc_url( $phone_href ); ?>" class="agent-card__phone"><?php echo esc_html( $phone ); ?></a>
						<a href="mailto:<?php echo esc_attr( $email ); ?>" class="agent-card__email"><?php echo esc_html( $email ); ?></a>

						<?php if ( $cf7 ) : ?>
							<div class="inquiry contact__form-wrap">
								<?php echo do_shortcode( $cf7 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
						<?php else : ?>
							<form class="inquiry" action="<?php echo esc_url( $phone_href ); ?>">
								<p class="section-sub"><?php esc_html_e( 'Configure CF7 inquiry form in Site Settings.', 'ekatkova' ); ?></p>
								<button type="submit" class="btn btn--primary inquiry__submit"><?php esc_html_e( 'Book a showing', 'ekatkova' ); ?></button>
							</form>
						<?php endif; ?>
					</div>
				</aside>
			</div>
		</div>
	</section>

	<?php
	$similar_args = array(
		'post_type'      => 'listing',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( get_the_ID() ),
		'no_found_rows'  => true,
	);
	if ( $neigh_id ) {
		$similar_args['tax_query'] = array(
			array(
				'taxonomy' => 'neighbourhood',
				'field'    => 'term_id',
				'terms'    => $neigh_id,
			),
		);
	}
	$similar = new WP_Query( $similar_args );
	if ( $similar->have_posts() ) :
		?>
	<section class="similar">
		<div class="container">
			<div class="section__head">
				<span class="eyebrow"><?php esc_html_e( 'Similar listings', 'ekatkova' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'You may also ', 'ekatkova' ); ?><em><?php esc_html_e( 'like', 'ekatkova' ); ?></em>.</h2>
			</div>
			<div class="results-grid">
				<?php
				while ( $similar->have_posts() ) :
					$similar->the_post();
					ekatkova_render_listing_card( get_the_ID() );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
		<?php
	endif;
endwhile;

get_footer();
