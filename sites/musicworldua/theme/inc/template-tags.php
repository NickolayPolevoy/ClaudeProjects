<?php
/**
 * Помощники шаблонов: даты, заголовки, рубрики, секции главной.
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Видимый текст заголовка, безопасный для Local live link.
 *
 * Прокси live link режет HTML по байтам и может разорвать многобайтовый
 * символ кириллицы на U+FFFD. Числовые ссылки (&#1050;) состоят из ASCII,
 * поэтому разрыв их не портит. Применяется только к заголовкам, не ко всему документу.
 */
function musicworldua_safe_title( string $text ): string {
	$escaped = esc_html( wp_strip_all_tags( $text ) );
	return mb_encode_numericentity( $escaped, array( 0x80, 0x10FFFF, 0, 0x1FFFFF ), 'UTF-8' );
}

/**
 * Заголовок записи для вывода в разметке.
 */
function musicworldua_post_title( $post = null ): string {
	return musicworldua_safe_title( get_the_title( $post ) );
}

/**
 * Дата на русском с месяцем в родительном падеже. Не зависит от локали админки.
 */
function musicworldua_date( $post = null ): string {
	$timestamp = get_post_timestamp( $post );
	if ( ! $timestamp ) {
		return '';
	}
	$months = array(
		1  => __( 'января', 'musicworldua' ),
		2  => __( 'февраля', 'musicworldua' ),
		3  => __( 'марта', 'musicworldua' ),
		4  => __( 'апреля', 'musicworldua' ),
		5  => __( 'мая', 'musicworldua' ),
		6  => __( 'июня', 'musicworldua' ),
		7  => __( 'июля', 'musicworldua' ),
		8  => __( 'августа', 'musicworldua' ),
		9  => __( 'сентября', 'musicworldua' ),
		10 => __( 'октября', 'musicworldua' ),
		11 => __( 'ноября', 'musicworldua' ),
		12 => __( 'декабря', 'musicworldua' ),
	);
	$tz    = wp_timezone();
	$date  = ( new DateTimeImmutable( '@' . $timestamp ) )->setTimezone( $tz );
	$month = $months[ (int) $date->format( 'n' ) ];
	return sprintf( '%1$d %2$s %3$s', (int) $date->format( 'j' ), $month, $date->format( 'Y' ) );
}

/**
 * Разметка <time> с датой записи.
 */
function musicworldua_posted_on( $post = null ): void {
	printf(
		'<time class="meta__date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C, $post ) ),
		esc_html( musicworldua_date( $post ) )
	);
}

/**
 * Примерное время чтения в минутах.
 */
function musicworldua_reading_time( $post = null ): int {
	$content = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post ) ) );
	$words   = preg_split( '/\s+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY );
	return max( 1, (int) ceil( count( (array) $words ) / 180 ) );
}

/**
 * alt миниатюры: из медиабиблиотеки (туда его пишет импорт из поля alt:), иначе заголовок записи.
 */
function musicworldua_thumbnail_alt( $post = null ): string {
	$alt = trim( (string) get_post_meta( (int) get_post_thumbnail_id( $post ), '_wp_attachment_image_alt', true ) );
	return '' !== $alt ? $alt : wp_strip_all_tags( get_the_title( $post ) );
}

/**
 * Первая рубрика записи или null.
 */
function musicworldua_primary_category( $post = null ): ?WP_Term {
	$cats = get_the_category( $post ? get_post( $post )->ID : 0 );
	return $cats ? $cats[0] : null;
}

/**
 * Метка рубрики со ссылкой.
 */
function musicworldua_category_label( $post = null ): void {
	$cat = musicworldua_primary_category( $post );
	if ( ! $cat ) {
		return;
	}
	printf(
		'<a class="chip %1$s" href="%2$s">%3$s</a>',
		esc_attr( musicworldua_chip_class( $cat ) ),
		esc_url( get_category_link( $cat ) ),
		musicworldua_safe_title( $cat->name ) // Уже экранировано внутри.
	);
}

/**
 * Цвет метки рубрики: лайм, малиновый или фиолетовый по номеру терма.
 * Цвет выводится из id, а не из слага — новая рубрика из админки получает его сама.
 */
function musicworldua_chip_class( ?WP_Term $term ): string {
	if ( ! $term ) {
		return 'chip--lime';
	}
	$variants = array( 'chip--lime', 'chip--pink', 'chip--violet' );
	return $variants[ (int) $term->term_id % 3 ];
}

/**
 * Первая буква имени для круглого «аватара» автора.
 */
function musicworldua_initial( string $name ): string {
	$name = trim( wp_strip_all_tags( $name ) );
	return '' === $name ? '' : mb_strtoupper( mb_substr( $name, 0, 1 ) );
}

/**
 * Ссылка на автора записи (подпись в карточках и в записи).
 */
function musicworldua_author_link( $post = null ): void {
	$post = get_post( $post );
	if ( ! $post ) {
		return;
	}
	$author_id = (int) $post->post_author;
	printf(
		'<a class="meta__author" href="%1$s">%2$s</a>',
		esc_url( get_author_posts_url( $author_id ) ),
		musicworldua_safe_title( (string) get_the_author_meta( 'display_name', $author_id ) ) // Уже экранировано внутри.
	);
}

/**
 * Запасное меню шапки из реальных страниц.
 */
function musicworldua_fallback_menu( array $args = array() ): void {
	$pages = wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
			'echo'     => false,
		)
	);
	if ( ! $pages ) {
		return;
	}
	$class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'menu';
	printf( '<ul class="%1$s">%2$s</ul>', esc_attr( $class ), $pages ); // wp_list_pages отдаёт экранированную разметку.
}

