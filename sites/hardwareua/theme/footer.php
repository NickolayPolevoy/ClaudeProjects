<?php
/**
 * Підвал сайту: «стежте за нами» (RSS і контакти з Customizer) + колонки посилань.
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hardwareua_contacts = hardwareua_contacts();
$hardwareua_rubrics  = hardwareua_rubrics();
?>
</main>

<footer class="site-footer">
	<div class="wrap site-footer__grid">
		<div class="site-footer__follow">
			<p class="site-footer__title"><?php esc_html_e( 'Хочете стежити за новими матеріалами?', 'hardwareua' ); ?></p>
			<a class="pill" href="<?php echo esc_url( get_feed_link() ); ?>">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M5 11a8 8 0 0 1 8 8M5 5a14 14 0 0 1 14 14"/><circle cx="6" cy="18" r="1.5" fill="currentColor"/></svg>
				<?php esc_html_e( 'Підписатися на RSS', 'hardwareua' ); ?>
			</a>
			<?php echo $hardwareua_contacts; // Екрановано в hardwareua_contacts(). ?>
		</div>

		<div class="site-footer__cols">
			<?php if ( $hardwareua_rubrics ) : ?>
				<nav class="site-footer__col" aria-label="<?php esc_attr_e( 'Рубрики', 'hardwareua' ); ?>">
					<p class="site-footer__label"><?php esc_html_e( 'Рубрики', 'hardwareua' ); ?></p>
					<ul class="footer-menu">
						<?php foreach ( $hardwareua_rubrics as $hardwareua_rubric ) : ?>
							<li><a href="<?php echo esc_url( get_category_link( $hardwareua_rubric ) ); ?>"><?php echo hardwareua_safe_title( $hardwareua_rubric->name ); // Екрановано всередині. ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="site-footer__col" aria-label="<?php esc_attr_e( 'Про проєкт', 'hardwareua' ); ?>">
					<p class="site-footer__label"><?php esc_html_e( 'Проєкт', 'hardwareua' ); ?></p>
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
		</div>
	</div>

	<div class="wrap site-footer__legal">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo hardwareua_safe_title( get_bloginfo( 'name' ) ); // Екрановано всередині. ?></p>
		<?php if ( get_bloginfo( 'description' ) ) : ?>
			<p><?php echo hardwareua_safe_title( get_bloginfo( 'description' ) ); // Екрановано всередині. ?></p>
		<?php endif; ?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
