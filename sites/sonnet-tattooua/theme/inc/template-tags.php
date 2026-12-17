<?php
/**
 * Template helpers: titles, dates, sections, post lists.
 *
 * @package sonnet-tattooua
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
function sonnet_tattooua_safe_title( string $text ): string {
	$escaped = esc_html( wp_strip_all_tags( $text ) );
	return mb_encode_numericentity( $escaped, array( 0x80, 0x10FFFF, 0, 0x1FFFFF ), 'UTF-8' );
}

function sonnet_tattooua_post_title( $post = null ): string {
	return sonnet_tattooua_safe_title( get_the_title( $post ) );
}

/**
 * Month names are spelled out here so dates do not follow the admin locale.
 */
function sonnet_tattooua_format_date( int $timestamp ): string {
	$months = array(
		1  => 'января',
		2  => 'февраля',
		3  => 'марта',
		4  => 'апреля',
		5  => 'мая',
		6  => 'июня',
		7  => 'июля',
		8  => 'августа',
		9  => 'сентября',
		10 => 'октября',
		11 => 'ноября',
		12 => 'декабря',
	);
	$date = ( new DateTimeImmutable( '@' . $timestamp ) )->setTimezone( wp_timezone() );
	return sprintf( '%1$d %2$s %3$s', (int) $date->format( 'j' ), $months[ (int) $date->format( 'n' ) ], $date->format( 'Y' ) );
}

function sonnet_tattooua_posted_on( $post = null ): void {
	$timestamp = get_post_timestamp( $post );
	if ( ! $timestamp ) {
		return;
	}
	printf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C, $post ) ),
		esc_html( sonnet_tattooua_format_date( $timestamp ) )
	);
}

function sonnet_tattooua_reading_time( $post = null ): int {
	$content = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post ) ) );
	$words   = preg_split( '/\s+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY );
	return max( 1, (int) ceil( count( (array) $words ) / 180 ) );
}

/**
 * Thumbnail alt from the media library (the import writes it there); the title is only a fallback.
 */
function sonnet_tattooua_thumbnail_alt( $post = null ): string {
	$alt = trim( (string) get_post_meta( (int) get_post_thumbnail_id( $post ), '_wp_attachment_image_alt', true ) );
	return '' !== $alt ? $alt : wp_strip_all_tags( get_the_title( $post ) );
}

function sonnet_tattooua_primary_category( $post = null ): ?WP_Term {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	$cats = get_the_category( $post->ID );
	return $cats ? $cats[0] : null;
}

/**
 * The link to the section of a post.
 */
function sonnet_tattooua_category_tag( $post = null ): void {
	$cat = sonnet_tattooua_primary_category( $post );
	if ( ! $cat ) {
		return;
	}
	printf(
		'<a class="tag" href="%1$s">%2$s</a>',
		esc_url( get_category_link( $cat ) ),
		sonnet_tattooua_safe_title( $cat->name ) // Escaped inside.
	);
}

function sonnet_tattooua_initials( string $name ): string {
	$initials = '';
	foreach ( array_slice( preg_split( '/\s+/u', trim( wp_strip_all_tags( $name ) ), -1, PREG_SPLIT_NO_EMPTY ), 0, 2 ) as $word ) {
		$initials .= mb_strtoupper( mb_substr( $word, 0, 1 ) );
	}
	return $initials;
}

/**
 * The home title: site name plus the tagline, with the tagline continuing the sentence.
 */
function sonnet_tattooua_home_title(): string {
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
function sonnet_tattooua_sections_list(): array {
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
function sonnet_tattooua_home_sections(): array {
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
function sonnet_tattooua_row_posts( array $args, array $shown, int $count = 3 ): array {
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

function sonnet_tattooua_archive_title(): string {
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}
	if ( is_author() ) {
		return (string) get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
	}
	return __( 'Статьи', 'sonnet-tattooua' );
}

function sonnet_tattooua_pagination(): void {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( 'Новее', 'sonnet-tattooua' ),
			'next_text'          => __( 'Раньше', 'sonnet-tattooua' ),
			'screen_reader_text' => __( 'Страницы', 'sonnet-tattooua' ),
			'aria_label'         => __( 'Страницы', 'sonnet-tattooua' ),
			'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Страница', 'sonnet-tattooua' ) . ' </span>',
		)
	);
}
