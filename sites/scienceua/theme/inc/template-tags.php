<?php
/**
 * Template helpers: titles, dates, rubric colours, home sections and related lists.
 *
 * @package scienceua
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
function scienceua_safe_title( string $text ): string {
	$escaped = esc_html( wp_strip_all_tags( $text ) );
	return mb_encode_numericentity( $escaped, array( 0x80, 0x10FFFF, 0, 0x1FFFFF ), 'UTF-8' );
}

function scienceua_post_title( $post = null ): string {
	return scienceua_safe_title( get_the_title( $post ) );
}

/**
 * Month names are spelled out here (genitive, as in a date), so dates do not follow the admin locale.
 */
function scienceua_format_date( int $timestamp ): string {
	$months = array(
		1  => __( 'січня', 'scienceua' ),
		2  => __( 'лютого', 'scienceua' ),
		3  => __( 'березня', 'scienceua' ),
		4  => __( 'квітня', 'scienceua' ),
		5  => __( 'травня', 'scienceua' ),
		6  => __( 'червня', 'scienceua' ),
		7  => __( 'липня', 'scienceua' ),
		8  => __( 'серпня', 'scienceua' ),
		9  => __( 'вересня', 'scienceua' ),
		10 => __( 'жовтня', 'scienceua' ),
		11 => __( 'листопада', 'scienceua' ),
		12 => __( 'грудня', 'scienceua' ),
	);
	$date = ( new DateTimeImmutable( '@' . $timestamp ) )->setTimezone( wp_timezone() );
	return sprintf( '%1$d %2$s %3$s', (int) $date->format( 'j' ), $months[ (int) $date->format( 'n' ) ], $date->format( 'Y' ) );
}

function scienceua_posted_on( $post = null ): void {
	$timestamp = get_post_timestamp( $post );
	if ( ! $timestamp ) {
		return;
	}
	printf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C, $post ) ),
		esc_html( scienceua_format_date( $timestamp ) )
	);
}

function scienceua_reading_time( $post = null ): int {
	$content = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post ) ) );
	$words   = preg_split( '/\s+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY );
	return max( 1, (int) ceil( count( (array) $words ) / 170 ) );
}

/**
 * Thumbnail alt from the media library (the import writes it there); the title is only a fallback.
 */
function scienceua_thumbnail_alt( $post = null ): string {
	$alt = trim( (string) get_post_meta( (int) get_post_thumbnail_id( $post ), '_wp_attachment_image_alt', true ) );
	return '' !== $alt ? $alt : wp_strip_all_tags( get_the_title( $post ) );
}

function scienceua_primary_category( $post = null ): ?WP_Term {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	$cats = get_the_category( $post->ID );
	return $cats ? $cats[0] : null;
}

/**
 * Colour slot 1..4 of a rubric: its place among the non-default categories, by term id.
 * 0 for the default category. The slot decides the accent in CSS (.c-1 … .c-4); no slugs live in the theme.
 */
function scienceua_category_slot( WP_Term $term ): int {
	static $slots = null;
	if ( null === $slots ) {
		$slots   = array();
		$default = (int) get_option( 'default_category' );
		$n       = 0;
		foreach ( get_categories( array( 'hide_empty' => false, 'orderby' => 'term_id' ) ) as $cat ) {
			$slots[ $cat->term_id ] = $cat->term_id === $default ? 0 : ( ++$n - 1 ) % 4 + 1;
		}
	}
	return $slots[ $term->term_id ] ?? 0;
}

/**
 * The pill label with the rubric name.
 */
function scienceua_category_tag( $post = null ): void {
	$cat = scienceua_primary_category( $post );
	if ( ! $cat ) {
		return;
	}
	printf(
		'<a class="tag c-%1$d" href="%2$s">%3$s</a>',
		scienceua_category_slot( $cat ),
		esc_url( get_category_link( $cat ) ),
		scienceua_safe_title( $cat->name ) // Escaped inside.
	);
}

