<?php
/**
 * Page not found.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content" class="wrap listing-layout">
	<div class="listing-layout__main">
		<header class="archive-lead">
			<p class="archive-lead__kicker">404</p>
			<h1><?php esc_html_e( 'Такой страницы нет', 'autosportua-theme' ); ?></h1>
			<p class="archive-lead__text"><?php esc_html_e( 'Адрес изменился или в нём ошибка. Найдите материал поиском или выберите рубрику.', 'autosportua-theme' ); ?></p>
		</header>
		<form class="search-panel" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label for="not-found-search"><?php esc_html_e( 'Поиск по новостям', 'autosportua-theme' ); ?></label>
			<input id="not-found-search" type="search" name="s">
			<button type="submit" class="button"><?php esc_html_e( 'Найти', 'autosportua-theme' ); ?></button>
		</form>
	</div>
	<?php get_template_part( 'template-parts/sidebar' ); ?>
</main>
<?php
get_footer();
