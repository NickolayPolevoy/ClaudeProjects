<?php
/**
 * Additions to Rank Math. It prints all SEO output; the theme only corrects what it takes from the wrong place.
 * hreflang links are printed by Polylang.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The front page is built from sections and does not paginate, so /page/N/ is a 404.
 * Decided in pre_handle_404, before Rank Math works out the title.
 */
function sonnet_cookingua_paged_front_404( bool $preempt, WP_Query $query ): bool {
	if ( $query->is_home() && $query->is_paged() && 'posts' === get_option( 'show_on_front' ) ) {
		$query->set_404();
		status_header( 404 );
		nocache_headers();
		return true;
	}
	return $preempt;
}
add_filter( 'pre_handle_404', 'sonnet_cookingua_paged_front_404', 10, 2 );

// Rank Math takes og:locale and inLanguage from the WordPress locale; both languages here are for Ukraine.
function sonnet_cookingua_rank_math_og_locale(): string {
	return str_replace( '-', '_', sonnet_cookingua_lang() );
}
add_filter( 'rank_math/opengraph/facebook/og_locale', 'sonnet_cookingua_rank_math_og_locale' );

function sonnet_cookingua_rank_math_og_alternate( $locale ) {
	return 'ru_RU' === $locale ? 'ru_UA' : $locale;
}
add_filter( 'rank_math/opengraph/facebook/og_locale_alternate', 'sonnet_cookingua_rank_math_og_alternate' );

function sonnet_cookingua_rank_math_schema_language(): string {
	return sonnet_cookingua_lang();
}
add_filter( 'rank_math/schema/language', 'sonnet_cookingua_rank_math_schema_language' );

// On a sectioned front page rel="next" would point at /page/2/, which is a 404.
function sonnet_cookingua_rank_math_no_adjacent_on_front( $disable ) {
	return ( is_front_page() && is_home() ) ? true : $disable;
}
add_filter( 'rank_math/frontend/disable_adjacent_rel_links', 'sonnet_cookingua_rank_math_no_adjacent_on_front' );
