<?php
/**
 * Site header: mark, primary navigation, and the search overlay.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e( 'К содержанию', 'autosportua-theme' ); ?></a>
<header class="site-header">
	<div class="site-header__stripe" aria-hidden="true"></div>
	<div class="site-header__bar">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="brand__name"><?php bloginfo( 'name' ); ?></span>
			<span class="brand__mark" aria-hidden="true">ПЛ</span>
		</a>
		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Основное меню', 'autosportua-theme' ); ?>">
			<?php autosportua_theme_primary_nav(); ?>
		</nav>
		<div class="site-header__tools">
			<button type="button" class="icon-button" data-search-open aria-label="<?php esc_attr_e( 'Открыть поиск', 'autosportua-theme' ); ?>">
				<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2">
					<circle cx="11" cy="11" r="7"></circle>
					<path d="M20 20l-3.5-3.5"></path>
				</svg>
			</button>
			<button type="button" class="icon-button menu-toggle" data-menu-toggle aria-expanded="false" aria-controls="mobile-nav" aria-label="<?php esc_attr_e( 'Открыть меню', 'autosportua-theme' ); ?>">
				<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M4 7h16M4 12h16M4 17h16"></path>
				</svg>
			</button>
		</div>
	</div>
	<nav id="mobile-nav" class="mobile-nav" data-mobile-nav aria-label="<?php esc_attr_e( 'Мобильное меню', 'autosportua-theme' ); ?>">
		<?php autosportua_theme_primary_nav(); ?>
	</nav>
</header>
<div class="search-overlay" data-search-overlay>
	<form class="search-panel" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label for="site-search"><?php esc_html_e( 'Поиск по новостям', 'autosportua-theme' ); ?></label>
		<input id="site-search" type="search" name="s" placeholder="<?php esc_attr_e( 'Трасса, пилот, рубрика', 'autosportua-theme' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
		<button type="submit" class="button"><?php esc_html_e( 'Найти', 'autosportua-theme' ); ?></button>
		<button type="button" class="button button--ghost" data-search-close><?php esc_html_e( 'Закрыть', 'autosportua-theme' ); ?></button>
	</form>
</div>
