<?php
/**
 * Two public languages. Polylang decides which one a request is in; the theme works without it too.
 *
 * Interface strings are written in Ukrainian and translated by languages/ru_RU.mo.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Language slug of the page being shown: 'uk' or 'ru'.
 */
function sonnet_cookingua_lang_slug(): string {
	$slug = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : '';
	return '' !== $slug ? $slug : 'uk';
}

/**
 * BCP 47 tag for <html lang>, og:locale and inLanguage. The region is Ukraine for both languages.
 */
function sonnet_cookingua_lang(): string {
	$tag = 'ru' === sonnet_cookingua_lang_slug() ? 'ru-UA' : 'uk-UA';
	return (string) apply_filters( 'sonnet_cookingua_html_lang', $tag );
}

/**
 * Home of the current language. home_url() is only rewritten by Polylang in some templates.
 */
function sonnet_cookingua_home_url(): string {
	return function_exists( 'pll_home_url' ) ? (string) pll_home_url() : home_url( '/' );
}

/**
 * Items of the language switcher. A page without a translation leads to the home page of that language.
 *
 * @return array<int, array{slug:string, name:string, short:string, url:string, current:bool}>
 */
function sonnet_cookingua_languages(): array {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return array();
	}
	$short = array(
		'uk' => 'УКР',
		'ru' => 'РУС',
	);
	$items = array();
	foreach ( (array) pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0, 'hide_if_no_translation' => 0 ) ) as $lang ) {
		$items[] = array(
			'slug'    => (string) $lang['slug'],
			'name'    => (string) $lang['name'],
			'short'   => $short[ $lang['slug'] ] ?? mb_strtoupper( (string) $lang['slug'] ),
			'url'     => (string) $lang['url'],
			'current' => (bool) $lang['current_lang'],
		);
	}
	return $items;
}

/**
 * The published translation of the current post or page, if there is one.
 *
 * @return array{lang:string, url:string}|null
 */
function sonnet_cookingua_translation( int $post_id ): ?array {
	if ( ! function_exists( 'pll_get_post' ) ) {
		return null;
	}
	foreach ( (array) pll_languages_list() as $slug ) {
		if ( sonnet_cookingua_lang_slug() === $slug ) {
			continue;
		}
		$other = (int) pll_get_post( $post_id, $slug );
		if ( $other && 'publish' === get_post_status( $other ) ) {
			return array(
				'lang' => (string) $slug,
				'url'  => (string) get_permalink( $other ),
			);
		}
	}
	return null;
}

/**
 * Authors are shared between languages; the Russian spelling of a name sits in user meta display_name_ru.
 * The translated biography is Polylang's own (description_ru).
 */
function sonnet_cookingua_author_name( $name, $user_id = 0 ) {
	if ( is_admin() || 'uk' === sonnet_cookingua_lang_slug() ) {
		return $name;
	}
	$user_id = $user_id ? (int) $user_id : (int) get_the_author_meta( 'ID' );
	$local   = (string) get_user_meta( $user_id, 'display_name_' . sonnet_cookingua_lang_slug(), true );
	return '' !== $local ? $local : $name;
}
add_filter( 'get_the_author_display_name', 'sonnet_cookingua_author_name', 10, 2 );

function sonnet_cookingua_the_author( $name ) {
	global $authordata;
	return sonnet_cookingua_author_name( $name, $authordata->ID ?? 0 );
}
add_filter( 'the_author', 'sonnet_cookingua_the_author' );
