<?php
/**
 * Customizer: раздел «Контакты и соцсети» и вывод контактов в подвале.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Поля соцсетей: ключ theme_mod => название.
 *
 * @return array<string,string>
 */
function autosportua_theme_social_fields() {
	return array(
		'telegram'  => 'Telegram',
		'youtube'   => 'YouTube',
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'x'         => 'X',
		'tiktok'    => 'TikTok',
	);
}

/**
 * Register the section and its fields.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function autosportua_theme_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'autosportua_contacts',
		array(
			'title'       => __( 'Контакты и соцсети', 'autosportua-theme' ),
			'description' => __( 'Пустое поле на сайте не выводится.', 'autosportua-theme' ),
			'priority'    => 130,
		)
	);

	$fields = array(
		'email' => array( __( 'Почта', 'autosportua-theme' ), 'email', 'sanitize_email' ),
		'phone' => array( __( 'Телефон', 'autosportua-theme' ), 'tel', 'sanitize_text_field' ),
	);
	foreach ( autosportua_theme_social_fields() as $key => $label ) {
		/* translators: %s: network name. */
		$fields[ $key ] = array( sprintf( __( '%s — адрес', 'autosportua-theme' ), $label ), 'url', 'esc_url_raw' );
	}
	$fields['extra_label'] = array( __( 'Своя ссылка — подпись', 'autosportua-theme' ), 'text', 'sanitize_text_field' );
	$fields['extra_url']   = array( __( 'Своя ссылка — адрес', 'autosportua-theme' ), 'url', 'esc_url_raw' );

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => '',
				'sanitize_callback' => $field[2],
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $field[0],
				'section' => 'autosportua_contacts',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'autosportua_theme_customize_register' );

/**
 * Filled contacts plus the RSS feed.
 *
 * @return string Escaped list markup.
 */
function autosportua_theme_contacts() {
	$items   = array();
	$new_tab = '<span class="screen-reader-text"> ' . esc_html__( '(откроется в новой вкладке)', 'autosportua-theme' ) . '</span>';

	$email = sanitize_email( (string) get_theme_mod( 'email', '' ) );
	if ( $email && is_email( $email ) ) {
		$items[] = '<a href="' . esc_url( 'mailto:' . antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a>';
	}

	$phone = trim( (string) get_theme_mod( 'phone', '' ) );
	$tel   = preg_replace( '/[^0-9+]/', '', $phone );
	if ( $phone && $tel ) {
		$items[] = '<a href="' . esc_url( 'tel:' . $tel, array( 'tel' ) ) . '">' . esc_html( $phone ) . '</a>';
	}

	$links = array();
	foreach ( autosportua_theme_social_fields() as $key => $label ) {
		$links[] = array( (string) get_theme_mod( $key, '' ), $label );
	}
	$extra_url = (string) get_theme_mod( 'extra_url', '' );
	$extra     = trim( (string) get_theme_mod( 'extra_label', '' ) );
	$links[]   = array( $extra_url, '' !== $extra ? $extra : (string) wp_parse_url( $extra_url, PHP_URL_HOST ) );

	foreach ( $links as $link ) {
		if ( '' === $link[0] ) {
			continue;
		}
		$items[] = '<a href="' . esc_url( $link[0] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $link[1] ) . $new_tab . '</a>';
	}

	$items[] = '<a href="' . esc_url( get_feed_link() ) . '">RSS</a>';

	return '<ul class="contacts"><li>' . implode( '</li><li>', $items ) . '</li></ul>';
}
