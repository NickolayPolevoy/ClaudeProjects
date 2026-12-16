<?php
/**
 * Импорт контента сайта из sites/<сайт>/ в базу WordPress. Идемпотентно: всё ищется по slug/login.
 *
 * Запуск (через wpx.ps1):
 *   wpx.ps1 -Site <сайт> eval-file <путь>/import.php <путь к sites/<сайт>> [update] [images] --user=1
 *
 * Что делает:
 *  - часовой пояс сайта из site.json → timezone (timezone_string), если поле есть;
 *  - название сайта из site.json → title (название, изменённое в админке, вернётся к файлу);
 *  - рубрики из texts/_categories.txt (создать или обновить имя/описание);
 *  - авторов из texts/_authors.json (пользователи с ролью author);
 *  - записи и страницы из texts/NN-*.txt; дата в будущем → статус «Запланировано» (future);
 *  - миниатюру из images/<slug>.jpg, если её ещё нет (md5 файла пишется в мета вложения _gdi_source_md5);
 *    с аргументом images — заменяет миниатюру, если images/<slug>.jpg изменился с прошлой загрузки,
 *    а старое вложение удаляет (только если оно этого материала и больше нигде не стоит миниатюрой);
 *  - у существующих материалов по умолчанию сверяет только автора (тексты не переписывает);
 *    с аргументом update после пути — ещё и заголовок, анонс, текст и порядок (дата, статус и картинка не меняются);
 *  - ссылки в тексте: [подпись](/slug/) — внутренняя (от корня сайта), [подпись](https://…) — внешняя;
 *  - SEO — Rank Math (стоит на каждом сайте; нет — предупреждение, SEO-часть пропускается):
 *    настройки по умолчанию ($rm_defaults ниже) + site.json → rank_math.{titles,general,sitemap} поверх них —
 *    в его опции rank-math-options-<группа>; site.json → home_description — в его описание главной;
 *    короткий заголовок вкладки (seo_title: из texts/ или title, если «заголовок — сайт» длиннее 60) — в поле
 *    rank_math_title записи. Уже заполненное rank_math_title (например, из админки) перезаписывается только
 *    с аргументом update; в конце сбрасывает кэш карт сайта Rank Math;
 *  - меню из site.json и назначение на области; описание сайта; иконку сайта из images/_site-icon.png;
 *  - site.json → default_category {slug, name} — переименовать стандартную рубрику, пока она «Uncategorized»;
 *  - site.json → comments (true|false) — default_comment_status и default_ping_status для новых записей;
 *  - site.json → privacy_page (slug страницы) — в «Настройки → Конфиденциальность» (wp_page_for_privacy_policy);
 *  - Rank Math: картинка превью по умолчанию и логотип организации в JSON-LD, если не заданы, — иконка сайта
 *    (иначе у главной, рубрик и авторов нет og:image, а у Organization нет logo).
 *
 * Несколько языков (site.json → languages; Polylang, сначала i18n_setup.php):
 *  - у перевода в texts/ и в _categories.txt поля lang: и translation_of: <slug оригинала>; type, category, author,
 *    date и order перевод берёт у оригинала, картинку — тоже (копия вложения со своим alt);
 *  - _authors.json → translations.<язык>.{display_name, description};
 *  - site.json → translations.<язык>.{tagline, home_description, default_category, rank_math} — переводы строк;
 *  - меню каждого языка строится из site.json → menus с переводами рубрик и страниц.
 */

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$site_dir   = rtrim( str_replace( '\\', '/', $args[0] ?? '' ), '/' );
$update     = in_array( 'update', array_slice( $args, 1 ), true );
$images     = in_array( 'images', array_slice( $args, 1 ), true );
$texts_dir  = $site_dir . '/texts';
$images_dir = $site_dir . '/images';
if ( ! is_dir( $texts_dir ) ) {
	WP_CLI::error( "Нет папки $texts_dir" );
}
$manifest = is_readable( $site_dir . '/site.json' ) ? json_decode( file_get_contents( $site_dir . '/site.json' ), true ) : array();

require_once __DIR__ . '/i18n.php';
$lang_default = gdi_default_lang( $manifest ); // '' — сайт одноязычный.
if ( '' !== $lang_default ) {
	gdi_require_languages( $manifest );
}
$term_tr = array(); // slug рубрики-оригинала => язык => slug перевода.
$post_tr = array(); // slug материала-оригинала => язык => slug перевода.

