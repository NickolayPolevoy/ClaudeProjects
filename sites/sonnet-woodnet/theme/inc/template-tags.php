<?php
/**
 * Template helpers: titles, dates, sections, post lists.
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Visible title text that survives Local live link.
 *
 * The live link proxy cuts HTML by bytes and can split a multibyte character (curly quotes, dashes)
 * into U+FFFD. Numeric references are plain ASCII, so a split cannot break them.
 */
function sonnet_wood_safe_title( string $text ): string {
	$escaped = esc_html( wp_strip_all_tags( $text ) );
	return mb_encode_numericentity( $escaped, array( 0x80, 0x10FFFF, 0, 0x1FFFFF ), 'UTF-8' );
}

function sonnet_wood_post_title( $post = null ): string {
	return sonnet_wood_safe_title( get_the_title( $post ) );
}

/**
 * Month names are spelled out here so dates do not follow the admin locale.
 */
function sonnet_wood_format_date( int $timestamp ): string {
	$months = array(
		1  => __( 'January', 'sonnet-wood' ),
		2  => __( 'February', 'sonnet-wood' ),
		3  => __( 'March', 'sonnet-wood' ),
		4  => __( 'April', 'sonnet-wood' ),
		5  => __( 'May', 'sonnet-wood' ),
		6  => __( 'June', 'sonnet-wood' ),
		7  => __( 'July', 'sonnet-wood' ),
		8  => __( 'August', 'sonnet-wood' ),
		9  => __( 'September', 'sonnet-wood' ),
		10 => __( 'October', 'sonnet-wood' ),
		11 => __( 'November', 'sonnet-wood' ),
		12 => __( 'December', 'sonnet-wood' ),
	);
	$date = ( new DateTimeImmutable( '@' . $timestamp ) )->setTimezone( wp_timezone() );
	return sprintf( '%1$s %2$d, %3$s', $months[ (int) $date->format( 'n' ) ], (int) $date->format( 'j' ), $date->format( 'Y' ) );
}

function sonnet_wood_posted_on( $post = null ): void {
	$timestamp = get_post_timestamp( $post );
	if ( ! $timestamp ) {
		return;
	}
	printf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C, $post ) ),
		esc_html( sonnet_wood_format_date( $timestamp ) )
	);
}

function sonnet_wood_reading_time( $post = null ): int {
	$content = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post ) ) );
	$words   = preg_split( '/\s+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY );
	return max( 1, (int) ceil( count( (array) $words ) / 200 ) );
}

/**
 * Thumbnail alt from the media library (the import writes it there); the title is only a fallback.
 */
function sonnet_wood_thumbnail_alt( $post = null ): string {
	$alt = trim( (string) get_post_meta( (int) get_post_thumbnail_id( $post ), '_wp_attachment_image_alt', true ) );
	return '' !== $alt ? $alt : wp_strip_all_tags( get_the_title( $post ) );
}

function sonnet_wood_primary_category( $post = null ): ?WP_Term {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	$cats = get_the_category( $post->ID );
	return $cats ? $cats[0] : null;
}

/**
 * The small plaque with the section name under a picture.
 */
function sonnet_wood_category_tag( $post = null ): void {
	$cat = sonnet_wood_primary_category( $post );
	if ( ! $cat ) {
		return;
	}
	printf(
		'<a class="tag" href="%1$s">%2$s</a>',
		esc_url( get_category_link( $cat ) ),
		sonnet_wood_safe_title( $cat->name ) // Escaped inside.
	);
}

function sonnet_wood_initials( string $name ): string {
	$initials = '';
	foreach ( array_slice( preg_split( '/\s+/u', trim( wp_strip_all_tags( $name ) ), -1, PREG_SPLIT_NO_EMPTY ), 0, 2 ) as $word ) {
		$initials .= mb_strtoupper( mb_substr( $word, 0, 1 ) );
	}
	return $initials;
}

/**
 * The growth-rings mark used in the logo and empty states.
 */
function sonnet_wood_rings_svg( int $size = 48, string $class = 'rings' ): string {
	return sprintf(
		'<svg class="%1$s" width="%2$d" height="%2$d" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true" focusable="false">'
		. '<path d="M24 2.5c12 0 21.500 9 21.500 21.200S36.800 45.500 24.300 45.500C11.500 45.500 2.500 36.400 2.500 24.200S12 2.500 24 2.500Z"/>'
		. '<path d="M24.500 10c8 0 13.500 6 13.500 14s-6 13.500-13.800 13.500S10.500 32 10.500 24 16.500 10 24.500 10Z"/>'
		. '<path d="M25 17.500c4 0 6 2.800 6 6.500s-2.600 6-6.600 6-6.400-2.400-6.400-6 3-6.500 7-6.500Z"/>'
		. '<path d="M25 23.800 45 19"/></svg>',
		esc_attr( $class ),
		$size
	);
}

/**
 * The home title: site name plus the tagline, with the tagline continuing the sentence.
 */
function sonnet_wood_home_title(): string {
	$name    = trim( (string) get_bloginfo( 'name' ) );
	$tagline = trim( (string) get_bloginfo( 'description' ) );
	if ( '' === $tagline ) {
		return $name;
	}
	if ( mb_strlen( $tagline ) > 1 && mb_strtoupper( mb_substr( $tagline, 1, 1 ) ) !== mb_substr( $tagline, 1, 1 ) ) {
		$tagline = mb_strtolower( mb_substr( $tagline, 0, 1 ) ) . mb_substr( $tagline, 1 );
	}
	return $name . ': ' . $tagline;
}

/**
 * Categories for the footer and empty states: all of them, except the default one while it is empty.
 *
 * @return WP_Term[]
 */
function sonnet_wood_sections_list(): array {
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
function sonnet_wood_home_sections(): array {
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
 * Posts for a row. Those already shown above come last, so the row stays full without opening on a repeat.
 *
 * @param array $args    get_posts() arguments without numberposts.
 * @param int[] $shown   Ids already on the page.
 * @return WP_Post[]
 */
function sonnet_wood_row_posts( array $args, array $shown, int $count = 3 ): array {
	$posts = get_posts(
		array_merge(
			$args,
			array(
				'numberposts'  => $count,
				'post__not_in' => $shown,
			)
		)
	);
	if ( count( $posts ) < $count && $shown ) {
		$posts = array_merge(
			$posts,
			get_posts(
				array_merge(
					$args,
					array(
						'numberposts' => $count - count( $posts ),
						'post__in'    => $shown,
					)
				)
			)
		);
	}
	return $posts;
}

function sonnet_wood_archive_title(): string {
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}
	if ( is_author() ) {
		return (string) get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
	}
	return __( 'Stories', 'sonnet-wood' );
}

function sonnet_wood_pagination(): void {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( '← Newer', 'sonnet-wood' ),
			'next_text'          => __( 'Older →', 'sonnet-wood' ),
			'screen_reader_text' => __( 'Pages', 'sonnet-wood' ),
			'aria_label'         => __( 'Pages', 'sonnet-wood' ),
			'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'sonnet-wood' ) . ' </span>',
		)
	);
}
