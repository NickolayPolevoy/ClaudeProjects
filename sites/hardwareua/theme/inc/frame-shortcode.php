<?php
/**
 * Шорткод [external_frame url="" title="" caption="" ratio="16/9"].
 *
 * Вбудовує чужий сервіс лише з дозволеного хоста. Тема не вантажить
 * чужих скриптів: єдиний зовнішній запит — src самого iframe.
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Дозволені хости. Піддомени дозволеного хоста теж приймаються.
 */
function hardwareua_frame_hosts(): array {
	$hosts = apply_filters( 'hardwareua_frame_hosts', array( 'deepstatemap.live' ) );
	return array_values( array_filter( array_map( 'strtolower', array_map( 'strval', (array) $hosts ) ) ) );
}

function hardwareua_frame_host_allowed( string $host ): bool {
	$host = strtolower( rtrim( $host, '.' ) );
	if ( '' === $host ) {
		return false;
	}
	foreach ( hardwareua_frame_hosts() as $allowed ) {
		if ( $host === $allowed || str_ends_with( $host, '.' . $allowed ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Повідомлення для редактора; гість не бачить нічого.
 */
function hardwareua_frame_notice( string $message ): string {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return '';
	}
	return '<p class="frame-notice">' . esc_html( $message ) . '</p>';
}

function hardwareua_external_frame_shortcode( $atts ): string {
	$atts = shortcode_atts(
		array(
			'url'     => '',
			'title'   => '',
			'caption' => '',
			'ratio'   => '16/9',
		),
		$atts,
		'external_frame'
	);

	$url   = trim( (string) $atts['url'] );
	$title = trim( (string) $atts['title'] );

	if ( '' === $url || '' === $title ) {
		return hardwareua_frame_notice( __( 'Для external_frame потрібні атрибути url і title.', 'hardwareua' ) );
	}

	$scheme = strtolower( (string) wp_parse_url( $url, PHP_URL_SCHEME ) );
	$host   = (string) wp_parse_url( $url, PHP_URL_HOST );

	if ( 'https' !== $scheme ) {
		return hardwareua_frame_notice( __( 'Вбудовування можливе лише за адресою https://.', 'hardwareua' ) );
	}

	if ( ! hardwareua_frame_host_allowed( $host ) ) {
		return hardwareua_frame_notice(
			/* translators: %s: адреса з шорткоду. */
			sprintf( __( 'Адреса %s не входить до списку дозволених для вбудовування.', 'hardwareua' ), $host ? $host : $url )
		);
	}

	$ratio = preg_match( '#^\s*(\d{1,4})\s*/\s*(\d{1,4})\s*$#', (string) $atts['ratio'], $m ) && (int) $m[1] > 0 && (int) $m[2] > 0
		? (int) $m[1] . ' / ' . (int) $m[2]
		: '16 / 9';

	$caption = '';
	if ( '' !== trim( (string) $atts['caption'] ) ) {
		$allowed = array(
			'a'      => array(
				'href'   => true,
				'target' => true,
				'rel'    => true,
			),
			'strong' => array(),
			'em'     => array(),
			'br'     => array(),
			'code'   => array(),
		);
		$caption = '<figcaption>' . wp_kses( (string) $atts['caption'], $allowed ) . '</figcaption>';
	}

	return sprintf(
		'<figure class="external-frame"><div class="external-frame__box" style="aspect-ratio: %1$s"><iframe src="%2$s" title="%3$s" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" sandbox="allow-scripts allow-same-origin allow-popups" allowfullscreen></iframe></div>%4$s</figure>',
		esc_attr( $ratio ),
		esc_url( $url, array( 'https' ) ),
		esc_attr( $title ),
		$caption
	);
}
add_shortcode( 'external_frame', 'hardwareua_external_frame_shortcode' );