// Rank Math стоит на каждом сайте и печатает всё SEO (тема только дополняет его, brief.md → «SEO»).
// Настройки, одинаковые для всех сайтов; site.json → rank_math — только строки на языке сайта и переопределения.
$rank_math   = defined( 'RANK_MATH_VERSION' );
$rm_defaults = array(
	'titles'  => array(
		'title_separator'              => '—',
		'author_custom_robots'         => 'off', // авторы в индексе и в карте сайта (по умолчанию он их закрывает)
		'author_archive_description'   => '%user_description%',
		'pt_page_default_rich_snippet' => 'off', // служебные страницы — не Article
		'noindex_empty_taxonomies'     => 'on',  // пустая рубрика (пустой сайт) — noindex, follow
	),
	'general' => array( 'breadcrumbs' => 'on' ), // без этого в разметке нет BreadcrumbList
	'sitemap' => array( 'exclude_roles' => array( 'contributor', 'subscriber', 'administrator' ) ), // логин админа не в карте
);
if ( ! $rank_math ) {
	WP_CLI::warning( 'Rank Math не активен: SEO-настройки и заголовки вкладок не перенесены. Поставить: wpx.ps1 -Site <сайт> plugin install seo-by-rank-math --activate, option update rank_math_registration_skip 1, rewrite flush и повторить импорт.' );
}

function gdi_parse( $file ) {
	$raw = str_replace( "\r\n", "\n", file_get_contents( $file ) );
	[ $head, $body ] = explode( "\n---\n", $raw, 2 );
	$meta = array();
	foreach ( explode( "\n", $head ) as $line ) {
		if ( str_contains( $line, ': ' ) ) {
			[ $k, $v ] = explode( ': ', $line, 2 );
			$meta[ trim( $k ) ] = trim( $v );
		}
	}
	$meta['body'] = trim( $body );
	return $meta;
}

/**
 * Экранирует строку и превращает [подпись](/путь/) и [подпись](https://…) в ссылки.
 */
function gdi_inline( $text ) {
	$out  = '';
	$last = 0;
	preg_match_all( '/\[([^\]]+)\]\(([^)\s]+)\)/u', $text, $m, PREG_OFFSET_CAPTURE | PREG_SET_ORDER );
	foreach ( $m as $hit ) {
		$out .= esc_html( substr( $text, $last, $hit[0][1] - $last ) );
		$href = $hit[2][0];
		$url  = str_starts_with( $href, '/' ) ? home_url( $href ) : $href;
		$out .= '<a href="' . esc_url( $url ) . '">' . esc_html( $hit[1][0] ) . '</a>';
		$last = $hit[0][1] + strlen( $hit[0][0] );
	}
	return $out . esc_html( substr( $text, $last ) );
}

function gdi_blocks( $body ) {
	$out   = array();
	$first = true;
	foreach ( preg_split( "/\n\s*\n/", $body ) as $chunk ) {
		$chunk = trim( $chunk );
		if ( '' === $chunk ) {
			continue;
		}
		$lines = explode( "\n", $chunk );
		if ( str_starts_with( $chunk, '### ' ) ) {
			$out[] = "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">" . esc_html( substr( $chunk, 4 ) ) . "</h3>\n<!-- /wp:heading -->";
			continue;
		}
		if ( str_starts_with( $chunk, '## ' ) ) {
			$out[] = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( substr( $chunk, 3 ) ) . "</h2>\n<!-- /wp:heading -->";
			continue;
		}
		if ( str_starts_with( $chunk, '> ' ) ) {
			$text  = gdi_inline( implode( ' ', array_map( fn( $l ) => ltrim( substr( $l, 1 ) ), $lines ) ) );
			$out[] = "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>" . $text . "</p>\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->";
			continue;
		}
		$is_ul = ! array_filter( $lines, fn( $l ) => ! str_starts_with( $l, '- ' ) );
		$is_ol = ! array_filter( $lines, fn( $l ) => ! preg_match( '/^\d+\. /', $l ) );
		if ( $is_ul || $is_ol ) {
			$items = '';
			foreach ( $lines as $l ) {
				$text   = $is_ul ? substr( $l, 2 ) : preg_replace( '/^\d+\. /', '', $l );
				$items .= "<!-- wp:list-item -->\n<li>" . gdi_inline( $text ) . "</li>\n<!-- /wp:list-item -->\n";
			}
			$out[] = $is_ul
				? "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . $items . "</ul>\n<!-- /wp:list -->"
				: "<!-- wp:list {\"ordered\":true} -->\n<ol class=\"wp-block-list\">" . $items . "</ol>\n<!-- /wp:list -->";
			continue;
		}
		$text = gdi_inline( implode( ' ', $lines ) );
		if ( $first ) {
			$out[] = "<!-- wp:paragraph {\"className\":\"lead\"} -->\n<p class=\"lead\">" . $text . "</p>\n<!-- /wp:paragraph -->";
			$first = false;
		} else {
			$out[] = "<!-- wp:paragraph -->\n<p>" . $text . "</p>\n<!-- /wp:paragraph -->";
		}
	}
	return implode( "\n\n", $out );
}

