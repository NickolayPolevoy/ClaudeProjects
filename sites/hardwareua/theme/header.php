<?php
/**
 * Шапка сайту.
 *
 * @package hardwareua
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
<a class="skip-link" href="#content"><?php esc_html_e( 'Перейти до вмісту', 'hardwareua' ); ?></a>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="wrap site-header__bar">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' — ' . __( 'на головну', 'hardwareua' ) ); ?>">
			<?php echo hardwareua_chip_svg( 30, 'chip-mark logo__mark' ); // Статична розмітка. ?>
			<span class="logo__name" aria-hidden="true"><?php echo hardwareua_logo_markup(); // Екрановано всередині. ?></span>
		</a>

		<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Основне меню', 'hardwareua' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 2,
					'walker'         => new Hardwareua_Nav_Walker(),
					'fallback_cb'    => 'hardwareua_fallback_menu',
				)
			);
			?>
		</nav>

		<div class="site-header__actions">
			<button type="button" class="icon-btn" aria-label="<?php esc_attr_e( 'Пошук', 'hardwareua' ); ?>" aria-expanded="false" aria-controls="site-search" data-toggle="site-search">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
			</button>
			<button type="button" class="icon-btn icon-btn--menu" aria-label="<?php esc_attr_e( 'Меню', 'hardwareua' ); ?>" aria-expanded="false" aria-controls="site-nav" data-toggle="site-nav">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
			</button>
		</div>
	</div>

	<div id="site-search" class="search-panel">
		<div class="wrap">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<main id="content" class="site-main" tabindex="-1">
