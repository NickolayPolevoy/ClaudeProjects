<?php
/**
 * Customizer: the home page intro, the section "Контакты и соцсети" and its output.
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Social fields: theme_mod key => label.
 */
function sonnet_tattooua_social_fields(): array {
	return array(
		'telegram'  => 'Telegram',
		'youtube'   => 'YouTube',
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'x'         => 'X',
		'tiktok'    => 'TikTok',
	);
}

function sonnet_tattooua_home_intro_default(): string {
	return __( 'Помогаем разобраться в стилях, подготовить идею для мастера и понять, откуда взялись знакомые рисунки.', 'sonnet-tattooua' );
}

function sonnet_tattooua_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		'sonnet_tattooua_home',
		array(
			'title'    => __( 'Главная страница', 'sonnet-tattooua' ),
			'priority' => 120,
		)
	);
	$wp_customize->add_setting(
		'home_intro',
		array(
			'default'           => sonnet_tattooua_home_intro_default(),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'home_intro',
		array(
			'label'       => __( 'Вводный текст под заголовком', 'sonnet-tattooua' ),
			'description' => __( 'Пустое поле не выводится.', 'sonnet-tattooua' ),
			'section'     => 'sonnet_tattooua_home',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_section(
		'sonnet_tattooua_contacts',
		array(
			'title'       => __( 'Контакты и соцсети', 'sonnet-tattooua' ),
			'description' => __( 'Пустые поля на сайте не выводятся.', 'sonnet-tattooua' ),
			'priority'    => 130,
		)
	);

	// key => array( label, control type, sanitize callback ).
	$fields = array(
		'email' => array( __( 'Электронная почта', 'sonnet-tattooua' ), 'email', 'sanitize_email' ),
		'phone' => array( __( 'Телефон', 'sonnet-tattooua' ), 'tel', 'sanitize_text_field' ),
	);
	foreach ( sonnet_tattooua_social_fields() as $key => $label ) {
		/* translators: %s: network name. */
		$fields[ $key ] = array( sprintf( __( 'Ссылка: %s', 'sonnet-tattooua' ), $label ), 'url', 'esc_url_raw' );
	}
	$fields['extra_label'] = array( __( 'Своя ссылка: подпись', 'sonnet-tattooua' ), 'text', 'sanitize_text_field' );
	$fields['extra_url']   = array( __( 'Своя ссылка: адрес', 'sonnet-tattooua' ), 'url', 'esc_url_raw' );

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
				'section' => 'sonnet_tattooua_contacts',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'sonnet_tattooua_customize_register' );

/**
 * Escaped <li> items for filled fields only; an empty string when there are none.
 */
function sonnet_tattooua_contact_items(): string {
	$items   = array();
	$new_tab = esc_html__( '(откроется в новой вкладке)', 'sonnet-tattooua' );
	$link    = '<li><a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span class="screen-reader-text"> %3$s</span></a></li>';

	$email = sanitize_email( (string) get_theme_mod( 'email', '' ) );
	if ( $email && is_email( $email ) ) {
		$items[] = sprintf( '<li><a href="%1$s">%2$s</a></li>', esc_url( 'mailto:' . antispambot( $email ) ), esc_html( antispambot( $email ) ) );
	}

	$phone = trim( (string) get_theme_mod( 'phone', '' ) );
	$tel   = preg_replace( '/[^0-9+]/', '', $phone );
	if ( $phone && $tel ) {
		$items[] = sprintf( '<li><a href="%1$s">%2$s</a></li>', esc_url( 'tel:' . $tel, array( 'tel' ) ), esc_html( $phone ) );
	}

	foreach ( sonnet_tattooua_social_fields() as $key => $label ) {
		$url = (string) get_theme_mod( $key, '' );
		if ( '' !== $url ) {
			$items[] = sprintf( $link, esc_url( $url ), esc_html( $label ), $new_tab );
		}
	}

	$extra_url = (string) get_theme_mod( 'extra_url', '' );
	if ( '' !== $extra_url ) {
		$label   = trim( (string) get_theme_mod( 'extra_label', '' ) );
		$items[] = sprintf( $link, esc_url( $extra_url ), esc_html( '' !== $label ? $label : (string) wp_parse_url( $extra_url, PHP_URL_HOST ) ), $new_tab );
	}

	return implode( '', $items );
}