function gdi_find( $slug, $type ) {
	$found = get_posts(
		array(
			'name'           => $slug,
			'post_type'      => $type,
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return $found ? (int) $found[0] : 0;
}

function gdi_attach( $file, $parent, $title, $alt ) {
	$tmp = wp_tempnam( basename( $file ) );
	copy( $file, $tmp );
	$att = media_handle_sideload(
		array(
			'name'     => basename( $file ),
			'tmp_name' => $tmp,
		),
		$parent,
		$title
	);
	if ( is_wp_error( $att ) ) {
		@unlink( $tmp );
		return $att;
	}
	if ( '' !== $alt ) {
		update_post_meta( $att, '_wp_attachment_image_alt', $alt );
	}
	return $att;
}

// 0. Часовой пояс из site.json → timezone (до записей: даты из texts/ считаются в поясе сайта).
$tz = (string) ( $manifest['timezone'] ?? '' );
if ( '' !== $tz ) {
	if ( ! in_array( $tz, timezone_identifiers_list(), true ) ) {
		WP_CLI::error( "site.json → timezone: неизвестный пояс '$tz' (нужен IANA, например Europe/Kyiv)" );
	}
	if ( get_option( 'timezone_string' ) !== $tz ) {
		update_option( 'timezone_string', $tz ); // gmt_offset ядро само выводит из timezone_string.
		WP_CLI::log( "часовой пояс: $tz" );
	}
}

// 0a. Название сайта из site.json → title. До записей: по длине «заголовок — название» решается rank_math_title.
// WordPress хранит название с HTML-сущностями (& → &amp;), поэтому сравнивается раскодированное.
$site_title = trim( (string) ( $manifest['title'] ?? '' ) );
if ( '' !== $site_title && wp_specialchars_decode( (string) get_option( 'blogname' ), ENT_QUOTES ) !== $site_title ) {
	update_option( 'blogname', $site_title );
	WP_CLI::log( "название сайта: $site_title" );
}

// 1. Рубрики.
$cat_ids  = array();
$cat_file = $texts_dir . '/_categories.txt';
if ( is_readable( $cat_file ) ) {
	foreach ( preg_split( "/\n\s*\n/", trim( str_replace( "\r\n", "\n", file_get_contents( $cat_file ) ) ) ) as $block ) {
		$c = array();
		foreach ( explode( "\n", $block ) as $line ) {
			[ $k, $v ] = explode( ': ', $line, 2 );
			$c[ trim( $k ) ] = trim( $v );
		}
		$term = get_term_by( 'slug', $c['slug'], 'category' );
		if ( ! empty( $c['translation_of'] ) ) {
			$term_tr[ $c['translation_of'] ][ $c['lang'] ] = $c['slug'];
		}
		if ( $term ) {
			wp_update_term( $term->term_id, 'category', array( 'name' => $c['name'], 'description' => $c['description'] ?? '' ) );
			$cat_ids[ $c['slug'] ] = (int) $term->term_id;
		} else {
			$res = wp_insert_term( $c['name'], 'category', array( 'slug' => $c['slug'], 'description' => $c['description'] ?? '' ) );
			if ( is_wp_error( $res ) ) {
				WP_CLI::error( $res->get_error_message() );
			}
			$cat_ids[ $c['slug'] ] = (int) $res['term_id'];
			WP_CLI::log( "рубрика создана: {$c['slug']}" );
		}
		if ( '' !== $lang_default ) {
			pll_set_term_language( $cat_ids[ $c['slug'] ], $c['lang'] ?? $lang_default );
		}
	}
}
foreach ( $term_tr as $original => $per_lang ) {
	$group = array( $lang_default => $cat_ids[ $original ] );
	foreach ( $per_lang as $lang => $slug ) {
		$group[ $lang ] = $cat_ids[ $slug ];
	}
	pll_save_term_translations( $group );
}

// 1a. Стандартная рубрика: ядро создаёт её английской («Uncategorized»), на сайте она видна в адресах и архивах.
$default_cat = (array) ( $manifest['default_category'] ?? array() );
if ( ! empty( $default_cat['name'] ) ) {
	$term = get_term( (int) get_option( 'default_category' ), 'category' );
	if ( $term instanceof WP_Term && 'uncategorized' === $term->slug ) {
		wp_update_term(
			$term->term_id,
			'category',
			array(
				'name' => $default_cat['name'],
				'slug' => $default_cat['slug'] ?? sanitize_title( $default_cat['name'] ),
			)
		);
		WP_CLI::log( "стандартная рубрика: {$default_cat['name']}" );
	}
}
if ( '' !== $lang_default ) {
	gdi_translate_default_category( $manifest );
}

// 2. Авторы.
$authors     = array();  // login => user_id
$cat_authors = array();  // cat slug => [login...]
$auth_file   = $texts_dir . '/_authors.json';
if ( is_readable( $auth_file ) ) {
	$domain = $manifest['domain'] ?? 'example.invalid';
	foreach ( json_decode( file_get_contents( $auth_file ), true ) as $a ) {
		$user = get_user_by( 'login', $a['login'] );
		$data = array(
			'display_name' => $a['display_name'],
			'nickname'     => $a['display_name'],
			'first_name'   => $a['first_name'] ?? '',
			'last_name'    => $a['last_name'] ?? '',
			'description'  => $a['description'] ?? '',
		);
		if ( $user ) {
			$uid = $user->ID;
			wp_update_user( array( 'ID' => $uid ) + $data );
		} else {
			// Адрес в зоне .invalid не может получить почту; настоящий адрес автор поставит сам.
			$uid = wp_insert_user(
				array(
					'user_login' => $a['login'],
					'user_pass'  => wp_generate_password( 32 ),
					'user_email' => $a['login'] . '@authors.' . preg_replace( '/\.local$/', '', $domain ) . '.invalid',
					'role'       => 'author',
				) + $data
			);
			if ( is_wp_error( $uid ) ) {
				WP_CLI::error( $a['login'] . ': ' . $uid->get_error_message() );
			}
			WP_CLI::log( "автор создан: {$a['login']} #{$uid}" );
		}
		foreach ( (array) ( $a['translations'] ?? array() ) as $lang => $t ) {
			// Имя переводит тема (мета display_name_<язык>), биографию — Polylang (description_<язык>).
			update_user_meta( $uid, "display_name_$lang", wp_slash( $t['display_name'] ?? '' ) );
			update_user_meta( $uid, "description_$lang", wp_slash( $t['description'] ?? '' ) );
		}
		$authors[ $a['login'] ] = (int) $uid;
		foreach ( (array) ( $a['categories'] ?? array() ) as $cs ) {
			$cat_authors[ $cs ][] = $a['login'];
		}
	}
}

// 3. Записи и страницы.
$ids     = array();
$missing = array();
$counts = array( 'created' => 0, 'kept' => 0, 'updated' => 0, 'author_fixed' => 0, 'future' => 0, 'replaced' => 0 );
$now     = current_time( 'timestamp' );
$materials = array_map( 'gdi_parse', glob( $texts_dir . '/[0-9]*.txt' ) );
if ( '' !== $lang_default ) {
	$by_slug = array_column( $materials, null, 'slug' );
	foreach ( $materials as &$item ) {
		if ( empty( $item['translation_of'] ) ) {
			$item['lang'] = $item['lang'] ?? $lang_default;
			continue;
		}
		$source = $by_slug[ $item['translation_of'] ] ?? null;
		if ( ! $source || empty( $item['lang'] ) ) {
			WP_CLI::error( "{$item['slug']}: нет оригинала {$item['translation_of']} или поля lang" );
		}
		$item += array_intersect_key( $source, array_flip( array( 'type', 'author', 'date', 'order' ) ) );
		if ( empty( $item['category'] ) && ! empty( $source['category'] ) ) {
			$item['category'] = $term_tr[ $source['category'] ][ $item['lang'] ] ?? $source['category'];
		}
		$post_tr[ $item['translation_of'] ][ $item['lang'] ] = $item['slug'];
	}
	unset( $item );
	// Оригиналы раньше переводов: переводу нужна уже загруженная картинка оригинала.
	usort( $materials, fn( $a, $b ) => ( empty( $a['translation_of'] ) ? 0 : 1 ) <=> ( empty( $b['translation_of'] ) ? 0 : 1 ) );
}
foreach ( $materials as $m ) {
	$type = $m['type'] ?? 'post';
	$id   = gdi_find( $m['slug'], $type );

	$author_id = get_current_user_id() ? get_current_user_id() : 1;
	if ( ! empty( $m['author'] ) && isset( $authors[ $m['author'] ] ) ) {
		$author_id = $authors[ $m['author'] ];
	} elseif ( 'post' === $type && ! empty( $cat_authors[ $m['category'] ?? '' ] ) ) {
		$pool      = $cat_authors[ $m['category'] ];
		$author_id = $authors[ $pool[ crc32( $m['slug'] ) % count( $pool ) ] ];
	}

	if ( ! $id ) {
		$status  = 'publish';
		$postarr = array(
			'post_type'      => $type,
			'post_title'     => $m['title'],
			'post_name'      => $m['slug'],
			'post_excerpt'   => $m['excerpt'] ?? '',
			'post_content'   => gdi_blocks( $m['body'] ),
			'post_author'    => $author_id,
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
			'menu_order'     => (int) ( $m['order'] ?? 0 ),
		);
		if ( ! empty( $m['date'] ) ) {
			$postarr['post_date']     = $m['date'];
			$postarr['post_date_gmt'] = get_gmt_from_date( $m['date'] );
			if ( strtotime( $m['date'] ) > $now ) {
				$status = 'future';
				++$counts['future'];
			}
		}
		$postarr['post_status'] = $status;
		if ( 'post' === $type && ! empty( $m['category'] ) ) {
			if ( empty( $cat_ids[ $m['category'] ] ) ) {
				WP_CLI::error( "{$m['slug']}: рубрики {$m['category']} нет в _categories.txt" );
			}
			$postarr['post_category'] = array( $cat_ids[ $m['category'] ] );
		}
		if ( ! empty( $m['tags'] ) ) {
			$postarr['tags_input'] = array_map( 'trim', explode( ',', $m['tags'] ) );
		}
		$id = '' !== $lang_default ? pll_insert_post( wp_slash( $postarr ), $m['lang'] ) : wp_insert_post( wp_slash( $postarr ), true );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $m['slug'] . ': ' . $id->get_error_message() );
		}
		++$counts['created'];
		WP_CLI::log( "создано: {$type} {$m['slug']} #{$id} ({$status})" );
		if ( '' !== $lang_default && 'post' === $type && ! empty( $m['category'] ) ) {
			wp_set_post_categories( $id, array( $cat_ids[ $m['category'] ] ) ); // язык уже стоит — рубрика не подменится
		}
	} else {
		++$counts['kept'];
		if ( $update ) {
			$fresh   = array(
				'post_title'   => $m['title'],
				'post_excerpt' => $m['excerpt'] ?? '',
				'post_content' => gdi_blocks( $m['body'] ),
				'menu_order'   => (int) ( $m['order'] ?? 0 ),
			);
			$current = get_post( $id );
			$changed = array_filter( $fresh, fn( $v, $k ) => (string) $current->$k !== (string) $v, ARRAY_FILTER_USE_BOTH );
			if ( $changed ) {
				wp_update_post( wp_slash( array( 'ID' => $id ) + $changed ) );
				++$counts['updated'];
				WP_CLI::log( "обновлено: {$type} {$m['slug']} #{$id} (" . implode( ', ', array_keys( $changed ) ) . ')' );
			}
		}
		if ( 'post' === $type && (int) get_post_field( 'post_author', $id ) !== $author_id && $authors ) {
			wp_update_post( array( 'ID' => $id, 'post_author' => $author_id ) );
			++$counts['author_fixed'];
		}
	}
	$ids[ $m['slug'] ] = $id;
	if ( $rank_math ) {
		// Короткий заголовок вкладки (seo_title: из texts/), без названия сайта, если вместе длиннее 60.
		$tab  = $m['seo_title'] ?? $m['title'];
		$want = '';
		if ( mb_strlen( $tab . ' — ' . get_bloginfo( 'name' ) ) > 60 ) {
			$want = $tab;
		} elseif ( ! empty( $m['seo_title'] ) ) {
			$want = $m['seo_title'] . ' %sep% %sitename%';
		}
		$have = (string) get_post_meta( $id, 'rank_math_title', true );
		if ( '' !== $want && $have !== $want && ( '' === $have || $update ) ) {
			update_post_meta( $id, 'rank_math_title', $want );
			WP_CLI::log( "rank_math_title: {$m['slug']}" );
		}
	}

	$thumb = (int) get_post_thumbnail_id( $id );
	if ( ! empty( $m['translation_of'] ) ) {
		$source_thumb = (int) get_post_thumbnail_id( $ids[ $m['translation_of'] ] );
		$att          = $source_thumb ? gdi_media_translation( $source_thumb, $m['lang'], $m['title'], $m['alt'] ?? '' ) : 0;
		if ( ! $att ) {
			$missing[] = $m['slug'];
		} elseif ( $att !== $thumb ) {
			set_post_thumbnail( $id, $att );
		}
		continue;
	}
	$src = $images_dir . '/' . $m['slug'] . '.jpg';
	if ( ! $thumb ) {
		if ( ! is_readable( $src ) ) {
			$missing[] = $m['slug'];
			continue;
		}
		$att = gdi_attach( $src, $id, $m['title'], $m['alt'] ?? '' );
		if ( is_wp_error( $att ) ) {
			$missing[] = $m['slug'] . ' (' . $att->get_error_message() . ')';
			continue;
		}
		update_post_meta( $att, '_gdi_source_md5', md5_file( $src ) );
		if ( '' !== $lang_default ) {
			pll_set_post_language( $att, $lang_default );
		}
		set_post_thumbnail( $id, $att );
	} elseif ( $images && is_readable( $src ) ) {
		// Замена картинки: файл в images/ изменился с прошлой загрузки.
		$hash = md5_file( $src );
		$have = (string) get_post_meta( $thumb, '_gdi_source_md5', true );
		if ( '' === $have ) {
			// Вложения из импорта до появления мета: сравнить с самим файлом в uploads.
			$file = get_attached_file( $thumb );
			$have = ( $file && is_readable( $file ) ) ? md5_file( $file ) : '';
		}
		if ( $have !== $hash ) {
			$att = gdi_attach( $src, $id, $m['title'], $m['alt'] ?? '' );
			if ( is_wp_error( $att ) ) {
				WP_CLI::warning( "{$m['slug']}: картинка не заменена (" . $att->get_error_message() . ')' );
				continue;
			}
			update_post_meta( $att, '_gdi_source_md5', $hash );
			if ( '' !== $lang_default ) {
				pll_set_post_language( $att, $lang_default );
			}
			set_post_thumbnail( $id, $att );
			++$counts['replaced'];
			WP_CLI::log( "картинка заменена: {$m['slug']} #{$thumb} → #{$att}" );
			// Старое вложение удалить, только если оно этого материала и больше нигде не стоит миниатюрой.
			$elsewhere = get_posts(
				array(
					'post_type'      => 'any',
					'post_status'    => 'any',
					'meta_key'       => '_thumbnail_id',
					'meta_value'     => $thumb,
					'fields'         => 'ids',
					'posts_per_page' => 1,
				)
			);
			if ( (int) wp_get_post_parent_id( $thumb ) === (int) $id && ! $elsewhere ) {
				if ( '' !== $lang_default ) {
					// Копии старой картинки на других языках: их материалы получат новую ниже.
					foreach ( array_diff( pll_get_post_translations( $thumb ), array( $thumb ) ) as $copy ) {
						wp_delete_attachment( $copy, true );
					}
				}
				wp_delete_attachment( $thumb, true );
			} else {
				WP_CLI::warning( "{$m['slug']}: старое вложение #{$thumb} оставлено в медиабиблиотеке (не этого материала или используется ещё где-то)" );
			}
		}
	}
}

