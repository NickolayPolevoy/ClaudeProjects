<?php
/**
 * Site footer: name, description, footer menu, feed and contacts from the Customizer.
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_tattooua_description = trim( (string) get_bloginfo( 'description' ) );
?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<div class="site-footer__top">
			<div>
				<a class="site-footer__name" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo sonnet_tattooua_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></a>
				<?php if ( '' !== $sonnet_tattooua_description ) : ?>
					<p><?php echo sonnet_tattooua_safe_title( $sonnet_tattooua_description ); // Escaped inside. ?></p>
				<?php endif; ?>
			</div>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'О сайте', 'sonnet-tattooua' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'site-footer__list',
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php endif; ?>
		</div>

		<div class="site-footer__bottom">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo sonnet_tattooua_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></p>
			<ul class="site-footer__list">
				<li><a href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS-лента', 'sonnet-tattooua' ); ?></a></li>
				<?php echo sonnet_tattooua_contact_items(); // Escaped in sonnet_tattooua_contact_items(). ?>
			</ul>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
