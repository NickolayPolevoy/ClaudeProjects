<?php
/**
 * Shortcode [external_frame url="" title="" caption="" ratio="16/9"].
 *
 * Embeds a third-party service only from an allowed host. The theme loads no third-party scripts:
 * the only outside request is the iframe src.
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allowed hosts. Subdomains of an allowed host are accepted too.
 */
function scienceua_frame_hosts(): array {
	$hosts = apply_filters( 'scienceua_frame_hosts', array( 'deepstatemap.live' ) );
	return array_values( array_filter( array_map( 'strtolower', array_map( 'strval', (array) $hosts ) ) ) );
}

function scienceua_frame_host_allowed( string $host ): bool {
	$host = strtolower( rtrim( $host, '.' ) );
	if ( '' === $host ) {
		return false;
	}
	foreach ( scienceua_frame_hosts() as $allowed ) {
		if ( $host === $allowed || str_ends_with( $host, '.' . $allowed ) ) {
			return true;
		}
	}
	return false;
}

/**
 * A note for editors; guests see nothing.
 */
function scienceua_frame_notice( string $message ): string {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return '';
	}
	return '<p class="frame-notice">' . esc_html( $message ) . '</p>';
}

function scienceua_external_frame_shortcode( $atts ): string {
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
		return scienceua_frame_notice( __( 'Для external_frame потрібні і url, і title.', 'scienceua' ) );
	}

	$scheme = strtolower( (string) wp_parse_url( $url, PHP_URL_SCHEME ) );
	$host   = (string) wp_parse_url( $url, PHP_URL_HOST );

	if ( 'https' !== $scheme ) {
		return scienceua_frame_notice( __( 'Вбудовувати можна лише адреси https://.', 'scienceua' ) );
	}

	if ( ! scienceua_frame_host_allowed( $host ) ) {
		return scienceua_frame_notice(
			/* translators: %s: host from the shortcode. */
			sprintf( __( 'Адреси %s немає у списку дозволених для вбудовування.', 'scienceua' ), $host ? $host : $url )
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
add_shortcode( 'external_frame', 'scienceua_external_frame_shortcode' );
