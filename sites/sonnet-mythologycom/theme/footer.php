<?php
/**
 * Site footer: logo and blurb, rubrics, footer menu, feed and contacts from the Customizer.
 *
 * @package sonnet-mythology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_mythology_sections = sonnet_mythology_sections_list();
?>
</main>

<footer class="site-footer">
	<div class="meander meander--gold" aria-hidden="true"></div>
	<div class="wrap site-footer__grid">
		<div class="site-footer__brand">
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php echo sonnet_mythology_mark_svg( 30, 'mark logo__mark' ); // Static markup. ?>
				<span class="logo__name"><?php echo sonnet_mythology_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></span>
			</a>
			<?php if ( '' !== trim( (string) get_bloginfo( 'description' ) ) ) : ?>
				<p><?php echo sonnet_mythology_safe_title( get_bloginfo( 'description' ) ); // Escaped inside. ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $sonnet_mythology_sections ) : ?>
			<nav class="site-footer__col" aria-label="<?php esc_attr_e( 'Rubrics', 'sonnet-mythology' ); ?>">
				<p class="site-footer__label"><?php esc_html_e( 'Read', 'sonnet-mythology' ); ?></p>
				<ul>
					<?php foreach ( $sonnet_mythology_sections as $sonnet_mythology_term ) : ?>
						<li><a href="<?php echo esc_url( get_category_link( $sonnet_mythology_term ) ); ?>"><?php echo sonnet_mythology_safe_title( $sonnet_mythology_term->name ); // Escaped inside. ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="site-footer__col" aria-label="<?php esc_attr_e( 'About the site', 'sonnet-mythology' ); ?>">
				<p class="site-footer__label"><?php esc_html_e( 'Site', 'sonnet-mythology' ); ?></p>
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
			<p class="site-footer__label"><?php esc_html_e( 'Follow', 'sonnet-mythology' ); ?></p>
			<ul>
				<li><a href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS feed', 'sonnet-mythology' ); ?></a></li>
				<?php echo sonnet_mythology_contact_items(); // Escaped in sonnet_mythology_contact_items(). ?>
			</ul>
		</div>
	</div>

	<div class="wrap site-footer__legal">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo sonnet_mythology_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
