<?php
/**
 * Шапка сайта.
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="skip-link" href="#content"><?php esc_html_e( 'Перейти к содержимому', 'gamedevua' ); ?></a>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="wrap site-header__bar">
		<?php
		$gamedevua_brand_tag = is_front_page() ? 'h1' : 'p';
		printf(
			'<%1$s class="brand"><a href="%2$s" rel="home"><span class="brand__name">%3$s</span><span class="brand__caret" aria-hidden="true">_</span></a></%1$s>',
			tag_escape( $gamedevua_brand_tag ),
			esc_url( home_url( '/' ) ),
			gamedevua_safe_title( get_bloginfo( 'name' ) ) // Уже экранировано внутри.
		);
		?>

		<?php if ( get_bloginfo( 'description' ) ) : ?>
			<p class="site-header__tagline"><?php bloginfo( 'description' ); ?></p>
		<?php endif; ?>

		<div class="site-header__actions">
			<button type="button" class="toggle toggle--search" aria-label="<?php esc_attr_e( 'Поиск', 'gamedevua' ); ?>" aria-expanded="false" aria-controls="site-search" data-toggle="site-search">
				<span class="toggle__icon toggle__icon--search" aria-hidden="true"></span>
				<span class="toggle__text"><?php esc_html_e( 'Поиск', 'gamedevua' ); ?></span>
			</button>
			<button type="button" class="toggle toggle--menu" aria-label="<?php esc_attr_e( 'Меню', 'gamedevua' ); ?>" aria-expanded="false" aria-controls="site-nav" data-toggle="site-nav">
				<span class="toggle__icon toggle__icon--menu" aria-hidden="true"></span>
				<span class="toggle__text"><?php esc_html_e( 'Меню', 'gamedevua' ); ?></span>
			</button>
		</div>
	</div>

	<nav id="site-nav" class="site-nav panel" aria-label="<?php esc_attr_e( 'Основное меню', 'gamedevua' ); ?>">
		<div class="wrap">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'site-nav__list',
					'depth'          => 1,
					'fallback_cb'    => 'gamedevua_fallback_menu',
				)
			);
			?>
		</div>
	</nav>

	<div id="site-search" class="search-panel panel">
		<div class="wrap">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<main id="content" class="site-main" tabindex="-1">
