<?php
/**
 * Customizer: секция «Контакты и соцсети» и вывод контактов.
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Поля соцсетей: ключ theme_mod => подпись.
 */
function musicworldua_social_fields(): array {
	return array(
		'telegram'  => __( 'Telegram', 'musicworldua' ),
		'youtube'   => __( 'YouTube', 'musicworldua' ),
		'instagram' => __( 'Instagram', 'musicworldua' ),
		'facebook'  => __( 'Facebook', 'musicworldua' ),
		'x'         => __( 'X', 'musicworldua' ),
		'tiktok'    => __( 'TikTok', 'musicworldua' ),
	);
}

function musicworldua_customize_register( WP_Customize_Manager $wp_customize ): void {
	// Описание главной для поисковиков и превью в соцсетях (Свойства сайта). Пусто — берётся краткое описание сайта.
	$wp_customize->add_setting(
		'home_description',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'home_description',
		array(
			'label'       => __( 'Описание главной для поисковиков', 'musicworldua' ),
			'description' => __( '120–160 знаков: о чём сайт и для кого. Пусто — используется краткое описание.', 'musicworldua' ),
			'section'     => 'title_tagline',
			'type'        => 'textarea',
			'priority'    => 15,
		)
	);

	$wp_customize->add_section(
		'musicworldua_contacts',
		array(
			'title'       => __( 'Контакты и соцсети', 'musicworldua' ),
			'description' => __( 'Пустое поле на сайте не выводится.', 'musicworldua' ),
			'priority'    => 130,
		)
	);

	$wp_customize->add_setting(
		'email',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'email',
		array(
			'label'   => __( 'Почта', 'musicworldua' ),
			'section' => 'musicworldua_contacts',
			'type'    => 'email',
		)
	);

	$wp_customize->add_setting(
		'phone',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'phone',
		array(
			'label'   => __( 'Телефон', 'musicworldua' ),
			'section' => 'musicworldua_contacts',
			'type'    => 'tel',
		)
	);

	foreach ( musicworldua_social_fields() as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				/* translators: %s: название соцсети. */
				'label'   => sprintf( __( '%s — адрес', 'musicworldua' ), $label ),
				'section' => 'musicworldua_contacts',
				'type'    => 'url',
			)
		);
	}

	$wp_customize->add_setting(
		'extra_label',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'extra_label',
		array(
			'label'   => __( 'Своя ссылка — подпись', 'musicworldua' ),
			'section' => 'musicworldua_contacts',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'extra_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'extra_url',
		array(
			'label'   => __( 'Своя ссылка — адрес', 'musicworldua' ),
			'section' => 'musicworldua_contacts',
			'type'    => 'url',
		)
	);
}
add_action( 'customize_register', 'musicworldua_customize_register' );

/**
 * Разметка списка контактов и соцсетей. Только заполненные поля; пустая строка, если нет ни одного.
 */
function musicworldua_contacts(): string {
	$items = array();

	$email = sanitize_email( (string) get_theme_mod( 'email', '' ) );
	if ( $email && is_email( $email ) ) {
		$items[] = sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( 'mailto:' . antispambot( $email ) ),
			esc_html( antispambot( $email ) )
		);
	}

	$phone = trim( (string) get_theme_mod( 'phone', '' ) );
	$tel   = preg_replace( '/[^0-9+]/', '', $phone );
	if ( $phone && $tel ) {
		$items[] = sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( 'tel:' . $tel, array( 'tel' ) ),
			esc_html( $phone )
		);
	}

	foreach ( musicworldua_social_fields() as $key => $label ) {
		$url = (string) get_theme_mod( $key, '' );
		if ( '' === $url ) {
			continue;
		}
		$items[] = sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span class="screen-reader-text"> %3$s</span></a>',
			esc_url( $url ),
			esc_html( $label ),
			esc_html__( '(откроется в новой вкладке)', 'musicworldua' )
		);
	}

	$extra_url   = (string) get_theme_mod( 'extra_url', '' );
	$extra_label = trim( (string) get_theme_mod( 'extra_label', '' ) );
	if ( '' !== $extra_url ) {
		$items[] = sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span class="screen-reader-text"> %3$s</span></a>',
			esc_url( $extra_url ),
			esc_html( '' !== $extra_label ? $extra_label : (string) wp_parse_url( $extra_url, PHP_URL_HOST ) ),
			esc_html__( '(откроется в новой вкладке)', 'musicworldua' )
		);
	}

	if ( ! $items ) {
		return '';
	}

	// Части уже экранированы выше.
	return '<ul class="contacts"><li>' . implode( '</li><li>', $items ) . '</li></ul>';
}
