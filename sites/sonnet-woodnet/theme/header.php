<?php
/**
 * Site header.
 *
 * @package sonnet-wood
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
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'sonnet-wood' ); ?></a>
<?php wp_body_open(); ?>

<header class="site-header wrap">
	<div class="site-header__top">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php echo sonnet_wood_rings_svg( 52, 'rings logo__mark' ); // Static markup. ?>
			<span class="logo__name"><?php echo sonnet_wood_safe_title( get_bloginfo( 'name' ) ); // Escaped inside. ?></span>
		</a>

		<div class="site-header__actions">
			<button type="button" class="icon-btn" aria-label="<?php esc_attr_e( 'Search', 'sonnet-wood' ); ?>" aria-expanded="false" aria-controls="site-search" data-toggle>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.600" aria-hidden="true" focusable="false"><circle cx="10.500" cy="10.500" r="6.500"/><path d="m15.500 15.500 5 5"/></svg>
			</button>
			<button type="button" class="icon-btn icon-btn--menu" aria-label="<?php esc_attr_e( 'Menu', 'sonnet-wood' ); ?>" aria-expanded="false" aria-controls="site-nav" data-toggle>
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.600" aria-hidden="true" focusable="false"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
			</button>
		</div>
	</div>

	<div id="site-search" class="search-panel">
		<?php get_search_form(); ?>
	</div>

	<div class="bar">
		<nav id="site-nav" class="bar__nav" aria-label="<?php esc_attr_e( 'Main menu', 'sonnet-wood' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 1,
					'fallback_cb'    => 'sonnet_wood_fallback_menu',
				)
			);
			?>
		</nav>
	</div>
</header>

<main id="content" class="site-main wrap" tabindex="-1">