// 3a. Связать переводы материалов между собой.
foreach ( $post_tr as $original => $per_lang ) {
	$group = array( $lang_default => $ids[ $original ] );
	foreach ( $per_lang as $lang => $slug ) {
		$group[ $lang ] = $ids[ $slug ];
	}
	pll_save_post_translations( $group );
}

// 4. Меню из site.json: "menus": { "primary": { "name": "Шапка", "items": ["cat:slug", "page:slug", "link:Подпись|https://..."] } }
// Пункт с "-" в начале ("-cat:slug") — дочерний к ближайшему пункту верхнего уровня выше (подменю).
$locations = get_theme_mod( 'nav_menu_locations', array() );
$menu_specs = array(); // array( область, язык, {name, items} )
foreach ( (array) ( $manifest['menus'] ?? array() ) as $location => $spec ) {
	$menu_specs[] = array( $location, $lang_default, $spec );
	foreach ( (array) ( $manifest['languages'] ?? array() ) as $language ) {
		if ( $language['slug'] !== $lang_default ) {
			$menu_specs[] = array(
				$location,
				$language['slug'],
				array(
					'name'  => $spec['name'] . ' (' . strtoupper( $language['slug'] ) . ')',
					'items' => gdi_translated_menu_items( $spec['items'], $language['slug'], $term_tr, $post_tr ),
				),
			);
		}
	}
}
$menu_langs = array(); // область => язык => id меню
foreach ( $menu_specs as [ $location, $menu_lang, $spec ] ) {
	$menu    = wp_get_nav_menu_object( $spec['name'] );
	$menu_id = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( $spec['name'] );
	if ( ! wp_get_nav_menu_items( $menu_id ) ) {
		$pos       = 1;
		$parent_id = 0;
		foreach ( $spec['items'] as $item ) {
			$child = str_starts_with( $item, '-' );
			if ( $child ) {
				$item = substr( $item, 1 );
				if ( ! $parent_id ) {
					WP_CLI::warning( "меню {$spec['name']}: у пункта -$item нет родителя выше, он пойдёт верхним уровнем" );
				}
			}
			[ $kind, $ref ] = explode( ':', $item, 2 );
			$data = array(
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $pos++,
				'menu-item-parent-id' => $child ? $parent_id : 0,
			);
			if ( 'cat' === $kind ) {
				$term = get_term_by( 'slug', $ref, 'category' );
				if ( ! $term ) {
					WP_CLI::warning( "меню {$spec['name']}: нет рубрики $ref" );
					continue;
				}
				$data += array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'category', 'menu-item-object-id' => $term->term_id );
			} elseif ( 'page' === $kind ) {
				$pid = $ids[ $ref ] ?? gdi_find( $ref, 'page' );
				if ( ! $pid ) {
					WP_CLI::warning( "меню {$spec['name']}: нет страницы $ref" );
					continue;
				}
				$data += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $pid );
			} else {
				[ $label, $url ] = explode( '|', $ref, 2 );
				$data += array( 'menu-item-type' => 'custom', 'menu-item-title' => $label, 'menu-item-url' => esc_url_raw( $url ) );
			}
			$new_id = wp_update_nav_menu_item( $menu_id, 0, $data );
			if ( ! $child && ! is_wp_error( $new_id ) ) {
				$parent_id = (int) $new_id;
			}
		}
		WP_CLI::log( "меню заполнено: {$spec['name']}" );
	}
	if ( $menu_lang === $lang_default ) {
		$locations[ $location ] = $menu_id;
	}
	$menu_langs[ $location ][ $menu_lang ] = $menu_id;
}
if ( ! empty( $manifest['menus'] ) ) {
	// В админке Polylang отдаёт ещё и служебные ключи «область___язык» — их в настройки темы не пишем.
	set_theme_mod( 'nav_menu_locations', array_filter( $locations, fn( $k ) => ! str_contains( $k, '___' ), ARRAY_FILTER_USE_KEY ) );
	if ( '' !== $lang_default ) {
		gdi_save_menu_languages( $menu_langs );
	}
}

