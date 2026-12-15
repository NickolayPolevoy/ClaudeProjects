<?php
/**
 * Гигиена публичной части: один регистр адресов, без перебора логинов, без лишнего в <head>.
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * /SVEDENIE-I-MASTERING/ → 301 на /svedenie-i-mastering/. Иначе один материал доступен по нескольким адресам.
 * %D0%BA и подобные коды кириллицы не считаются: в них регистр не важен.
 */
function musicworldua_lowercase_redirect(): void {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- только разбор пути.
	$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! preg_match( '/[A-Z]/', (string) preg_replace( '/%[0-9A-Fa-f]{2}/', '', $path ) ) ) {
		return;
	}
	$query = (string) wp_parse_url( $uri, PHP_URL_QUERY );
	wp_safe_redirect( strtolower( $path ) . ( '' !== $query ? '?' . $query : '' ), 301 );
	exit;
}
add_action( 'template_redirect', 'musicworldua_lowercase_redirect', 0 );

/**
 * Гостям не отдавать список пользователей REST API: в нём логины, в том числе администратора.
 * Редактор блоков работает под входом и этот список видит.
 */
function musicworldua_rest_endpoints( array $endpoints ): array {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( str_starts_with( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'musicworldua_rest_endpoints' );

/**
 * ?author=N перенаправляет на /author/<логин>/ и так выдаёт логины по номерам. Для гостей — 404.
 * Страницы авторов по красивым адресам работают как раньше.
 */
function musicworldua_block_author_scan(): void {
	if ( is_user_logged_in() || ! isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- только проверка наличия.
		return;
	}
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}
add_action( 'template_redirect', 'musicworldua_block_author_scan', 1 );

/**
 * Архив пользователя без опубликованных записей (администратор, редактор страниц) — 404 для гостей:
 * пустая страница ничего не даёт читателю, а её адрес раскрывает логин.
 */
function musicworldua_empty_author_404(): void {
	if ( is_user_logged_in() || ! is_author() ) {
		return;
	}
	if ( count_user_posts( (int) get_queried_object_id(), 'post', true ) > 0 ) {
		return;
	}
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}
add_action( 'template_redirect', 'musicworldua_empty_author_404', 1 );

// Версия ядра, RSD и короткие ссылки ?p=N читателям не нужны; версия подсказывает, какие уязвимости пробовать.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
remove_action( 'template_redirect', 'wp_shortlink_header', 11 );

// Эмодзи браузеры рисуют сами: скрипт и стили ядра — лишний код на каждой странице.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'embed_head', 'print_emoji_detection_script' );
remove_action( 'enqueue_embed_scripts', 'wp_enqueue_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

/**
 * Ссылка на общую ленту комментариев — только когда в ней что-то есть (одобренные комментарии).
 */
function musicworldua_show_comments_feed(): bool {
	return (int) wp_count_comments()->approved > 0;
}
add_filter( 'feed_links_show_comments_feed', 'musicworldua_show_comments_feed' );
