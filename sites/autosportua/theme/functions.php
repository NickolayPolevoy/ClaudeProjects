<?php
/**
 * Setup and assets for the Pit Lane theme.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/hardening.php';

/**
 * Category slugs in homepage section order.
 *
 * @return string[]
 */
function autosportua_theme_category_slugs() {
	return array(
		'formula-1',
		'ralli',
		'motosport',
		'kuzovnye-gonki',
		'karting',
	);
}

/**
 * Register theme supports and the primary menu.
 */
function autosportua_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	add_image_size( 'autosportua_hero', 1200, 750, true );
	add_image_size( 'autosportua_card', 800, 500, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'autosportua-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'autosportua_theme_setup' );

/**
 * Enqueue the theme stylesheet, layout, and the small header script.
 */
function autosportua_theme_assets() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'autosportua-theme-base', get_stylesheet_uri(), array(), $version );
	wp_enqueue_style(
		'autosportua-theme-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'autosportua-theme-base' ),
		$version
	);
	wp_enqueue_script(
		'autosportua-theme-site',
		get_template_directory_uri() . '/assets/js/site.js',
		array(),
		$version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'autosportua_theme_assets' );

/**
 * Russian month name for a post date. The site copy stays Russian even if the admin locale does not.
 *
 * @param bool $short Use a three-letter month.
 * @return string
 */
function autosportua_theme_format_date( $short = false ) {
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
	$short_months = array(
		1  => 'янв',
		2  => 'фев',
		3  => 'мар',
		4  => 'апр',
		5  => 'мая',
		6  => 'июн',
		7  => 'июл',
		8  => 'авг',
		9  => 'сен',
		10 => 'окт',
		11 => 'ноя',
		12 => 'дек',
	);

	$day   = (int) get_the_date( 'j' );
	$month = (int) get_the_date( 'n' );
	$year  = get_the_date( 'Y' );

	if ( $short ) {
		return $day . ' ' . $short_months[ $month ];
	}

	return $day . ' ' . $months[ $month ] . ', ' . $year;
}

/**
 * Heading text as numeric character references.
 *
 * The live-link tunnel rewrites HTML in byte chunks. A chunk boundary inside
 * an h1 can split one UTF-8 character and replace each half with U+FFFD.
 * ASCII references have no multibyte sequence for that split to land in.
 *
 * @param string $title Plain title.
 * @return string
 */
function autosportua_theme_title_html( $title ) {
	$safe = esc_html( $title );

	return mb_encode_numericentity( $safe, array( 0x80, 0x10FFFF, 0, 0xFFFFFF ), 'UTF-8' );
}

/**
 * First letter of a name, for the author mark.
 *
 * @param string $name Display name.
 * @return string
 */
function autosportua_theme_initial( $name ) {
	$letter = mb_substr( (string) $name, 0, 1, 'UTF-8' );
	return mb_strtoupper( $letter, 'UTF-8' );
}

/**
 * Featured image, or a flat fallback when a post has none yet.
 *
 * @param string $size Registered image size.
 */
function autosportua_theme_picture( $size ) {
	static $kept_home_hero = false;

	if ( has_post_thumbnail() ) {
		$attr = array();
		// Alt comes from the media library; the story title only stands in for an empty one.
		if ( '' === trim( (string) get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ) ) ) {
			$attr['alt'] = get_the_title();
		}

		// The first home hero is the LCP image. Leave its loading attribute to WordPress.
		$keep_eager = is_front_page() && 'autosportua_hero' === $size && ! $kept_home_hero;
		if ( $keep_eager ) {
			$kept_home_hero = true;
		} else {
			$attr['loading'] = 'lazy';
		}

		the_post_thumbnail( $size, $attr );
		return;
	}

	echo '<span class="picture-fallback">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
}

/**
 * Category label. A span, so it can sit inside a card link.
 */
function autosportua_theme_badge() {
	$cats = get_the_category();
	if ( empty( $cats ) ) {
		return;
	}

	echo '<span class="badge">' . esc_html( $cats[0]->name ) . '</span>';
}

/**
 * Author and date. The author is a link only when it is not already inside another link.
 *
 * @param bool $short       Short month.
 * @param bool $link_author Link the display name to the author archive.
 */
function autosportua_theme_meta( $short = false, $link_author = true ) {
	$author_id = (int) get_the_author_meta( 'ID' );
	$name      = get_the_author();

	echo '<span class="meta">';
	if ( $link_author && $author_id ) {
		echo '<a class="meta__author" href="' . esc_url( get_author_posts_url( $author_id ) ) . '">' . esc_html( $name ) . '</a>';
	} else {
		echo '<span class="meta__author">' . esc_html( $name ) . '</span>';
	}
	echo '<span class="meta__dot" aria-hidden="true">·</span>';
	echo '<time datetime="' . esc_attr( get_the_date( DATE_W3C ) ) . '">' . esc_html( autosportua_theme_format_date( $short ) ) . '</time>';
	echo '</span>';
}

/**
 * Menu used until a Primary menu is assigned.
 */
function autosportua_theme_fallback_menu() {
	echo '<ul class="menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Главная', 'autosportua-theme' ) . '</a></li>';

	foreach ( autosportua_theme_category_slugs() as $slug ) {
		$term = get_category_by_slug( $slug );
		if ( ! $term ) {
			continue;
		}
		echo '<li><a href="' . esc_url( get_category_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></li>';
	}

	echo '</ul>';
}

/**
 * Drop duplicate menu-item ids. The same menu is printed in the bar and the mobile panel.
 *
 * @param string $id   Item id.
 * @param object $item Menu item.
 * @param object $args Menu args.
 * @return string
 */
function autosportua_theme_menu_item_id( $id, $item, $args ) {
	unset( $item );
	if ( ! empty( $args->autosportua_plain ) ) {
		return '';
	}
	return $id;
}
add_filter( 'nav_menu_item_id', 'autosportua_theme_menu_item_id', 10, 3 );

/**
 * Primary navigation markup, used in the bar and in the mobile panel.
 */
function autosportua_theme_primary_nav() {
	wp_nav_menu(
		array(
			'theme_location'    => 'primary',
			'container'         => false,
			'menu_class'        => 'menu',
			'fallback_cb'       => 'autosportua_theme_fallback_menu',
			'depth'             => 1,
			'autosportua_plain' => true,
		)
	);
}

/**
 * Drop the English archive prefix so the heading is the category or author name.
 *
 * @param string $title Archive title.
 * @return string
 */
function autosportua_theme_archive_title( $title ) {
	if ( is_category() ) {
		return single_cat_title( '', false );
	}

	if ( is_author() ) {
		$author = get_queried_object();
		if ( $author && isset( $author->display_name ) ) {
			return $author->display_name;
		}
	}

	return $title;
}
add_filter( 'get_the_archive_title', 'autosportua_theme_archive_title' );

/**
 * Keep the browser title in Russian on the search page.
 *
 * @param array $parts Document title parts.
 * @return array
 */
function autosportua_theme_document_title( $parts ) {
	if ( is_search() ) {
		$parts['title'] = sprintf(
			/* translators: %s: search query. */
			__( 'Поиск: %s', 'autosportua-theme' ),
			get_search_query()
		);
	}

	return $parts;
}
add_filter( 'document_title_parts', 'autosportua_theme_document_title' );

/**
 * Keep excerpts short on the cards.
 *
 * @return int
 */
function autosportua_theme_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'autosportua_theme_excerpt_length' );

/**
 * Ellipsis instead of the default bracketed more-text.
 *
 * @return string
 */
function autosportua_theme_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'autosportua_theme_excerpt_more' );