// 5. Описание и иконка сайта.
if ( ! empty( $manifest['tagline'] ) ) {
	update_option( 'blogdescription', $manifest['tagline'] );
}

// 6. Rank Math: настройки по умолчанию + site.json → rank_math поверх (ключи — как в его опциях), описание главной.
if ( $rank_math ) {
	$groups = $rm_defaults;
	foreach ( (array) ( $manifest['rank_math'] ?? array() ) as $group => $values ) {
		$groups[ $group ] = array_merge( $groups[ $group ] ?? array(), (array) $values );
	}
	if ( ! empty( $manifest['home_description'] ) ) {
		$groups['titles']['homepage_description'] = $manifest['home_description'];
	}
	foreach ( $groups as $group => $values ) {
		$option  = 'rank-math-options-' . $group;
		$current = (array) get_option( $option, array() );
		$merged  = array_merge( $current, (array) $values );
		if ( $merged !== $current ) {
			update_option( $option, $merged );
			WP_CLI::log( "Rank Math, {$group}: " . implode( ', ', array_keys( array_diff_assoc( array_map( 'wp_json_encode', $merged ), array_map( 'wp_json_encode', $current ) ) ) ) );
		}
	}
	// Карты сайта Rank Math кэширует файлами: после импорта и смены настроек — сбросить.
	if ( class_exists( '\\RankMath\\Sitemap\\Cache' ) ) {
		\RankMath\Sitemap\Cache::invalidate_storage();
	}
}
$icon = $images_dir . '/_site-icon.png';
if ( is_readable( $icon ) ) {
	$current = (int) get_option( 'site_icon' );
	$hash    = md5_file( $icon );
	if ( ! $current || get_post_meta( $current, '_gdi_source_md5', true ) !== $hash ) {
		$att = gdi_attach( $icon, 0, ( $manifest['title'] ?? get_bloginfo( 'name' ) ) . ' — иконка', '' );
		if ( is_wp_error( $att ) ) {
			WP_CLI::warning( 'иконка: ' . $att->get_error_message() );
		} else {
			update_post_meta( $att, '_gdi_source_md5', $hash );
			update_option( 'site_icon', $att );
			WP_CLI::log( "иконка сайта: #{$att}" );
		}
	}
}

