<?php
/**
 * Собрать <тема>/languages/*.po в .mo классами pomo из WordPress и показать непереведённые строки темы.
 * Нужен теме с двумя языками (brief.md → «Два языка»); msgfmt не требуется.
 *
 * Запуск: wpx.ps1 -Site <сайт> eval-file <абс. путь>/build_mo.php <абс. путь к sites/<сайт>/theme>
 * Text domain берётся из style.css. Проверяются вызовы __, _e, esc_html__, esc_html_e, esc_attr__, esc_attr_e
 * со строкой в одинарных кавычках; _n, _x и строки в переменных не проверяются.
 */

require_once ABSPATH . WPINC . '/pomo/po.php';
require_once ABSPATH . WPINC . '/pomo/mo.php';

$theme = rtrim( str_replace( '\\', '/', $args[0] ?? '' ), '/' );
if ( ! is_readable( "$theme/style.css" ) ) {
	WP_CLI::error( "нет $theme/style.css" );
}
if ( ! preg_match( '/^\s*Text Domain:\s*(\S+)/mi', file_get_contents( "$theme/style.css" ), $header ) ) {
	WP_CLI::error( 'в style.css нет Text Domain' );
}
$domain = $header[1];

$used  = array();
$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $theme, FilesystemIterator::SKIP_DOTS ) );
foreach ( $files as $file ) {
	if ( 'php' !== $file->getExtension() ) {
		continue;
	}
	preg_match_all(
		"/(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(\s*'((?:[^'\\\\]|\\\\.)*)',\s*'" . preg_quote( $domain, '/' ) . "'/u",
		file_get_contents( $file->getPathname() ),
		$m
	);
	foreach ( $m[1] as $string ) {
		$used[ stripslashes( $string ) ] = true;
	}
}

$sources = glob( "$theme/languages/*.po" );
if ( ! $sources ) {
	WP_CLI::error( "нет $theme/languages/*.po (строк в коде: " . count( $used ) . ')' );
}
$failed = false;
foreach ( $sources as $source ) {
	$name = basename( $source, '.po' );
	$po   = new PO();
	if ( ! $po->import_from_file( $source ) ) {
		WP_CLI::error( "$name.po не разобран" );
	}
	$mo          = new MO();
	$mo->headers = $po->headers;
	$mo->entries = $po->entries;
	if ( ! $mo->export_to_file( "$theme/languages/$name.mo" ) ) {
		WP_CLI::error( "$name.mo не записан" );
	}
	$missing = array();
	foreach ( array_keys( $used ) as $string ) {
		if ( empty( $po->entries[ $string ]->translations[0] ) ) {
			$missing[] = $string;
		}
	}
	WP_CLI::log( "$name: строк в коде " . count( $used ) . ', в po ' . count( $po->entries ) . ', без перевода ' . count( $missing ) );
	if ( $missing ) {
		$failed = true;
		WP_CLI::log( 'НЕТ ПЕРЕВОДА: ' . implode( ' | ', $missing ) );
	}
}
if ( $failed ) {
	WP_CLI::halt( 1 );
}