/**
 * "1 матеріал", "2 матеріали", "5 матеріалів": Ukrainian plural forms by hand, no .po files on a one-language site.
 */
function scienceua_count_label( int $n ): string {
	$last = $n % 10;
	$tens = $n % 100;
	if ( 1 === $last && 11 !== $tens ) {
		$form = __( 'матеріал', 'scienceua' );
	} elseif ( $last >= 2 && $last <= 4 && ( $tens < 12 || $tens > 14 ) ) {
		$form = __( 'матеріали', 'scienceua' );
	} else {
		$form = __( 'матеріалів', 'scienceua' );
	}
	return $n . ' ' . $form;
}

/**
 * The home lead: the home page description set in Rank Math (site.json → home_description), if any.
 */
function scienceua_home_lead(): string {
	$titles = get_option( 'rank-math-options-titles' );
	return is_array( $titles ) && ! empty( $titles['homepage_description'] ) ? trim( (string) $titles['homepage_description'] ) : '';
}

function scienceua_initials( string $name ): string {
	$initials = '';
	foreach ( array_slice( preg_split( '/\s+/u', trim( wp_strip_all_tags( $name ) ), -1, PREG_SPLIT_NO_EMPTY ), 0, 2 ) as $word ) {
		$initials .= mb_strtoupper( mb_substr( $word, 0, 1 ) );
	}
	return $initials;
}

/**
 * The atom mark used in the logo and empty states.
 */
function scienceua_mark_svg( int $size = 34, string $class = 'mark' ): string {
	return sprintf(
		'<svg class="%1$s" width="%2$d" height="%2$d" viewBox="0 0 32 32" aria-hidden="true" focusable="false">'
		. '<circle cx="16" cy="16" r="15" fill="currentColor"/>'
		. '<ellipse cx="16" cy="16" rx="11" ry="4.2" fill="none" stroke="#6FD0EA" stroke-width="1.8"/>'
		. '<ellipse cx="16" cy="16" rx="11" ry="4.2" fill="none" stroke="#FF8D68" stroke-width="1.8" transform="rotate(60 16 16)"/>'
		. '<circle cx="16" cy="16" r="2.6" fill="#fff"/></svg>',
		esc_attr( $class ),
		$size
	);
}

/**
 * Site name for the logo; the part after the last dot (".ua") gets an accent colour.
 */
function scienceua_logo_name(): string {
	$name = trim( (string) get_bloginfo( 'name' ) );
	$pos  = strrpos( $name, '.' );
	if ( false === $pos || 0 === $pos ) {
		return scienceua_safe_title( $name );
	}
	return scienceua_safe_title( substr( $name, 0, $pos ) ) . '<i>' . scienceua_safe_title( substr( $name, $pos ) ) . '</i>';
}

/**
 * Home heading parts: the site name and the tagline continuing the sentence.
 *
 * @return array{name: string, tagline: string}
 */
function scienceua_home_title(): array {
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
function scienceua_sections_list(): array {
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
function scienceua_home_sections(): array {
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

	foreach ( scienceua_sections_list() as $term ) {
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
 * Fill for "Read next": the same rubric first, then the newest from anywhere.
 *
 * @return WP_Post[]
 */
function scienceua_read_next( int $post_id, ?WP_Term $cat, int $count = 3 ): array {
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

function scienceua_archive_title(): string {
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}
	if ( is_author() ) {
		return (string) get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
	}
	return __( 'Матеріали', 'scienceua' );
}

function scienceua_pagination(): void {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( '← Новіші', 'scienceua' ),
			'next_text'          => __( 'Старші матеріали →', 'scienceua' ),
			'screen_reader_text' => __( 'Сторінки', 'scienceua' ),
			'aria_label'         => __( 'Сторінки', 'scienceua' ),
			'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Сторінка', 'scienceua' ) . ' </span>',
		)
	);
}
