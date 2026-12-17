<?php
/**
 * Theme supports, menus, image sizes, assets and markup language.
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function scienceua_version(): string {
	return (string) wp_get_theme( get_template() )->get( 'Version' );
}

/**
 * Public site language (BCP 47), from site.json → locale. Independent of the admin locale.
 */
function scienceua_lang(): string {
	return (string) apply_filters( 'scienceua_html_lang', 'uk-UA' );
}

function scienceua_setup(): void {
	load_theme_textdomain( 'scienceua', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'responsive-embeds' );

	add_image_size( 'scienceua-lead', 1200, 675, true );
	add_image_size( 'scienceua-card', 800, 450, true );

	register_nav_menus(
		array(
			'primary'       => __( 'Шапка', 'scienceua' ),
			'footer'        => __( 'Підвал', 'scienceua' ),
			'home_sections' => __( 'Ключові розділи головної', 'scienceua' ),
		)
	);
}
add_action( 'after_setup_theme', 'scienceua_setup' );

function scienceua_content_width(): void {
	$GLOBALS['content_width'] = 720;
}
add_action( 'after_setup_theme', 'scienceua_content_width', 0 );

function scienceua_assets(): void {
	$ver = scienceua_version();
	wp_enqueue_style( 'scienceua-main', get_template_directory_uri() . '/assets/css/main.css', array(), $ver );
	wp_enqueue_script(
		'scienceua-site',
		get_template_directory_uri() . '/assets/js/site.js',
		array(),
		$ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'scienceua_assets' );

/**
 * The .js class is set before first paint so the phone menu does not flash open while site.js loads.
 */
function scienceua_js_class(): void {
	wp_print_inline_script_tag( "document.documentElement.classList.add('js');" );
}
add_action( 'wp_head', 'scienceua_js_class', 0 );

function scienceua_language_attributes( string $output ): string {
	$lang = scienceua_lang();
	if ( str_contains( $output, 'lang=' ) ) {
		return (string) preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
	}
	return trim( $output . ' lang="' . esc_attr( $lang ) . '"' );
}
add_filter( 'language_attributes', 'scienceua_language_attributes' );

/**
 * Tab title for search, 404 and page numbers in the site language (core strings follow the admin locale).
 */
function scienceua_document_title_parts( array $parts ): array {
	if ( is_search() ) {
		/* translators: %s: search query. */
		$parts['title'] = sprintf( __( 'Пошук: %s', 'scienceua' ), get_search_query( false ) );
	} elseif ( is_404() ) {
		$parts['title'] = __( 'Сторінку не знайдено', 'scienceua' );
	}
	if ( isset( $parts['page'] ) && is_paged() ) {
		/* translators: %d: page number. */
		$parts['page'] = sprintf( __( 'Сторінка %d', 'scienceua' ), max( 2, (int) get_query_var( 'paged' ) ) );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'scienceua_document_title_parts' );

/**
 * The home feed, rubrics, authors and search show nine cards: three rows of three. Sticky posts are not pinned.
 */
function scienceua_feed_size( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() || $query->is_category() || $query->is_tag() || $query->is_author() || $query->is_search() ) {
		$query->set( 'posts_per_page', 9 );
		$query->set( 'ignore_sticky_posts', true );
	}
}
add_action( 'pre_get_posts', 'scienceua_feed_size' );

function scienceua_excerpt_length(): int {
	return 28;
}
add_filter( 'excerpt_length', 'scienceua_excerpt_length' );

function scienceua_excerpt_more(): string {
	return '…';
}
add_filter( 'excerpt_more', 'scienceua_excerpt_more' );
