<?php
/**
 * Additions to Rank Math. It prints all SEO output; the theme only corrects what it takes from the wrong place.
 *
 * @package sonnet-mythology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The front page is built from sections and does not paginate, so /page/N/ is a 404.
 * Decided in pre_handle_404, before Rank Math works out the title.
 */
function sonnet_mythology_paged_front_404( bool $preempt, WP_Query $query ): bool {
	if ( $query->is_front_page() && $query->is_home() && $query->is_paged() ) {
		$query->set_404();
		status_header( 404 );
		nocache_headers();
		return true;
	}
	return $preempt;
}
add_filter( 'pre_handle_404', 'sonnet_mythology_paged_front_404', 10, 2 );

// Rank Math builds og:locale and inLanguage from the admin locale; take the site language instead.
function sonnet_mythology_rank_math_og_locale(): string {
	return str_replace( '-', '_', sonnet_mythology_lang() );
}
add_filter( 'rank_math/opengraph/facebook/og_locale', 'sonnet_mythology_rank_math_og_locale' );

function sonnet_mythology_rank_math_schema_language(): string {
	return sonnet_mythology_lang();
}
add_filter( 'rank_math/schema/language', 'sonnet_mythology_rank_math_schema_language' );

// On a sectioned front page rel="next" would point at /page/2/, which is a 404.
function sonnet_mythology_rank_math_no_adjacent_on_front( $disable ) {
	return ( is_front_page() && is_home() ) ? true : $disable;
}
add_filter( 'rank_math/frontend/disable_adjacent_rel_links', 'sonnet_mythology_rank_math_no_adjacent_on_front' );
