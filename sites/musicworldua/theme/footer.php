<?php
/**
 * Подвал сайта.
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$musicworldua_contacts = musicworldua_contacts();
?>
</main>

<footer class="site-footer">
	<?php musicworldua_wave(); ?>
	<div class="wrap site-footer__grid">
		<div class="site-footer__about">
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<span class="eq" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></span>
				<span class="logo__name"><?php echo musicworldua_logo_markup(); // Экранировано внутри. ?></span>
			</a>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				<p class="site-footer__desc"><?php bloginfo( 'description' ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Ссылки в подвале', 'musicworldua' ); ?>">
				<h2 class="footer-title"><?php esc_html_e( 'Проект', 'musicworldua' ); ?></h2>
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

		<?php if ( '' !== $musicworldua_contacts ) : ?>
			<div class="site-footer__contacts">
				<h2 class="footer-title"><?php esc_html_e( 'Мы на связи', 'musicworldua' ); ?></h2>
				<?php echo $musicworldua_contacts; // Экранировано в musicworldua_contacts(). ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="wrap site-footer__legal">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo musicworldua_safe_title( get_bloginfo( 'name' ) ); // Уже экранировано. ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
