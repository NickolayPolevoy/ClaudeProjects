<?php
/**
 * Site footer: logo, sections, footer menu, feed and contacts from the Customizer.
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_wood_sections = sonnet_wood_sections_list();
?>
</main>

<footer class="site-footer">
	<div class="wrap site-footer__grid">
		<a class="logo logo--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php echo sonnet_wood_rings_svg( 36, 'rings logo__mark' ); // Static markup. ?>
			<span class="logo__name"><?php echo sonnet_wood_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></span>
		</a>

		<?php if ( $sonnet_wood_sections ) : ?>
			<nav class="site-footer__col" aria-label="<?php esc_attr_e( 'Sections', 'sonnet-wood' ); ?>">
				<p class="site-footer__label"><?php esc_html_e( 'Sections', 'sonnet-wood' ); ?></p>
				<ul>
					<?php foreach ( $sonnet_wood_sections as $sonnet_wood_term ) : ?>
						<li><a href="<?php echo esc_url( get_category_link( $sonnet_wood_term ) ); ?>"><?php echo sonnet_wood_safe_title( $sonnet_wood_term->name ); // Escaped inside. ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="site-footer__col" aria-label="<?php esc_attr_e( 'About the site', 'sonnet-wood' ); ?>">
				<p class="site-footer__label"><?php echo sonnet_wood_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></p>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<div class="site-footer__col">
			<p class="site-footer__label"><?php esc_html_e( 'Follow', 'sonnet-wood' ); ?></p>
			<ul>
				<li><a href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS feed', 'sonnet-wood' ); ?></a></li>
				<?php echo sonnet_wood_contact_items(); // Escaped in sonnet_wood_contact_items(). ?>
			</ul>
		</div>
	</div>

	<div class="wrap site-footer__legal">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo sonnet_wood_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
