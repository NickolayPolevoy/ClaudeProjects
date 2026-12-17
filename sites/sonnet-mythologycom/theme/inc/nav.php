<?php
/**
 * Header menu fallback built from real pages.
 *
 * @package sonnet-mythology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Rubric items in the header menu get the colour slot class of their category (the dot before the label).
 */
function sonnet_mythology_menu_item_classes( array $classes, $item ): array {
	if ( 'taxonomy' === $item->type && 'category' === $item->object ) {
		$term = get_term( (int) $item->object_id, 'category' );
		if ( $term instanceof WP_Term ) {
			$classes[] = 'is-rubric';
			$classes[] = 'c-' . sonnet_mythology_category_slot( $term );
		}
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'sonnet_mythology_menu_item_classes', 10, 2 );

function sonnet_mythology_fallback_menu( array $args = array() ): void {
	$pages = wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
			'echo'     => false,
		)
	);
	if ( ! $pages ) {
		return;
	}
	$class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'menu';
	printf( '<ul class="%1$s">%2$s</ul>', esc_attr( $class ), $pages ); // wp_list_pages() returns escaped markup.
}
