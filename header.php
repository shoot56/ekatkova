<?php
/**
 * Site header.
 *
 * @package ekatkova
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" data-site-header>
	<div class="site-header__inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__brand" rel="home">
			<span class="site-header__brand-name"><?php echo esc_html( ekatkova_option( 'brand_name', 'Elina Katkova' ) ); ?></span>
			<span class="site-header__brand-role"><?php echo esc_html( ekatkova_option( 'brand_role', 'Broker' ) ); ?></span>
		</a>
		<nav class="site-header__nav" aria-label="<?php esc_attr_e( 'Primary', 'ekatkova' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'header-menu',
					'container'      => false,
					'menu_class'     => 'site-nav',
					'fallback_cb'    => 'ekatkova_header_nav_fallback',
					'walker'         => new Ekatkova_Header_Nav_Walker(),
				)
			);
			$contact_url = ekatkova_option( 'contact_page', '' );
			if ( ! $contact_url ) {
				$contact_page = get_page_by_path( 'contact' );
				$contact_url  = $contact_page ? get_permalink( $contact_page ) : home_url( '/contact/' );
			}
			?>
			<a href="<?php echo esc_url( $contact_url ); ?>" class="site-header__contact-pill"><?php esc_html_e( 'Contact', 'ekatkova' ); ?></a>
		</nav>
	</div>
</header>

<main id="main">