// 7. Комментарии по умолчанию: импорт закрывает их у своих записей, а это — для записей из админки.
if ( isset( $manifest['comments'] ) ) {
	$status = $manifest['comments'] ? 'open' : 'closed';
	foreach ( array( 'default_comment_status', 'default_ping_status' ) as $opt ) {
		if ( get_option( $opt ) !== $status ) {
			update_option( $opt, $status );
			WP_CLI::log( "$opt: $status" );
		}
	}
}

// 8. Страница политики конфиденциальности. В новом сайте там стоит id стандартного черновика privacy-policy.
if ( ! empty( $manifest['privacy_page'] ) ) {
	$privacy_id = $ids[ $manifest['privacy_page'] ] ?? gdi_find( $manifest['privacy_page'], 'page' );
	if ( ! $privacy_id || 'publish' !== get_post_status( $privacy_id ) ) {
		WP_CLI::warning( "site.json → privacy_page: нет опубликованной страницы {$manifest['privacy_page']}" );
	} elseif ( (int) get_option( 'wp_page_for_privacy_policy' ) !== (int) $privacy_id ) {
		update_option( 'wp_page_for_privacy_policy', (int) $privacy_id );
		WP_CLI::log( "политика конфиденциальности: #{$privacy_id}" );
	}
}

