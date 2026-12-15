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
 * Для гостей 404:
 * - ?author=N — ядро перенаправляет его на /author/<логин>/ и так выдаёт логины по номерам;
 * - архив пользователя без опубликованных записей (администратор, автор страниц) — пустая страница
 *   ничего не даёт читателю, а её адрес раскрывает логин.
 * Страницы авторов с записями по красивым адресам работают как раньше.
 * Решение принимается в pre_handle_404 — до того, как SEO-плагин (Rank Math) посчитает заголовок и robots;
 * в template_redirect было бы поздно: у 404 остались бы имя пользователя в <title> и index.
 */
function musicworldua_author_404( bool $preempt, WP_Query $query ): bool {
	if ( is_user_logged_in() || ! $query->is_main_query() ) {
		return $preempt;
	}
	$scan  = isset( $_GET['author'] ); // phpcs:ignore WordPress.Security.NonceVerification -- только проверка наличия.
	$empty = false;
	if ( ! $scan && $query->is_author() ) {
		$user  = $query->get_queried_object();
		$empty = ! ( $user instanceof WP_User ) || count_user_posts( (int) $user->ID, 'post', true ) < 1;
	}
	if ( ! $scan && ! $empty ) {
		return $preempt;
	}
	$query->set_404();
	status_header( 404 );
	nocache_headers();
	return true;
}
add_filter( 'pre_handle_404', 'musicworldua_author_404', 10, 2 );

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
