<?php
/**
 * Site header: centred name over a needle line, the menu row under it.
 *
 * @package sonnet-tattooua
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
<a class="skip-link" href="#content"><?php esc_html_e( 'К содержимому', 'sonnet-tattooua' ); ?></a>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="wrap site-header__row">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<span class="logo__name"><?php echo sonnet_tattooua_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></span>
			<svg class="logo__needle" viewBox="0 0 300 16" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M2 8h200" stroke-dasharray="1 8"/><path d="M208 8h56M264 4v8l32-4Z" fill="currentColor"/></svg>
		</a>

		<div class="site-header__actions">
			<button type="button" class="pill pill--search" aria-expanded="false" aria-controls="site-search" data-toggle><?php esc_html_e( 'Поиск', 'sonnet-tattooua' ); ?></button>
			<button type="button" class="pill pill--menu" aria-expanded="false" aria-controls="site-nav" data-toggle><?php esc_html_e( 'Меню', 'sonnet-tattooua' ); ?></button>
		</div>

		<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Главное меню', 'sonnet-tattooua' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 1,
					'fallback_cb'    => 'sonnet_tattooua_fallback_menu',
				)
			);
			?>
		</nav>
	</div>

	<div id="site-search" class="search-panel">
		<div class="wrap"><?php get_search_form(); ?></div>
	</div>
</header>

<main id="content" class="site-main" tabindex="-1">
