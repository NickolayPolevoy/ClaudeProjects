<?php
/**
 * Site footer: logo and tagline, rubrics, footer menu, feed and contacts from the Customizer.
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$scienceua_sections = scienceua_sections_list();
?>
</main>

<footer class="site-footer">
	<div class="wrap site-footer__grid">
		<div class="site-footer__brand">
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php echo scienceua_mark_svg( 30, 'mark logo__mark' ); // Static markup. ?>
				<span class="logo__name"><?php echo scienceua_logo_name(); // Escaped inside. ?></span>
			</a>
			<?php if ( '' !== trim( (string) get_bloginfo( 'description' ) ) ) : ?>
				<p><?php echo scienceua_safe_title( get_bloginfo( 'description' ) ); // Escaped inside. ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $scienceua_sections ) : ?>
			<nav class="site-footer__col" aria-label="<?php esc_attr_e( 'Рубрики', 'scienceua' ); ?>">
				<p class="site-footer__label"><?php esc_html_e( 'Читайте', 'scienceua' ); ?></p>
				<ul>
					<?php foreach ( $scienceua_sections as $scienceua_term ) : ?>
						<li><a href="<?php echo esc_url( get_category_link( $scienceua_term ) ); ?>"><?php echo scienceua_safe_title( $scienceua_term->name ); // Escaped inside. ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="site-footer__col" aria-label="<?php esc_attr_e( 'Про сайт', 'scienceua' ); ?>">
				<p class="site-footer__label"><?php esc_html_e( 'Сайт', 'scienceua' ); ?></p>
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
			<p class="site-footer__label"><?php esc_html_e( 'Слідкуйте', 'scienceua' ); ?></p>
			<ul>
				<li><a href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS-стрічка', 'scienceua' ); ?></a></li>
				<?php echo scienceua_contact_items(); // Escaped in scienceua_contact_items(). ?>
			</ul>
		</div>
	</div>

	<div class="wrap site-footer__legal">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo scienceua_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
