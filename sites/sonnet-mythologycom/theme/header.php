<?php
/**
 * Site header: logo, menu with rubric dots, search, meander rule.
 *
 * @package sonnet-mythology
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
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'sonnet-mythology' ); ?></a>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="site-header__row wrap">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php echo sonnet_mythology_mark_svg( 34, 'mark logo__mark' ); // Static markup. ?>
			<span class="logo__name"><?php echo sonnet_mythology_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></span>
		</a>

		<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Main menu', 'sonnet-mythology' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 1,
					'fallback_cb'    => 'sonnet_mythology_fallback_menu',
				)
			);
			?>
		</nav>

		<div class="site-header__actions">
			<button type="button" class="icon-btn" aria-label="<?php esc_attr_e( 'Search', 'sonnet-mythology' ); ?>" aria-expanded="false" aria-controls="site-search" data-toggle>
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true" focusable="false"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/></svg>
			</button>
			<button type="button" class="icon-btn icon-btn--menu" aria-label="<?php esc_attr_e( 'Menu', 'sonnet-mythology' ); ?>" aria-expanded="false" aria-controls="site-nav" data-toggle>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true" focusable="false"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
			</button>
		</div>
	</div>

	<div id="site-search" class="search-panel">
		<div class="wrap"><?php get_search_form(); ?></div>
	</div>

	<div class="meander" aria-hidden="true"></div>
</header>

<main id="content" class="site-main" tabindex="-1">
