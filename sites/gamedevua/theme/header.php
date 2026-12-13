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
		// На главной H1 — название вместе с описанием сайта: одно название ничего не говорит о теме.
		$gamedevua_is_front = is_front_page();
		$gamedevua_inner    = $gamedevua_is_front ? 'span' : 'p';
		if ( $gamedevua_is_front ) {
			echo '<h1 class="site-title">';
		}
		printf(
			'<%1$s class="brand"><a href="%2$s" rel="home"><span class="brand__name">%3$s</span><span class="brand__caret" aria-hidden="true">_</span></a></%1$s>',
			tag_escape( $gamedevua_inner ),
			esc_url( home_url( '/' ) ),
			gamedevua_safe_title( get_bloginfo( 'name' ) ) // Уже экранировано внутри.
		);
		if ( get_bloginfo( 'description' ) ) {
			echo "\n"; // Пробел между названием и описанием в тексте заголовка.
			printf(
				'<%1$s class="site-header__tagline">%2$s</%1$s>',
				tag_escape( $gamedevua_inner ),
				esc_html( get_bloginfo( 'description' ) )
			);
		}
		if ( $gamedevua_is_front ) {
			echo '</h1>';
		}
		?>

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
