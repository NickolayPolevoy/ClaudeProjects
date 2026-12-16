<?php
/**
 * Four-column footer. Contacts come from the Customizer.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$autosportua_pages = array(
	'redaktsiya' => __( 'Редакция', 'autosportua-theme' ),
	'kontakty'   => __( 'Контакты', 'autosportua-theme' ),
	'pravila'    => __( 'Правила', 'autosportua-theme' ),
);
?>
<footer class="site-footer">
	<div class="wrap site-footer__grid">
		<div>
			<a class="brand brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="brand__mark" aria-hidden="true">ПЛ</span>
				<span class="brand__name"><?php bloginfo( 'name' ); ?></span>
			</a>
			<p class="site-footer__lead"><?php bloginfo( 'description' ); ?></p>
			<?php echo autosportua_theme_contacts(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
		</div>
		<div>
			<h2><?php esc_html_e( 'Разделы', 'autosportua-theme' ); ?></h2>
			<ul class="footer-links">
				<?php foreach ( autosportua_theme_category_slugs() as $autosportua_slug ) : ?>
					<?php $autosportua_term = get_category_by_slug( $autosportua_slug ); ?>
					<?php if ( ! $autosportua_term ) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( get_category_link( $autosportua_term ) ); ?>"><?php echo esc_html( $autosportua_term->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div>
			<h2><?php esc_html_e( 'О редакции', 'autosportua-theme' ); ?></h2>
			<ul class="footer-links">
				<?php foreach ( $autosportua_pages as $autosportua_slug => $autosportua_label ) : ?>
					<?php $autosportua_page = get_page_by_path( $autosportua_slug ); ?>
					<?php if ( ! $autosportua_page ) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( get_permalink( $autosportua_page ) ); ?>"><?php echo esc_html( $autosportua_label ); ?></a></li>
				<?php endforeach; ?>
				<?php if ( get_privacy_policy_url() ) : ?>
					<li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Конфиденциальность', 'autosportua-theme' ); ?></a></li>
				<?php endif; ?>
			</ul>
		</div>
		<div>
			<h2><?php esc_html_e( 'Информация', 'autosportua-theme' ); ?></h2>
			<p><?php esc_html_e( 'Гонки, команды и пилоты в материалах «Пит-лейн» вымышлены.', 'autosportua-theme' ); ?></p>
		</div>
	</div>
	<p class="site-footer__legal">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Новости автоспорта.', 'autosportua-theme' ); ?></p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
