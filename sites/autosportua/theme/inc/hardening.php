<?php
/**
 * Гигиена публичной части. REST-список пользователей, XML-RPC и версию ядра
 * уже закрывает mu-plugin сайта (seo-hardening.php).
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Адрес с заглавными буквами — 301 на строчный. Коды вида %D0%BA не считаются.
 */
function autosportua_theme_lowercase_redirect() {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- только разбор пути.
	$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! preg_match( '/[A-Z]/', (string) preg_replace( '/%[0-9A-Fa-f]{2}/', '', $path ) ) ) {
		return;
	}
	$query = (string) wp_parse_url( $uri, PHP_URL_QUERY );
	wp_safe_redirect( strtolower( $path ) . ( '' !== $query ? '?' . $query : '' ), 301 );
	exit;
}
add_action( 'template_redirect', 'autosportua_theme_lowercase_redirect', 0 );

/**
 * 404 для /page/N/ главной (она не листается) и для архива пользователя без записей у гостя.
 * Именно в pre_handle_404: позже Rank Math уже посчитал заголовок и robots.
 *
 * @param bool     $preempt Already handled.
 * @param WP_Query $query   Main query.
 * @return bool
 */
function autosportua_theme_404( $preempt, $query ) {
	if ( ! $query->is_main_query() ) {
		return $preempt;
	}

	$paged_front = $query->is_home() && $query->is_paged();
	$empty_user  = false;
	if ( ! is_user_logged_in() && $query->is_author() ) {
		$user       = $query->get_queried_object();
		$empty_user = ! ( $user instanceof WP_User ) || count_user_posts( (int) $user->ID, 'post', true ) < 1;
	}
	if ( ! $paged_front && ! $empty_user ) {
		return $preempt;
	}

	$query->set_404();
	status_header( 404 );
	nocache_headers();
	return true;
}
add_filter( 'pre_handle_404', 'autosportua_theme_404', 10, 2 );

/**
 * Главная не листается — без rel="next" на несуществующую /page/2/.
 *
 * @param bool $disable Current value.
 * @return bool
 */
function autosportua_theme_no_adjacent_on_front( $disable ) {
	return ( is_front_page() && is_home() ) ? true : $disable;
}
add_filter( 'rank_math/frontend/disable_adjacent_rel_links', 'autosportua_theme_no_adjacent_on_front' );

remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
remove_action( 'template_redirect', 'wp_shortlink_header', 11 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'embed_head', 'print_emoji_detection_script' );
remove_action( 'enqueue_embed_scripts', 'wp_enqueue_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

/**
 * Ссылка на общую ленту комментариев — только когда в ней что-то есть.
 *
 * @return bool
 */
function autosportua_theme_show_comments_feed() {
	return (int) wp_count_comments()->approved > 0;
}
add_filter( 'feed_links_show_comments_feed', 'autosportua_theme_show_comments_feed' );
