<?php
/**
 * Single blog post.
 *
 * @package ekatkova
 */

get_header();

while ( have_posts() ) :
	the_post();
	$cats = get_the_category();
	$tags = get_the_tags();
	$url  = urlencode( get_permalink() );
	$title = urlencode( get_the_title() );
	?>

	<div class="breadcrumb container">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ekatkova' ); ?></a>
		<span class="sep">/</span>
		<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'Market Insights', 'ekatkova' ); ?></a>
		<span class="sep">/</span>
		<span class="current"><?php the_title(); ?></span>
	</div>

	<article <?php post_class( 'article' ); ?>>
		<header class="article__head container">
			<div class="article__meta">
				<?php if ( $cats ) : ?><span><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
				<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
				<span><?php printf( esc_html__( '%d min read', 'ekatkova' ), max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) ) ); ?></span>
			</div>
			<h1 class="article__title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="article__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="container">
				<div class="article__hero ph-image">
					<?php the_post_thumbnail( 'large', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="container">
			<div class="article__byline">
				<?php
				$agent_img = ekatkova_option( 'agent_photo' );
				if ( is_array( $agent_img ) && ! empty( $agent_img['url'] ) ) :
					?>
					<img class="article__byline-photo ph-image" src="<?php echo esc_url( $agent_img['sizes']['thumbnail'] ?? $agent_img['url'] ); ?>" alt="" width="48" height="48" style="object-fit:cover;">
				<?php else : ?>
					<div class="article__byline-photo ph-image"></div>
				<?php endif; ?>
				<div>
					<div class="article__byline-name"><?php echo esc_html( ekatkova_option( 'brand_name', 'Elina Katkova' ) ); ?></div>
					<div class="article__byline-role"><?php echo esc_html( ekatkova_option( 'brand_role', 'Broker' ) ); ?></div>
				</div>
			</div>
		</div>

		<div class="article__body">
			<?php the_content(); ?>
		</div>

		<footer class="article__foot container">
			<?php if ( $tags ) : ?>
				<div class="article__tags">
					<?php foreach ( $tags as $tag ) : ?>
						<a class="article__tag" href="<?php echo esc_url( get_tag_link( $tag ) ); ?>"><?php echo esc_html( $tag->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="article__share">
				<span class="article__share-label"><?php esc_html_e( 'Share', 'ekatkova' ); ?></span>
				<a href="mailto:?subject=<?php echo esc_attr( $title ); ?>&body=<?php echo esc_attr( $url ); ?>"><?php esc_html_e( 'Email', 'ekatkova' ); ?></a>
				<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_attr( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'LinkedIn', 'ekatkova' ); ?></a>
				<a href="#" data-copy-link="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Copy link', 'ekatkova' ); ?></a>
			</div>
		</footer>
	</article>

	<?php
	$related = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'ignore_sticky_posts' => true,
			'category__in'        => $cats ? array( $cats[0]->term_id ) : array(),
			'no_found_rows'       => true,
		)
	);
	if ( $related->have_posts() ) :
		?>
	<section class="related">
		<div class="container">
			<div class="section__head">
				<span class="eyebrow"><?php esc_html_e( 'Related', 'ekatkova' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'More ', 'ekatkova' ); ?><em><?php esc_html_e( 'insights', 'ekatkova' ); ?></em>.</h2>
			</div>
			<div class="blog-grid">
				<?php
				while ( $related->have_posts() ) :
					$related->the_post();
					ekatkova_render_blog_card( get_the_ID() );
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
