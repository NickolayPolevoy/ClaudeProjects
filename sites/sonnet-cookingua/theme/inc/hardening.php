<?php
/**
 * Public-side hygiene: one letter case in URLs, no login enumeration, a clean <head>.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * /ABOUT/ → 301 /about/. Percent-encoded bytes are not counted: their case means nothing.
 */
function sonnet_cookingua_lowercase_redirect(): void {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- path parsing only.
	$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! preg_match( '/[A-Z]/', (string) preg_replace( '/%[0-9A-Fa-f]{2}/', '', $path ) ) ) {
		return;
	}
	$query = (string) wp_parse_url( $uri, PHP_URL_QUERY );
	wp_safe_redirect( strtolower( $path ) . ( '' !== $query ? '?' . $query : '' ), 301 );
	exit;
}
add_action( 'template_redirect', 'sonnet_cookingua_lowercase_redirect', 0 );

/**
 * The REST user list carries logins, the administrator's included. Signed-in editors still get it.
 */
function sonnet_cookingua_rest_endpoints( array $endpoints ): array {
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
add_filter( 'rest_endpoints', 'sonnet_cookingua_rest_endpoints' );

/**
 * 404 for guests on ?author=N (core would redirect to /author/<login>/) and on archives of users
 * without published posts. Decided in pre_handle_404, before Rank Math puts the user name in <title>.
 */
function sonnet_cookingua_author_404( bool $preempt, WP_Query $query ): bool {
	if ( is_user_logged_in() || ! $query->is_main_query() ) {
		return $preempt;
	}
	$scan  = isset( $_GET['author'] ); // phpcs:ignore WordPress.Security.NonceVerification -- presence check only.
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
add_filter( 'pre_handle_404', 'sonnet_cookingua_author_404', 10, 2 );

// Core version, RSD and ?p=N shortlinks are of no use to readers.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
remove_action( 'template_redirect', 'wp_shortlink_header', 11 );

// Browsers draw emoji themselves.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'embed_head', 'print_emoji_detection_script' );
remove_action( 'enqueue_embed_scripts', 'wp_enqueue_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

/**
 * Link the comments feed only when there are approved comments.
 */
function sonnet_cookingua_show_comments_feed(): bool {
	return (int) wp_count_comments()->approved > 0;
}
add_filter( 'feed_links_show_comments_feed', 'sonnet_cookingua_show_comments_feed' );
