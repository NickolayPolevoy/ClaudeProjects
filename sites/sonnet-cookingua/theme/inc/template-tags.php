<?php
/**
 * Template helpers: titles, dates, sections, post lists.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Visible title text that survives Local live link.
 *
 * The live link proxy cuts HTML by bytes and can split a multibyte character (Cyrillic, dashes)
 * into U+FFFD. Numeric references are plain ASCII, so a split cannot break them.
 */
function sonnet_cookingua_safe_title( string $text ): string {
	$escaped = esc_html( wp_strip_all_tags( $text ) );
	return mb_encode_numericentity( $escaped, array( 0x80, 0x10FFFF, 0, 0x1FFFFF ), 'UTF-8' );
}

function sonnet_cookingua_post_title( $post = null ): string {
	return sonnet_cookingua_safe_title( get_the_title( $post ) );
}

/**
 * Month names are spelled out here so dates follow the page language, not the admin locale.
 */
function sonnet_cookingua_format_date( int $timestamp ): string {
	$months = array(
		'uk' => array( 'січня', 'лютого', 'березня', 'квітня', 'травня', 'червня', 'липня', 'серпня', 'вересня', 'жовтня', 'листопада', 'грудня' ),
		'ru' => array( 'января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря' ),
	);
	$set  = $months[ sonnet_cookingua_lang_slug() ] ?? $months['uk'];
	$date = ( new DateTimeImmutable( '@' . $timestamp ) )->setTimezone( wp_timezone() );
	return sprintf( '%1$d %2$s %3$s', (int) $date->format( 'j' ), $set[ (int) $date->format( 'n' ) - 1 ], $date->format( 'Y' ) );
}

function sonnet_cookingua_posted_on( $post = null ): void {
	$timestamp = get_post_timestamp( $post );
	if ( ! $timestamp ) {
		return;
	}
	printf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( (string) get_post_time( DATE_W3C, false, $post ) ),
		esc_html( sonnet_cookingua_format_date( $timestamp ) )
	);
}

function sonnet_cookingua_reading_time( $post = null ): int {
	$content = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post ) ) );
	$words   = preg_split( '/\s+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY );
	return max( 1, (int) ceil( count( (array) $words ) / 180 ) );
}

/**
 * Thumbnail alt from the media library (the import writes it there); the title is only a fallback.
 */
function sonnet_cookingua_thumbnail_alt( $post = null ): string {
	$alt = trim( (string) get_post_meta( (int) get_post_thumbnail_id( $post ), '_wp_attachment_image_alt', true ) );
	return '' !== $alt ? $alt : wp_strip_all_tags( get_the_title( $post ) );
}

function sonnet_cookingua_primary_category( $post = null ): ?WP_Term {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	$cats = get_the_category( $post->ID );
	return $cats ? $cats[0] : null;
}

/**
 * The price-tag label with the section name. Its colour repeats with the section id.
 */
function sonnet_cookingua_category_tag( $post = null ): void {
	$cat = sonnet_cookingua_primary_category( $post );
	if ( ! $cat ) {
		return;
	}
	printf(
		'<a class="tag tag--%3$d" href="%1$s">%2$s</a>',
		esc_url( get_category_link( $cat ) ),
		sonnet_cookingua_safe_title( $cat->name ), // Escaped inside.
		sonnet_cookingua_tag_colour( $cat )
	);
}

/**
 * The same section keeps its colour in every language: counted from the term in the default language.
 */
function sonnet_cookingua_tag_colour( WP_Term $cat ): int {
	$id = function_exists( 'pll_get_term' ) ? (int) pll_get_term( $cat->term_id, pll_default_language() ) : 0;
	return ( $id ? $id : $cat->term_id ) % 3;
}

function sonnet_cookingua_initials( string $name ): string {
	return mb_strtoupper( mb_substr( trim( wp_strip_all_tags( $name ) ), 0, 1 ) );
}

/**
 * The site name with its last word in the accent colour.
 */
function sonnet_cookingua_brand(): string {
	$words = preg_split( '/\s+/u', trim( (string) get_bloginfo( 'name' ) ), -1, PREG_SPLIT_NO_EMPTY );
	$last  = count( $words ) > 1 ? array_pop( $words ) : '';
	$html  = sonnet_cookingua_safe_title( implode( ' ', $words ) );
	return '' !== $last ? $html . ' <b>' . sonnet_cookingua_safe_title( $last ) . '</b>' : $html;
}

