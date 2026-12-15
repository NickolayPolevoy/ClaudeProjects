<?php
/**
 * Меню шапки з підменю: біля пункту-батька — кнопка, що розкриває список.
 * Посилання батька лишається посиланням; кнопка має aria-expanded і aria-controls.
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Hardwareua_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * id пункту верхнього рівня, чиє підменю зараз виводиться.
	 *
	 * @var int
	 */
	private int $parent_id = 0;

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$id      = 'submenu-' . $this->parent_id;
		$output .= sprintf( '<ul class="sub-menu" id="%s">', esc_attr( $id ) );
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item = $data_object;
		parent::start_el( $output, $item, $depth, $args, $current_object_id );
		if ( 0 !== $depth || ! in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
			return;
		}
		$this->parent_id = (int) $item->ID;
		$output         .= sprintf(
			'<button type="button" class="submenu-toggle" aria-expanded="false" aria-controls="%1$s"><span class="screen-reader-text">%2$s</span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg></button>',
			esc_attr( 'submenu-' . $this->parent_id ),
			/* translators: %s: назва пункту меню. */
			esc_html( sprintf( __( 'Розгорнути: %s', 'hardwareua' ), wp_strip_all_tags( $item->title ) ) )
		);
	}
}