/**
 * Секции главной.
 *
 * Источник — меню в области home_sections. Если меню не назначено,
 * секции строятся из непустых рубрик. Каждый элемент:
 * array( 'type' => 'category'|'page'|'link', 'title' => string, 'url' => string, 'term' => WP_Term|null, 'post' => WP_Post|null ).
 */
function musicworldua_home_sections(): array {
	$sections  = array();
	$locations = get_nav_menu_locations();

	if ( ! empty( $locations['home_sections'] ) ) {
		$items = wp_get_nav_menu_items( $locations['home_sections'] );
		foreach ( (array) $items as $item ) {
			if ( (int) $item->menu_item_parent ) {
				continue;
			}
			if ( 'taxonomy' === $item->type && 'category' === $item->object ) {
				$term = get_term( (int) $item->object_id, 'category' );
				if ( $term instanceof WP_Term ) {
					$sections[] = array(
						'type'  => 'category',
						'title' => $item->title ? $item->title : $term->name,
						'url'   => get_category_link( $term ),
						'term'  => $term,
						'post'  => null,
					);
				}
			} elseif ( 'post_type' === $item->type ) {
				$post = get_post( (int) $item->object_id );
				if ( $post instanceof WP_Post && 'publish' === $post->post_status ) {
					$sections[] = array(
						'type'  => 'page',
						'title' => $item->title ? $item->title : get_the_title( $post ),
						'url'   => get_permalink( $post ),
						'term'  => null,
						'post'  => $post,
					);
				}
			} elseif ( $item->url ) {
				$sections[] = array(
					'type'  => 'link',
					'title' => $item->title,
					'url'   => $item->url,
					'term'  => null,
					'post'  => null,
				);
			}
		}
		return $sections;
	}

	foreach ( get_categories( array( 'hide_empty' => true ) ) as $term ) {
		$sections[] = array(
			'type'  => 'category',
			'title' => $term->name,
			'url'   => get_category_link( $term ),
			'term'  => $term,
			'post'  => null,
		);
	}
	return $sections;
}

/**
 * Заголовок архива без английских префиксов ядра.
 */
function musicworldua_archive_title(): string {
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}
	if ( is_author() ) {
		return get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
	}
	if ( is_year() ) {
		return (string) get_query_var( 'year' );
	}
	if ( is_month() || is_day() ) {
		$months = array(
			1  => __( 'Январь', 'musicworldua' ),
			2  => __( 'Февраль', 'musicworldua' ),
			3  => __( 'Март', 'musicworldua' ),
			4  => __( 'Апрель', 'musicworldua' ),
			5  => __( 'Май', 'musicworldua' ),
			6  => __( 'Июнь', 'musicworldua' ),
			7  => __( 'Июль', 'musicworldua' ),
			8  => __( 'Август', 'musicworldua' ),
			9  => __( 'Сентябрь', 'musicworldua' ),
			10 => __( 'Октябрь', 'musicworldua' ),
			11 => __( 'Ноябрь', 'musicworldua' ),
			12 => __( 'Декабрь', 'musicworldua' ),
		);
		$month = $months[ (int) get_query_var( 'monthnum' ) ] ?? '';
		$title = trim( $month . ' ' . get_query_var( 'year' ) );
		if ( is_day() ) {
			$title = (int) get_query_var( 'day' ) . ' · ' . $title;
		}
		return $title;
	}
	return __( 'Материалы', 'musicworldua' );
}

/**
 * Пагинация списков с подписями на языке сайта.
 */
function musicworldua_pagination(): void {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( '← Назад', 'musicworldua' ),
			'next_text'          => __( 'Дальше →', 'musicworldua' ),
			'screen_reader_text' => __( 'Навигация по страницам', 'musicworldua' ),
			'aria_label'         => __( 'Страницы', 'musicworldua' ),
			'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Страница', 'musicworldua' ) . ' </span>',
		)
	);
}

/**
 * Ссылки на опубликованные страницы для пустых состояний.
 */
function musicworldua_page_links(): void {
	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'number'      => 8,
		)
	);
	if ( ! $pages ) {
		return;
	}
	echo '<ul class="page-links">';
	foreach ( $pages as $page ) {
		printf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( get_permalink( $page ) ),
			musicworldua_post_title( $page ) // Уже экранировано внутри.
		);
	}
	echo '</ul>';
}

/**
 * Название сайта для логотипа: доменная зона (часть после последней точки) приглушена.
 */
function musicworldua_logo_markup(): string {
	$name = (string) get_bloginfo( 'name' );
	$dot  = mb_strrpos( $name, '.' );
	if ( false === $dot || 0 === $dot ) {
		return musicworldua_safe_title( $name );
	}
	return musicworldua_safe_title( mb_substr( $name, 0, $dot ) ) . '<span class="logo__zone">' . musicworldua_safe_title( mb_substr( $name, $dot ) ) . '</span>';
}

/**
 * Разделитель-«волна» между секциями.
 */
function musicworldua_wave(): void {
	$d = 'M0 18';
	for ( $x = 50; $x <= 1200; $x += 50 ) {
		$d .= ( 50 === $x ? ' Q 25 2 ' : ' T ' ) . $x . ' 18';
	}
	printf(
		'<svg class="wave" viewBox="0 0 1200 36" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="%s" fill="none" stroke="currentColor" stroke-width="2"/></svg>',
		esc_attr( $d )
	);
}