/**
 * The home title: site name plus the tagline, with the tagline continuing the sentence.
 */
function sonnet_cookingua_home_title(): string {
	$name    = trim( (string) get_bloginfo( 'name' ) );
	$tagline = trim( (string) get_bloginfo( 'description' ) );
	if ( '' === $tagline ) {
		return $name;
	}
	return $name . ': ' . mb_strtolower( mb_substr( $tagline, 0, 1 ) ) . mb_substr( $tagline, 1 );
}

/**
 * Categories for empty states: all of them, except the default one while it is empty.
 *
 * @return WP_Term[]
 */
function sonnet_cookingua_sections_list(): array {
	$default = (int) get_option( 'default_category' );
	$terms   = get_categories(
		array(
			'hide_empty' => false,
			'orderby'    => 'term_id',
		)
	);
	return array_values(
		array_filter(
			$terms,
			static function ( WP_Term $term ) use ( $default ): bool {
				return ! ( $term->term_id === $default && 0 === (int) $term->count );
			}
		)
	);
}

/**
 * What the home page is built from: the home_sections menu, or the non-empty categories without one.
 *
 * Each item: array( 'type' => 'category'|'page'|'link', 'title', 'url', 'term' => ?WP_Term, 'post' => ?WP_Post ).
 */
function sonnet_cookingua_home_sections(): array {
	$sections  = array();
	$locations = get_nav_menu_locations();

	if ( ! empty( $locations['home_sections'] ) ) {
		foreach ( (array) wp_get_nav_menu_items( $locations['home_sections'] ) as $item ) {
			if ( (int) $item->menu_item_parent ) {
				continue;
			}
			if ( 'taxonomy' === $item->type && 'category' === $item->object ) {
				$term = get_term( (int) $item->object_id, 'category' );
				if ( $term instanceof WP_Term ) {
					$sections[] = array(
						'type'  => 'category',
						'title' => $item->title ? $item->title : $term->name,
						'url'   => get_category_link( $term ),
						'term'  => $term,
						'post'  => null,
					);
				}
			} elseif ( 'post_type' === $item->type ) {
				$post = get_post( (int) $item->object_id );
				if ( $post instanceof WP_Post && 'publish' === $post->post_status ) {
					$sections[] = array(
						'type'  => 'page',
						'title' => $item->title ? $item->title : get_the_title( $post ),
						'url'   => get_permalink( $post ),
						'term'  => null,
						'post'  => $post,
					);
				}
			} elseif ( $item->url ) {
				$sections[] = array(
					'type'  => 'link',
					'title' => $item->title,
					'url'   => $item->url,
					'term'  => null,
					'post'  => null,
				);
			}
		}
		return $sections;
	}

	foreach ( get_categories( array( 'hide_empty' => true ) ) as $term ) {
		$sections[] = array(
			'type'  => 'category',
			'title' => $term->name,
			'url'   => get_category_link( $term ),
			'term'  => $term,
			'post'  => null,
		);
	}
	return $sections;
}

/**
 * Posts for a home section. Those already shown above only come back to fill the block up to $min.
 *
 * @param int[] $shown Ids already on the page.
 * @return WP_Post[]
 */
function sonnet_cookingua_section_posts( int $term_id, array $shown, int $max, int $min = 3 ): array {
	$args  = array( 'category' => $term_id );
	$posts = get_posts(
		$args + array(
			'numberposts'  => $max,
			'post__not_in' => $shown,
		)
	);
	if ( count( $posts ) < $min && $shown ) {
		$posts = array_merge(
			$posts,
			get_posts(
				$args + array(
					'numberposts' => $min - count( $posts ),
					'post__in'    => $shown,
				)
			)
		);
	}
	return $posts;
}

function sonnet_cookingua_archive_title(): string {
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}
	if ( is_author() ) {
		return (string) get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
	}
	return __( 'Статті', 'sonnet-cookingua' );
}

function sonnet_cookingua_pagination(): void {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( '← Новіші', 'sonnet-cookingua' ),
			'next_text'          => __( 'Раніші →', 'sonnet-cookingua' ),
			'screen_reader_text' => __( 'Сторінки', 'sonnet-cookingua' ),
			'aria_label'         => __( 'Сторінки', 'sonnet-cookingua' ),
			'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Сторінка', 'sonnet-cookingua' ) . ' </span>',
		)
	);
}
