<?php
/**
 * Template helpers: titles, dates, rubric colours, the flagship home and its lists.
 *
 * @package sonnet-mythology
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
function sonnet_mythology_safe_title( string $text ): string {
	$escaped = esc_html( wp_strip_all_tags( $text ) );
	return mb_encode_numericentity( $escaped, array( 0x80, 0x10FFFF, 0, 0x1FFFFF ), 'UTF-8' );
}

function sonnet_mythology_post_title( $post = null ): string {
	return sonnet_mythology_safe_title( get_the_title( $post ) );
}

/**
 * Month names are spelled out here so dates do not follow the admin locale.
 */
function sonnet_mythology_format_date( int $timestamp ): string {
	$months = array(
		1  => __( 'January', 'sonnet-mythology' ),
		2  => __( 'February', 'sonnet-mythology' ),
		3  => __( 'March', 'sonnet-mythology' ),
		4  => __( 'April', 'sonnet-mythology' ),
		5  => __( 'May', 'sonnet-mythology' ),
		6  => __( 'June', 'sonnet-mythology' ),
		7  => __( 'July', 'sonnet-mythology' ),
		8  => __( 'August', 'sonnet-mythology' ),
		9  => __( 'September', 'sonnet-mythology' ),
		10 => __( 'October', 'sonnet-mythology' ),
		11 => __( 'November', 'sonnet-mythology' ),
		12 => __( 'December', 'sonnet-mythology' ),
	);
	$date = ( new DateTimeImmutable( '@' . $timestamp ) )->setTimezone( wp_timezone() );
	return sprintf( '%1$s %2$d, %3$s', $months[ (int) $date->format( 'n' ) ], (int) $date->format( 'j' ), $date->format( 'Y' ) );
}

function sonnet_mythology_posted_on( $post = null ): void {
	$timestamp = get_post_timestamp( $post );
	if ( ! $timestamp ) {
		return;
	}
	printf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C, $post ) ),
		esc_html( sonnet_mythology_format_date( $timestamp ) )
	);
}

function sonnet_mythology_reading_time( $post = null ): int {
	$content = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post ) ) );
	$words   = preg_split( '/\s+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY );
	return max( 1, (int) ceil( count( (array) $words ) / 200 ) );
}

/**
 * Thumbnail alt from the media library (the import writes it there); the title is only a fallback.
 */
function sonnet_mythology_thumbnail_alt( $post = null ): string {
	$alt = trim( (string) get_post_meta( (int) get_post_thumbnail_id( $post ), '_wp_attachment_image_alt', true ) );
	return '' !== $alt ? $alt : wp_strip_all_tags( get_the_title( $post ) );
}

function sonnet_mythology_primary_category( $post = null ): ?WP_Term {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	$cats = get_the_category( $post->ID );
	return $cats ? $cats[0] : null;
}

/**
 * Colour slot 1..3 of a rubric: its place among the non-default categories, by term id.
 * 0 for the default category. The slot decides the accent in CSS (.c-1 … .c-3); no slugs live in the theme.
 */
function sonnet_mythology_category_slot( WP_Term $term ): int {
	static $slots = null;
	if ( null === $slots ) {
		$slots   = array();
		$default = (int) get_option( 'default_category' );
		$n       = 0;
		foreach ( get_categories( array( 'hide_empty' => false, 'orderby' => 'term_id' ) ) as $cat ) {
			$slots[ $cat->term_id ] = $cat->term_id === $default ? 0 : ( ++$n - 1 ) % 3 + 1;
		}
	}
	return $slots[ $term->term_id ] ?? 0;
}

/**
 * The small diamond label with the rubric name.
 */
function sonnet_mythology_category_tag( $post = null ): void {
	$cat = sonnet_mythology_primary_category( $post );
	if ( ! $cat ) {
		return;
	}
	printf(
		'<a class="tag c-%1$d" href="%2$s">%3$s</a>',
		sonnet_mythology_category_slot( $cat ),
		esc_url( get_category_link( $cat ) ),
		sonnet_mythology_safe_title( $cat->name ) // Escaped inside.
	);
}

