<?php
/**
 * Функции import.php для сайта с несколькими языками (site.json → languages, Polylang).
 * Без languages ни одна из них не вызывается. Языки должны быть созданы: i18n_setup.php.
 */

/** Язык по умолчанию или '' — сайт одноязычный. */
function gdi_default_lang( array $manifest ): string {
	foreach ( (array) ( $manifest['languages'] ?? array() ) as $lang ) {
		if ( ! empty( $lang['default'] ) ) {
			return (string) $lang['slug'];
		}
	}
	return '';
}

/** Остановиться до любых записей, если Polylang не готов. */
function gdi_require_languages( array $manifest ): void {
	if ( ! function_exists( 'pll_insert_post' ) ) {
		WP_CLI::error( 'site.json → languages есть, а Polylang не активен: plugin install polylang --activate, затем i18n_setup.php' );
	}
	$have = pll_languages_list();
	foreach ( (array) $manifest['languages'] as $lang ) {
		if ( ! in_array( $lang['slug'], $have, true ) ) {
			WP_CLI::error( "языка {$lang['slug']} нет в Polylang — сначала i18n_setup.php и rewrite flush" );
		}
	}
}

/** Переводы стандартной рубрики: имя из site.json → translations.<язык>.default_category. */
function gdi_translate_default_category( array $manifest ): void {
	$slug = $manifest['default_category']['slug'] ?? '';
	$base = (int) get_option( 'default_category' );
	foreach ( (array) ( $manifest['translations'] ?? array() ) as $lang => $t ) {
		$id   = (int) pll_get_term( $base, $lang );
		$term = $id ? get_term( $id, 'category' ) : null;
		if ( $term instanceof WP_Term && $id !== $base && '' !== $slug && ! empty( $t['default_category'] ) && str_starts_with( $term->slug, 'uncategorized' ) ) {
			wp_update_term( $id, 'category', array( 'name' => $t['default_category'], 'slug' => "$slug-$lang" ) );
			WP_CLI::log( "стандартная рубрика ($lang): {$t['default_category']}" );
		}
	}
}

/**
 * Копия вложения на другом языке (тот же файл, свой alt и заголовок). Возвращает id или 0.
 */
function gdi_media_translation( int $attachment, string $lang, string $title, string $alt ): int {
	$id = (int) pll_get_post( $attachment, $lang );
	if ( ! $id ) {
		$strings = $GLOBALS['l10n']['pll_string'] ?? null;
		$id      = (int) PLL()->model->post->create_media_translation( $attachment, $lang );
		// Polylang оставляет загруженными строки языка копии, и следующие get_option() вернули бы перевод вместо
		// оригинала (название, описание, настройки Rank Math).
		if ( $strings ) {
			$GLOBALS['l10n']['pll_string'] = $strings;
		} else {
			unset( $GLOBALS['l10n']['pll_string'] );
		}
	}
	if ( ! $id ) {
		return 0;
	}
	if ( '' !== $alt && get_post_meta( $id, '_wp_attachment_image_alt', true ) !== $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $alt ) );
	}
	if ( get_post_field( 'post_title', $id ) !== $title ) {
		wp_update_post( wp_slash( array( 'ID' => $id, 'post_title' => $title ) ) );
	}
	return $id;
}

/**
 * Меню других языков повторяют site.json → menus: рубрики и страницы заменяются их переводами.
 *
 * @param array $terms slug рубрики => язык => slug перевода.
 * @param array $posts slug материала => язык => slug перевода.
 */
function gdi_translated_menu_items( array $items, string $lang, array $terms, array $posts ): array {
	$out = array();
	foreach ( $items as $item ) {
		$child = str_starts_with( $item, '-' ) ? '-' : '';
		[ $kind, $ref ] = explode( ':', ltrim( $item, '-' ), 2 );
		if ( 'cat' === $kind || 'page' === $kind ) {
			$map = 'cat' === $kind ? $terms : $posts;
			if ( empty( $map[ $ref ][ $lang ] ) ) {
				WP_CLI::warning( "меню ($lang): нет перевода для $kind:$ref" );
				continue;
			}
			$ref = $map[ $ref ][ $lang ];
		}
		$out[] = "$child$kind:$ref";
	}
	return $out;
}

/** Запомнить в Polylang, какое меню стоит в области на каком языке. */
function gdi_save_menu_languages( array $by_location ): void {
	$theme = get_option( 'stylesheet' );
	$menus = (array) PLL()->options['nav_menus'];
	foreach ( $by_location as $location => $per_lang ) {
		$menus[ $theme ][ $location ] = $per_lang;
	}
	PLL()->options['nav_menus'] = $menus;
	PLL()->options->save();
}

/**
 * Переводы строк, которые Polylang переводит сам: описание сайта и тексты Rank Math из site.json.
 */
function gdi_translate_strings( array $manifest, bool $rank_math ): void {
	$titles = (array) get_option( 'rank-math-options-titles', array() );
	foreach ( (array) ( $manifest['translations'] ?? array() ) as $lang => $t ) {
		$language = PLL()->model->languages->get( $lang );
		if ( ! $language ) {
			continue;
		}
		$pairs = array();
		if ( ! empty( $t['title'] ) ) {
			$pairs[ (string) get_option( 'blogname' ) ] = $t['title'];
		}
		if ( ! empty( $t['tagline'] ) ) {
			$pairs[ (string) get_option( 'blogdescription' ) ] = $t['tagline'];
		}
		if ( $rank_math ) {
			$strings = (array) ( $t['rank_math']['titles'] ?? array() );
			if ( ! empty( $t['home_description'] ) ) {
				$strings['homepage_description'] = $t['home_description'];
			}
			foreach ( $strings as $key => $value ) {
				if ( ! empty( $titles[ $key ] ) ) {
					$pairs[ (string) $titles[ $key ] ] = $value;
				}
			}
		}
		$mo = new PLL_MO();
		$mo->import_from_db( $language );
		foreach ( $pairs as $original => $translation ) {
			$mo->add_entry( $mo->make_entry( $original, $translation ) );
		}
		$mo->export_to_db( $language );
		WP_CLI::log( "переводы строк ($lang): " . count( $pairs ) );
	}
}
