<?php
/**
 * Site footer.
 *
 * @package ekatkova
 */

$phone      = ekatkova_option( 'phone', '647.273.5450' );
$phone_href = 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
$email      = ekatkova_option( 'email', 'elina@elinakatkova.ca' );
$address    = ekatkova_option( 'office_address', "Royal LePage Signature Realty\n1280 Finch Ave W, Suite 312\nToronto, ON M3J 3K6" );
$copyright  = ekatkova_option( 'copyright_text', '© ' . gmdate( 'Y' ) . ' Elina Katkova · Royal LePage Signature Realty' );
$socials    = ekatkova_option( 'social_links', array() );
?>
</main>

<footer class="site-footer" role="contentinfo">
	<div class="site-footer__inner">
		<div>
			<div class="site-footer__brand"><?php echo esc_html( ekatkova_option( 'brand_name', 'Elina Katkova' ) ); ?></div>
			<div class="site-footer__brand-role"><?php echo esc_html( ekatkova_option( 'brand_role_long', 'Broker · Toronto · GTA' ) ); ?></div>
			<address class="site-footer__address"><?php echo nl2br( esc_html( $address ) ); ?></address>
		</div>
		<div>
			<div class="site-footer__col-title"><?php esc_html_e( 'Navigate', 'ekatkova' ); ?></div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-navigate',
					'container'      => false,
					'menu_class'     => 'site-footer__menu',
					'fallback_cb'    => function () {
						ekatkova_footer_nav_fallback( 'navigate' );
					},
					'walker'         => new Ekatkova_Footer_Nav_Walker(),
				)
			);
			?>
		</div>
		<div>
			<div class="site-footer__col-title"><?php esc_html_e( 'Discover', 'ekatkova' ); ?></div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-discover',
					'container'      => false,
					'menu_class'     => 'site-footer__menu',
					'fallback_cb'    => function () {
						ekatkova_footer_nav_fallback( 'discover' );
					},
					'walker'         => new Ekatkova_Footer_Nav_Walker(),
				)
			);
			?>
		</div>
		<div>
			<div class="site-footer__col-title"><?php esc_html_e( 'Contact', 'ekatkova' ); ?></div>
			<a href="<?php echo esc_url( $phone_href ); ?>" class="site-footer__phone"><?php echo esc_html( $phone ); ?></a>
			<a href="mailto:<?php echo esc_attr( $email ); ?>" class="site-footer__email"><?php echo esc_html( $email ); ?></a>
			<?php if ( is_array( $socials ) && $socials ) : ?>
			<ul class="site-footer__socials">
				<?php foreach ( $socials as $social ) : ?>
					<?php if ( ! empty( $social['label'] ) && ! empty( $social['url'] ) ) : ?>
					<li><a href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $social['label'] ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
		</div>
	</div>
	<div class="site-footer__legal">
		<span><?php echo esc_html( $copyright ); ?></span>
		<span class="site-footer__legal-links">
			<a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms', 'ekatkova' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'ekatkova' ); ?></a>
		</span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
