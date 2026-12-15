<?php
/**
 * Помічники шаблонів: заголовки, дати, рубрики, секції головної, порожні стани.
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Видимий текст заголовка, безпечний для Local live link.
 *
 * Проксі live link ріже HTML по байтах і може розірвати багатобайтовий символ кирилиці
 * на U+FFFD. Числові посилання (&#1050;) складаються з ASCII, тож розрив їх не псує.
 * Застосовується лише до видимих заголовків, не до всього документа.
 */
function hardwareua_safe_title( string $text ): string {
	$escaped = esc_html( wp_strip_all_tags( $text ) );
	return mb_encode_numericentity( $escaped, array( 0x80, 0x10FFFF, 0, 0x1FFFFF ), 'UTF-8' );
}

/**
 * Заголовок запису для виводу в розмітці.
 */
function hardwareua_post_title( $post = null ): string {
	return hardwareua_safe_title( get_the_title( $post ) );
}

/**
 * Українська множина: 1 матеріал, 2 матеріали, 5 матеріалів.
 */
function hardwareua_plural( int $n, string $one, string $few, string $many ): string {
	$mod10  = $n % 10;
	$mod100 = $n % 100;
	if ( 1 === $mod10 && 11 !== $mod100 ) {
		return $one;
	}
	if ( $mod10 >= 2 && $mod10 <= 4 && ( $mod100 < 12 || $mod100 > 14 ) ) {
		return $few;
	}
	return $many;
}

/**
 * «3 матеріали».
 */
function hardwareua_count_label( int $n ): string {
	return sprintf(
		'%1$d %2$s',
		$n,
		hardwareua_plural( $n, __( 'матеріал', 'hardwareua' ), __( 'матеріали', 'hardwareua' ), __( 'матеріалів', 'hardwareua' ) )
	);
}

/**
 * Дата українською, місяць у родовому відмінку. Не залежить від локалі адмінки.
 */
function hardwareua_format_date( int $timestamp ): string {
	$months = array(
		1  => __( 'січня', 'hardwareua' ),
		2  => __( 'лютого', 'hardwareua' ),
		3  => __( 'березня', 'hardwareua' ),
		4  => __( 'квітня', 'hardwareua' ),
		5  => __( 'травня', 'hardwareua' ),
		6  => __( 'червня', 'hardwareua' ),
		7  => __( 'липня', 'hardwareua' ),
		8  => __( 'серпня', 'hardwareua' ),
		9  => __( 'вересня', 'hardwareua' ),
		10 => __( 'жовтня', 'hardwareua' ),
		11 => __( 'листопада', 'hardwareua' ),
		12 => __( 'грудня', 'hardwareua' ),
	);
	$date = ( new DateTimeImmutable( '@' . $timestamp ) )->setTimezone( wp_timezone() );
	return sprintf( '%1$d %2$s %3$s', (int) $date->format( 'j' ), $months[ (int) $date->format( 'n' ) ], $date->format( 'Y' ) );
}

function hardwareua_date( $post = null ): string {
	$timestamp = get_post_timestamp( $post );
	return $timestamp ? hardwareua_format_date( $timestamp ) : '';
}

/**
 * <time> з датою публікації.
 */
function hardwareua_posted_on( $post = null ): void {
	printf(
		'<time class="meta__date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C, $post ) ),
		esc_html( hardwareua_date( $post ) )
	);
}

/**
 * Дата оновлення, якщо запис правили пізніше ніж через добу після публікації; інакше порожньо.
 */
function hardwareua_updated_on( $post = null ): string {
	$published = get_post_timestamp( $post );
	$modified  = get_post_timestamp( $post, 'modified' );
	if ( ! $published || ! $modified || $modified - $published < DAY_IN_SECONDS ) {
		return '';
	}
	return sprintf(
		'<time class="meta__date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_modified_date( DATE_W3C, $post ) ),
		esc_html( hardwareua_format_date( $modified ) )
	);
}

/**
 * Орієнтовний час читання у хвилинах.
 */
function hardwareua_reading_time( $post = null ): int {
	$content = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post ) ) );
	$words   = preg_split( '/\s+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY );
	return max( 1, (int) ceil( count( (array) $words ) / 180 ) );
}

/**
 * alt мініатюри: з медіабібліотеки (туди його пише імпорт з поля alt:), інакше заголовок запису.
 */