// 9. Rank Math: без картинки по умолчанию у главной, рубрик и авторов нет og:image, без логотипа у Organization
// в JSON-LD нет logo. Пустые — иконка сайта; заданные человеком не трогаем.
if ( $rank_math ) {
	$titles  = (array) get_option( 'rank-math-options-titles', array() );
	$icon_id = (int) get_option( 'site_icon' );
	$src     = $icon_id ? wp_get_attachment_image_src( $icon_id, 'full' ) : false;
	$changed = array();
	foreach ( array( 'open_graph_image' => 'картинка превью по умолчанию', 'knowledgegraph_logo' => 'логотип организации' ) as $key => $label ) {
		if ( empty( $titles[ $key ] ) && $src ) {
			$titles[ $key ]         = $src[0];
			$titles[ $key . '_id' ] = $icon_id;
			$changed[]              = $label;
		}
	}
	if ( $changed ) {
		update_option( 'rank-math-options-titles', $titles );
		WP_CLI::log( 'Rank Math: ' . implode( ', ', $changed ) . ' — иконка сайта' );
	}
}

// 10. Переводы названия-описания и строк Rank Math — последними: любое следующее изменение опций Rank Math
// заставляет Polylang переписать переводы и затирает их строками языка по умолчанию.
if ( '' !== $lang_default ) {
	gdi_translate_strings( $manifest, $rank_math );
}

WP_CLI::log( sprintf( 'создано %d, уже было %d (обновлено %d), автор исправлен у %d, запланировано %d, картинок заменено %d', $counts['created'], $counts['kept'], $counts['updated'], $counts['author_fixed'], $counts['future'], $counts['replaced'] ) );
if ( $missing ) {
	WP_CLI::warning( 'Без картинки: ' . implode( ', ', $missing ) );
} else {
	WP_CLI::success( 'Импорт завершён, у всех материалов есть миниатюра.' );
}
