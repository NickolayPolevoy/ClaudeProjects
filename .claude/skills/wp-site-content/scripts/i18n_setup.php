<?php
/**
 * Два и больше языков на сайте (Polylang): создать языки из site.json → languages и настроить плагин.
 * Нужен один раз, до import.php; повторный запуск безопасен.
 *
 * Запуск (через wpx.ps1), после него — обязательно rewrite flush отдельной командой:
 *   wpx.ps1 -Site <сайт> eval-file <путь>/i18n_setup.php <путь к sites/<сайт>> --user=1
 *   wpx.ps1 -Site <сайт> rewrite flush
 *
 * site.json → languages: [{"slug":"uk","locale":"uk","name":"Українська","flag":"ua","default":true}, …]
 * (locale — локаль WordPress; язык по умолчанию живёт без префикса, остальные — на /<slug>/).
 */

$site_dir = rtrim( str_replace( '\\', '/', $args[0] ?? '' ), '/' );
$manifest = is_readable( $site_dir . '/site.json' ) ? json_decode( file_get_contents( $site_dir . '/site.json' ), true ) : null;
if ( empty( $manifest['languages'] ) ) {
	WP_CLI::error( 'В site.json нет languages' );
}
if ( ! function_exists( 'PLL' ) ) {
	WP_CLI::error( 'Polylang не активен: wpx.ps1 -Site <сайт> plugin install polylang --activate' );
}

$default = '';
foreach ( array_values( $manifest['languages'] ) as $order => $lang ) {
	if ( ! empty( $lang['default'] ) ) {
		$default = $lang['slug'];
	}
	if ( PLL()->model->languages->get( $lang['slug'] ) ) {
		continue;
	}
	$res = PLL()->model->languages->add(
		array(
			'slug'       => $lang['slug'],
			'locale'     => $lang['locale'],
			'name'       => $lang['name'],
			'flag'       => $lang['flag'] ?? null,
			'term_group' => $order,
		)
	);
	if ( is_wp_error( $res ) ) {
		WP_CLI::error( "{$lang['slug']}: " . implode( '; ', $res->get_error_messages() ) );
	}
	WP_CLI::log( "язык создан: {$lang['slug']} ({$lang['locale']})" );
}
if ( '' === $default ) {
	WP_CLI::error( 'site.json → languages: ни у одного языка нет "default": true' );
}

$options = array(
	'default_lang'  => $default,
	'hide_default'  => true,  // язык по умолчанию без префикса
	'force_lang'    => 1,     // язык в пути: /ru/…
	'rewrite'       => true,  // /ru/, а не /language/ru/
	'redirect_lang' => false,
	'browser'       => false, // без редиректа по языку браузера: посетитель выбирает сам
	'media_support' => true,  // у картинки свой alt на каждом языке
);
foreach ( $options as $key => $value ) {
	PLL()->options[ $key ] = $value;
}
PLL()->options->save();

// Всё, что уже было в базе без языка (стандартные записи, рубрика), относится к языку по умолчанию.
PLL()->model->clean_languages_cache();
PLL()->model->set_language_in_mass( PLL()->model->languages->get( $default ) );

WP_CLI::success( "Polylang настроен, язык по умолчанию: $default. Теперь: wpx … rewrite flush" );
