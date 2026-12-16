<?php
/**
 * Site header: search or menu button, brand, language switch, sections.
 *
 * @package sonnet-cookingua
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
<a class="skip-link" href="#content"><?php esc_html_e( 'До вмісту', 'sonnet-cookingua' ); ?></a>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="wrap site-header__row">
		<div class="site-header__left">
			<button type="button" class="btn-pill btn-pill--search" aria-expanded="false" aria-controls="site-search" data-toggle>
				<?php esc_html_e( 'Пошук', 'sonnet-cookingua' ); ?>
			</button>
			<button type="button" class="btn-menu" aria-label="<?php esc_attr_e( 'Меню', 'sonnet-cookingua' ); ?>" aria-expanded="false" aria-controls="site-nav" data-toggle>
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true" focusable="false"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
			</button>
		</div>

		<a class="brand" href="<?php echo esc_url( sonnet_cookingua_home_url() ); ?>" rel="home">
			<span class="brand__name"><?php echo sonnet_cookingua_brand(); // Escaped inside. ?></span>
			<span class="brand__tagline"><?php echo sonnet_cookingua_safe_title( get_bloginfo( 'description' ) ); // Escaped inside. ?></span>
		</a>

		<?php get_template_part( 'template-parts/lang-switch' ); ?>
	</div>

	<div id="site-search" class="wrap search-panel">
		<?php get_search_form(); ?>
	</div>

	<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Головне меню', 'sonnet-cookingua' ); ?>">
		<div class="wrap site-nav__inner">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 1,
					'fallback_cb'    => 'sonnet_cookingua_fallback_menu',
				)
			);
			?>
			<div class="site-nav__search"><?php get_search_form(); ?></div>
		</div>
	</nav>
</header>

<main id="content" class="site-main wrap" tabindex="-1">
