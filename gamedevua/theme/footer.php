<?php
/**
 * Подвал сайта.
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gamedevua_contacts = gamedevua_contacts();
?>
</main>

<footer class="site-footer">
	<div class="wrap site-footer__grid">
		<div class="site-footer__about">
			<p class="brand brand--small"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><span class="brand__name"><?php echo gamedevua_safe_title( get_bloginfo( 'name' ) ); // Уже экранировано. ?></span><span class="brand__caret" aria-hidden="true">_</span></a></p>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				<p class="site-footer__desc"><?php bloginfo( 'description' ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Ссылки в подвале', 'gamedevua' ); ?>">
				<h2 class="footer-title"><?php esc_html_e( 'Редакция', 'gamedevua' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-menu',
						'depth'          => 1,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<?php if ( '' !== $gamedevua_contacts ) : ?>
			<div class="site-footer__contacts">
				<h2 class="footer-title"><?php esc_html_e( 'Связаться', 'gamedevua' ); ?></h2>
				<?php echo $gamedevua_contacts; // Экранировано в gamedevua_contacts(). ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="wrap site-footer__legal">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo gamedevua_safe_title( get_bloginfo( 'name' ) ); // Уже экранировано. ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