function sonnet_mythology_initials( string $name ): string {
	$initials = '';
	foreach ( array_slice( preg_split( '/\s+/u', trim( wp_strip_all_tags( $name ) ), -1, PREG_SPLIT_NO_EMPTY ), 0, 2 ) as $word ) {
		$initials .= mb_strtoupper( mb_substr( $word, 0, 1 ) );
	}
	return $initials;
}

/**
 * The key (meander) mark used in the logo and empty states.
 */
function sonnet_mythology_mark_svg( int $size = 34, string $class = 'mark' ): string {
	return sprintf(
		'<svg class="%1$s" width="%2$d" height="%2$d" viewBox="0 0 34 34" aria-hidden="true" focusable="false">'
		. '<rect x="1" y="1" width="32" height="32" fill="currentColor"/>'
		. '<path d="M5 25h24M24 25V9H10v10h9" fill="none" stroke="var(--gold-bright)" stroke-width="2.2"/></svg>',
		esc_attr( $class ),
		$size
	);
}

/**
 * Home heading parts: the site name and the tagline continuing the sentence.
 *
 * @return array{name: string, tagline: string}
 */
function sonnet_mythology_home_title(): array {
	return array(
		'name'    => trim( (string) get_bloginfo( 'name' ) ),
		'tagline' => trim( (string) get_bloginfo( 'description' ) ),
	);
}

/**
 * Categories for the footer and empty states: all of them, except the default one while it is empty.
 *
 * @return WP_Term[]
 */
function sonnet_mythology_sections_list(): array {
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
function sonnet_mythology_home_sections(): array {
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

	foreach ( sonnet_mythology_sections_list() as $term ) {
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
 * The flagship: the newest sticky post if any is set in the admin, otherwise the newest post.
 */
function sonnet_mythology_flagship_post(): ?WP_Post {
	$sticky = array_map( 'intval', (array) get_option( 'sticky_posts' ) );
	if ( $sticky ) {
		$posts = get_posts(
			array(
				'numberposts'         => 1,
				'post__in'            => $sticky,
				'ignore_sticky_posts' => true,
			)
		);
		if ( $posts ) {
			return $posts[0];
		}
	}
	$posts = get_posts(
		array(
			'numberposts'         => 1,
			'ignore_sticky_posts' => true,
		)
	);
	return $posts ? $posts[0] : null;
}

/**
 * The list beside the flagship: the next newest posts.
 *
 * @return WP_Post[]
 */
function sonnet_mythology_latest_posts( int $exclude_id, int $count = 5 ): array {
	return get_posts(
		array(
			'numberposts'         => $count,
			'post__not_in'        => array( $exclude_id ),
			'ignore_sticky_posts' => true,
		)
	);
}

/**
 * Four-way fill for "Read next": the same rubric first, then the newest from anywhere.
 *
 * @return WP_Post[]
 */
function sonnet_mythology_read_next( int $post_id, ?WP_Term $cat, int $count = 3 ): array {
	$posts = $cat ? get_posts(
		array(
			'numberposts'  => $count,
			'category'     => $cat->term_id,
			'post__not_in' => array( $post_id ),
		)
	) : array();
	if ( count( $posts ) < $count ) {
		$posts = array_merge(
			$posts,
			get_posts(
				array(
					'numberposts'  => $count - count( $posts ),
					'post__not_in' => array_merge( array( $post_id ), wp_list_pluck( $posts, 'ID' ) ),
				)
			)
		);
	}
	return $posts;
}

function sonnet_mythology_archive_title(): string {
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}
	if ( is_author() ) {
		return (string) get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
	}
	return __( 'Essays', 'sonnet-mythology' );
}

function sonnet_mythology_pagination(): void {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( '← Newer', 'sonnet-mythology' ),
			'next_text'          => __( 'Older →', 'sonnet-mythology' ),
			'screen_reader_text' => __( 'Pages', 'sonnet-mythology' ),
			'aria_label'         => __( 'Pages', 'sonnet-mythology' ),
			'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'sonnet-mythology' ) . ' </span>',
		)
	);
}