function hardwareua_thumbnail_alt( $post = null ): string {
	$alt = trim( (string) get_post_meta( (int) get_post_thumbnail_id( $post ), '_wp_attachment_image_alt', true ) );
	return '' !== $alt ? $alt : wp_strip_all_tags( get_the_title( $post ) );
}

/**
 * Перша рубрика запису або null.
 */
function hardwareua_primary_category( $post = null ): ?WP_Term {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	$cats = get_the_category( $post->ID );
	return $cats ? $cats[0] : null;
}

/**
 * Посилання на рубрику запису (мітка в метаданих карток і над H1).
 */
function hardwareua_category_link( $post = null, string $class = 'meta__cat' ): void {
	$cat = hardwareua_primary_category( $post );
	if ( ! $cat ) {
		return;
	}
	printf(
		'<a class="%1$s" href="%2$s">%3$s</a>',
		esc_attr( $class ),
		esc_url( get_category_link( $cat ) ),
		hardwareua_safe_title( $cat->name ) // Екрановано всередині.
	);
}

/**
 * Посилання на автора запису.
 */
function hardwareua_author_link( $post = null ): void {
	$post = get_post( $post );
	if ( ! $post ) {
		return;
	}
	$author_id = (int) $post->post_author;
	printf(
		'<a class="meta__author" href="%1$s" rel="author">%2$s</a>',
		esc_url( get_author_posts_url( $author_id ) ),
		hardwareua_safe_title( (string) get_the_author_meta( 'display_name', $author_id ) ) // Екрановано всередині.
	);
}

/**
 * Перша літера імені для «аватара» автора.
 */
function hardwareua_initial( string $name ): string {
	$name = trim( wp_strip_all_tags( $name ) );
	return '' === $name ? '' : mb_strtoupper( mb_substr( $name, 0, 1 ) );
}

/**
 * Знак «мікросхема» — логотип, маркер рядків списку, порожні стани. Розмір у пікселях.
 */
function hardwareua_chip_svg( int $size = 28, string $class = 'chip-mark' ): string {
	return sprintf(
		'<svg class="%1$s" width="%2$d" height="%2$d" viewBox="0 0 32 32" aria-hidden="true" focusable="false">'
		. '<g class="chip-mark__pins"><rect x="9" y="2" width="3" height="5" rx="1"/><rect x="14.5" y="2" width="3" height="5" rx="1"/><rect x="20" y="2" width="3" height="5" rx="1"/>'
		. '<rect x="9" y="25" width="3" height="5" rx="1"/><rect x="14.5" y="25" width="3" height="5" rx="1"/><rect x="20" y="25" width="3" height="5" rx="1"/>'
		. '<rect x="2" y="9" width="5" height="3" rx="1"/><rect x="2" y="14.5" width="5" height="3" rx="1"/><rect x="2" y="20" width="5" height="3" rx="1"/>'
		. '<rect x="25" y="9" width="5" height="3" rx="1"/><rect x="25" y="14.5" width="5" height="3" rx="1"/><rect x="25" y="20" width="5" height="3" rx="1"/></g>'
		. '<rect class="chip-mark__body" x="6" y="6" width="20" height="20" rx="4"/><rect class="chip-mark__core" x="12" y="12" width="8" height="8" rx="1.5"/></svg>',
		esc_attr( $class ),
		$size
	);
}

/**
 * Назва сайту для логотипа: доменна зона (частина після останньої крапки) приглушена.
 */
function hardwareua_logo_markup(): string {
	$name = (string) get_bloginfo( 'name' );
	$dot  = mb_strrpos( $name, '.' );
	if ( false === $dot || 0 === $dot ) {
		return hardwareua_safe_title( $name );
	}
	return hardwareua_safe_title( mb_substr( $name, 0, $dot ) ) . '<span class="logo__zone">' . hardwareua_safe_title( mb_substr( $name, $dot ) ) . '</span>';
}

/**
 * Опис сайту для H1 головної після тире: перша літера мала, якщо далі не абревіатура.
 */
function hardwareua_tagline_inline(): string {
	$tagline = trim( (string) get_bloginfo( 'description' ) );
	if ( mb_strlen( $tagline ) < 2 ) {
		return $tagline;
	}
	$second = mb_substr( $tagline, 1, 1 );
	if ( mb_strtoupper( $second ) === $second ) {
		return $tagline;
	}
	return mb_strtolower( mb_substr( $tagline, 0, 1 ) ) . mb_substr( $tagline, 1 );
}

