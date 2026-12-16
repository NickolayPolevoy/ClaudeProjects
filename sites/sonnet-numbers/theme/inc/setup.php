<?php
/**
 * Theme supports, menus, image sizes, assets and markup language.
 *
 * @package sonnet-numbers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sonnet_numbers_version(): string {
	return (string) wp_get_theme( get_template() )->get( 'Version' );
}

/**
 * Public site language (BCP 47), from site.json → locale. Independent of the admin locale.
 */
function sonnet_numbers_lang(): string {
	return (string) apply_filters( 'sonnet_numbers_html_lang', 'ru-RU' );
}

function sonnet_numbers_setup(): void {
	load_theme_textdomain( 'sonnet-numbers', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'responsive-embeds' );

	add_image_size( 'sonnet-numbers-card', 800, 450, true );

	register_nav_menus(
		array(
			'primary'       => __( 'Шапка', 'sonnet-numbers' ),
			'footer'        => __( 'Подвал', 'sonnet-numbers' ),
			'home_sections' => __( 'Секции главной', 'sonnet-numbers' ),
		)
	);
}
add_action( 'after_setup_theme', 'sonnet_numbers_setup' );

function sonnet_numbers_content_width(): void {
	$GLOBALS['content_width'] = 700;
}
add_action( 'after_setup_theme', 'sonnet_numbers_content_width', 0 );

function sonnet_numbers_assets(): void {
	$ver = sonnet_numbers_version();
	wp_enqueue_style( 'sonnet-numbers-main', get_template_directory_uri() . '/assets/css/main.css', array(), $ver );
	wp_enqueue_script(
		'sonnet-numbers-site',
		get_template_directory_uri() . '/assets/js/site.js',
		array(),
		$ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sonnet_numbers_assets' );

/**
 * The .js class is set before first paint so the phone menu does not flash open while site.js loads.
 */
function sonnet_numbers_js_class(): void {
	wp_print_inline_script_tag( "document.documentElement.classList.add('js');" );
}
add_action( 'wp_head', 'sonnet_numbers_js_class', 0 );

function sonnet_numbers_language_attributes( string $output ): string {
	$lang = sonnet_numbers_lang();
	if ( str_contains( $output, 'lang=' ) ) {
		return (string) preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
	}
	return trim( $output . ' lang="' . esc_attr( $lang ) . '"' );
}
add_filter( 'language_attributes', 'sonnet_numbers_language_attributes' );

/**
 * Archives are rows of three.
 */
function sonnet_numbers_archive_size( WP_Query $query ): void {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_category() || $query->is_tag() || $query->is_author() || $query->is_search() ) ) {
		$query->set( 'posts_per_page', 9 );
	}
}
add_action( 'pre_get_posts', 'sonnet_numbers_archive_size' );

function sonnet_numbers_excerpt_length(): int {
	return 28;
}
add_filter( 'excerpt_length', 'sonnet_numbers_excerpt_length' );

function sonnet_numbers_excerpt_more(): string {
	return '…';
}
add_filter( 'excerpt_more', 'sonnet_numbers_excerpt_more' );
