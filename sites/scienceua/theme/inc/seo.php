<?php
/**
 * Additions to Rank Math. It prints all SEO output; the theme only corrects what it takes from the wrong place.
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Rank Math builds og:locale and inLanguage from the admin locale; take the site language instead.
function scienceua_rank_math_og_locale(): string {
	return str_replace( '-', '_', scienceua_lang() );
}
add_filter( 'rank_math/opengraph/facebook/og_locale', 'scienceua_rank_math_og_locale' );

function scienceua_rank_math_schema_language(): string {
	return scienceua_lang();
}
add_filter( 'rank_math/schema/language', 'scienceua_rank_math_schema_language' );

/*
 * The home page is a hero plus a paginated feed, so /page/N/ exists and rel="prev/next" are real.
 * Core answers 404 itself for a page number past the last one; nothing to add here.
 */

/**
 * Rank Math has no Ukrainian strings for its page-number variable and breadcrumb: the tab title of /page/2/
 * would read "Page 2 of 2". Only the strings that reach the public side are translated.
 */
function scienceua_rank_math_strings( $translation, $text, $domain ) {
	if ( 'seo-by-rank-math' !== $domain ) {
		return $translation;
	}
	$map = array(
		'Page %1$d of %2$d' => 'Сторінка %1$d з %2$d',
		'Page %s'           => 'Сторінка %s',
	);
	return is_string( $text ) && isset( $map[ $text ] ) ? $map[ $text ] : $translation;
}
add_filter( 'gettext', 'scienceua_rank_math_strings', 10, 3 );
