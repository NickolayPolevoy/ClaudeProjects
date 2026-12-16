<?php
/**
 * Header menu fallback built from real pages.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sonnet_cookingua_fallback_menu( array $args = array() ): void {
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
