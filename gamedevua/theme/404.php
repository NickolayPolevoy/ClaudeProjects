<?php
/**
 * Страница не найдена.
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap listing listing--404">
	<header class="listing__head">
		<p class="listing__kicker">404</p>
		<h1 class="listing__title"><?php esc_html_e( 'Такой страницы нет', 'gamedevua' ); ?></h1>
		<p class="listing__desc"><?php esc_html_e( 'Возможно, ссылка устарела или в адресе опечатка. Попробуйте поиск или вернитесь на главную.', 'gamedevua' ); ?></p>
	</header>
	<?php get_search_form(); ?>
	<p class="back-home"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '← На главную', 'gamedevua' ); ?></a></p>
</div>
<?php
get_footer();
