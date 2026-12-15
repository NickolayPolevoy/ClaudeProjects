<?php
/**
 * Customizer: розділ «Контакти та соцмережі», опис головної і вивід контактів.
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Поля соцмереж: ключ theme_mod => підпис.
 */
function hardwareua_social_fields(): array {
	return array(
		'telegram'  => __( 'Telegram', 'hardwareua' ),
		'youtube'   => __( 'YouTube', 'hardwareua' ),
		'instagram' => __( 'Instagram', 'hardwareua' ),
		'facebook'  => __( 'Facebook', 'hardwareua' ),
		'x'         => __( 'X', 'hardwareua' ),
		'tiktok'    => __( 'TikTok', 'hardwareua' ),
	);
}

function hardwareua_customize_register( WP_Customize_Manager $wp_customize ): void {
	// Опис головної для пошуковиків і прев'ю в соцмережах (Властивості сайту). Порожньо — короткий опис сайту.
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
			'label'       => __( 'Опис головної для пошуковиків', 'hardwareua' ),
			'description' => __( '120–160 знаків: про що сайт і для кого. Порожньо — використовується короткий опис.', 'hardwareua' ),
			'section'     => 'title_tagline',
			'type'        => 'textarea',
			'priority'    => 15,
		)
	);

	$wp_customize->add_section(
		'hardwareua_contacts',
		array(
			'title'       => __( 'Контакти та соцмережі', 'hardwareua' ),
			'description' => __( 'Порожнє поле на сайті не виводиться.', 'hardwareua' ),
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
			'label'   => __( 'Пошта', 'hardwareua' ),
			'section' => 'hardwareua_contacts',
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
			'label'   => __( 'Телефон', 'hardwareua' ),
			'section' => 'hardwareua_contacts',
			'type'    => 'tel',
		)
	);

	foreach ( hardwareua_social_fields() as $key => $label ) {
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
				/* translators: %s: назва соцмережі. */
				'label'   => sprintf( __( '%s — адреса', 'hardwareua' ), $label ),
				'section' => 'hardwareua_contacts',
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
			'label'   => __( 'Своє посилання — підпис', 'hardwareua' ),
			'section' => 'hardwareua_contacts',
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
			'label'   => __( 'Своє посилання — адреса', 'hardwareua' ),
			'section' => 'hardwareua_contacts',
			'type'    => 'url',
		)
	);
}
add_action( 'customize_register', 'hardwareua_customize_register' );

/**
 * Розмітка списку контактів і соцмереж. Лише заповнені поля; порожній рядок, якщо немає жодного.
 */
function hardwareua_contacts(): string {
	$items    = array();
	$new_tab  = esc_html__( '(відкриється в новій вкладці)', 'hardwareua' );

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

	foreach ( hardwareua_social_fields() as $key => $label ) {
		$url = (string) get_theme_mod( $key, '' );
		if ( '' === $url ) {
			continue;
		}
		$items[] = sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span class="screen-reader-text"> %3$s</span></a>',
			esc_url( $url ),
			esc_html( $label ),
			$new_tab
		);
	}

	$extra_url   = (string) get_theme_mod( 'extra_url', '' );
	$extra_label = trim( (string) get_theme_mod( 'extra_label', '' ) );
	if ( '' !== $extra_url ) {
		$items[] = sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span class="screen-reader-text"> %3$s</span></a>',
			esc_url( $extra_url ),
			esc_html( '' !== $extra_label ? $extra_label : (string) wp_parse_url( $extra_url, PHP_URL_HOST ) ),
			$new_tab
		);
	}

	if ( ! $items ) {
		return '';
	}

	// Частини вже екрановані вище.
	return '<ul class="contacts"><li>' . implode( '</li><li>', $items ) . '</li></ul>';
}