/**
 * Запасне меню шапки зі справжніх сторінок.
 */
function hardwareua_fallback_menu( array $args = array() ): void {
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
	printf( '<ul class="%1$s">%2$s</ul>', esc_attr( $class ), $pages ); // wp_list_pages віддає екрановану розмітку.
}

/**
 * Рубрики для блоку «Рубрики» і підвалу: усі, крім стандартної, поки вона порожня.
 *
 * @return WP_Term[]
 */
function hardwareua_rubrics(): array {
	$default = (int) get_option( 'default_category' );
	$terms   = get_categories(
		array(
			'hide_empty' => false,
			'orderby'    => 'term_id',
		)
	);
	return array_values(
		array_filter(
			$terms,
			static function ( WP_Term $term ) use ( $default ): bool {
				return ! ( $term->term_id === $default && 0 === (int) $term->count );
			}
		)
	);
}

/**
 * Секції головної.
 *
 * Джерело — меню в області home_sections. Якщо меню не призначене, секції — непорожні рубрики.
 * Кожен елемент: array( 'type' => 'category'|'page'|'link', 'title', 'url', 'term' => ?WP_Term, 'post' => ?WP_Post ).
 */
function hardwareua_home_sections(): array {
	$sections  = array();
	$locations = get_nav_menu_locations();

	if ( ! empty( $locations['home_sections'] ) ) {
		foreach ( (array) wp_get_nav_menu_items( $locations['home_sections'] ) as $item ) {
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
 * Заголовок архіву без англійських префіксів ядра.
 */
function hardwareua_archive_title(): string {
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}
	if ( is_author() ) {
		return (string) get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
	}
	if ( is_year() ) {
		return (string) get_query_var( 'year' );
	}
	if ( is_month() || is_day() ) {
		$months = array(
			1  => __( 'Січень', 'hardwareua' ),
			2  => __( 'Лютий', 'hardwareua' ),
			3  => __( 'Березень', 'hardwareua' ),
			4  => __( 'Квітень', 'hardwareua' ),
			5  => __( 'Травень', 'hardwareua' ),
			6  => __( 'Червень', 'hardwareua' ),
			7  => __( 'Липень', 'hardwareua' ),
			8  => __( 'Серпень', 'hardwareua' ),
			9  => __( 'Вересень', 'hardwareua' ),
			10 => __( 'Жовтень', 'hardwareua' ),
			11 => __( 'Листопад', 'hardwareua' ),
			12 => __( 'Грудень', 'hardwareua' ),
		);
		$title = trim( ( $months[ (int) get_query_var( 'monthnum' ) ] ?? '' ) . ' ' . get_query_var( 'year' ) );
		if ( is_day() ) {
			$title = (int) get_query_var( 'day' ) . ' · ' . $title;
		}
		return $title;
	}
	return __( 'Матеріали', 'hardwareua' );
}

/**
 * Пагінація списків з підписами мовою сайту.
 */
function hardwareua_pagination(): void {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( '← Назад', 'hardwareua' ),
			'next_text'          => __( 'Далі →', 'hardwareua' ),
			'screen_reader_text' => __( 'Навігація сторінками', 'hardwareua' ),
			'aria_label'         => __( 'Сторінки', 'hardwareua' ),
			'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Сторінка', 'hardwareua' ) . ' </span>',
		)
	);
}

/**
 * Посилання на опубліковані сторінки для порожніх станів. $exclude — id сторінок, уже показаних поруч.
 */
function hardwareua_page_links( array $exclude = array() ): void {
	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'number'      => 8,
			'exclude'     => array_map( 'intval', $exclude ),
		)
	);
	if ( ! $pages ) {
		return;
	}
	echo '<ul class="page-links">';
	foreach ( $pages as $page ) {
		printf(
			'<li><a href="%1$s">%2$s <span aria-hidden="true">→</span></a></li>',
			esc_url( get_permalink( $page ) ),
			hardwareua_post_title( $page ) // Екрановано всередині.
		);
	}
	echo '</ul>';
}

/**
 * Стрілка після заголовка секції.
 */
function hardwareua_arrow(): string {
	return '<svg class="arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
}
