<?php
/**
 * Site footer: brand, footer menu, feed and contacts from the Customizer.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<a class="brand brand--footer" href="<?php echo esc_url( sonnet_cookingua_home_url() ); ?>" rel="home">
			<span class="brand__name"><?php echo sonnet_cookingua_brand(); // Escaped inside. ?></span>
		</a>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Про сайт', 'sonnet-cookingua' ); ?>">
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

		<ul class="site-footer__list">
			<li><a href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS-стрічка', 'sonnet-cookingua' ); ?></a></li>
			<?php echo sonnet_cookingua_contact_items(); // Escaped in sonnet_cookingua_contact_items(). ?>
		</ul>

		<p class="site-footer__copy">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo sonnet_cookingua_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
