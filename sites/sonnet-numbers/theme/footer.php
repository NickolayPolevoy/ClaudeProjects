<?php
/**
 * Site footer: logo, sections, footer menu, feed and contacts from the Customizer.
 *
 * @package sonnet-numbers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_numbers_sections = sonnet_numbers_sections_list();
?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<div class="site-footer__top">
			<a class="logo logo--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<span class="logo__mark" aria-hidden="true">&#8470;</span>
				<span class="logo__name"><?php echo sonnet_numbers_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></span>
			</a>

			<?php if ( $sonnet_numbers_sections ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Рубрики', 'sonnet-numbers' ); ?>">
					<ul class="site-footer__list">
						<?php foreach ( $sonnet_numbers_sections as $sonnet_numbers_term ) : ?>
							<li><a href="<?php echo esc_url( get_category_link( $sonnet_numbers_term ) ); ?>"><?php echo sonnet_numbers_safe_title( $sonnet_numbers_term->name ); // Escaped inside. ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
		</div>

		<div class="site-footer__bottom">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo sonnet_numbers_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></p>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'О сайте', 'sonnet-numbers' ); ?>">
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
				<li><a href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS-лента', 'sonnet-numbers' ); ?></a></li>
				<?php echo sonnet_numbers_contact_items(); // Escaped in sonnet_numbers_contact_items(). ?>
			</ul>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
