<?php
/**
 * Поддержка темы, меню, размеры картинок, подключение ассетов, meta description.
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Версия темы из заголовка style.css.
 */
function musicworldua_version(): string {
	return (string) wp_get_theme( get_template() )->get( 'Version' );
}

function musicworldua_setup(): void {
	load_theme_textdomain( 'musicworldua', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'responsive-embeds' );

	add_image_size( 'musicworldua-hero', 1600, 900, true );
	add_image_size( 'musicworldua-card', 800, 450, true );

	register_nav_menus(
		array(
			'primary'       => __( 'Шапка', 'musicworldua' ),
			'footer'        => __( 'Подвал', 'musicworldua' ),
			'home_sections' => __( 'Секции главной', 'musicworldua' ),
		)
	);
}
add_action( 'after_setup_theme', 'musicworldua_setup' );

function musicworldua_content_width(): void {
	$GLOBALS['content_width'] = 720;
}
add_action( 'after_setup_theme', 'musicworldua_content_width', 0 );

function musicworldua_assets(): void {
	$ver = musicworldua_version();
	wp_enqueue_style( 'musicworldua-main', get_template_directory_uri() . '/assets/css/main.css', array(), $ver );
	wp_enqueue_script(
		'musicworldua-site',
		get_template_directory_uri() . '/assets/js/site.js',
		array(),
		$ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'musicworldua_assets' );

/**
 * Класс .js ставится до отрисовки, чтобы мобильное меню не мигало раскрытым,
 * пока грузится отложенный site.js.
 */
function musicworldua_js_class(): void {
	wp_print_inline_script_tag( "document.documentElement.classList.add('js');" );
}
add_action( 'wp_head', 'musicworldua_js_class', 0 );

/**
 * Активен ли SEO-плагин, который сам печатает meta description.
 */
function musicworldua_has_seo_plugin(): bool {
	$constants = array( 'WPSEO_VERSION', 'RANK_MATH_VERSION', 'AIOSEO_VERSION', 'SEOPRESS_VERSION', 'THE_SEO_FRAMEWORK_VERSION' );
	foreach ( $constants as $constant ) {
		if ( defined( $constant ) ) {
			return true;
		}
	}
	return (bool) apply_filters( 'musicworldua_has_seo_plugin', false );
}

/**
 * Текст описания текущей страницы: анонс записи, описание рубрики или описание сайта.
 * Общий для meta description и Open Graph.
 */
function musicworldua_meta_description_text(): string {
	$text = '';
	if ( is_front_page() || is_home() ) {
		$text = (string) get_theme_mod( 'home_description', '' );
	} elseif ( is_author() ) {
		$text = (string) get_the_author_meta( 'description', (int) get_queried_object_id() );
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$text = has_excerpt( $post ) ? $post->post_excerpt : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '…' );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$text = term_description();
	}
	if ( '' === trim( wp_strip_all_tags( (string) $text ) ) ) {
		$text = get_bloginfo( 'description' );
	}
	return trim( (string) preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $text ) ) );
}

function musicworldua_meta_description(): void {
	if ( musicworldua_has_seo_plugin() ) {
		return;
	}
	$text = musicworldua_meta_description_text();
	if ( '' === $text ) {
		return;
	}
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $text ) );
}
add_action( 'wp_head', 'musicworldua_meta_description', 1 );

/**
 * Язык публичной части — русский, независимо от локали админки.
 */
function musicworldua_language_attributes( string $output ): string {
	$lang = (string) apply_filters( 'musicworldua_html_lang', 'ru-RU' );
	if ( str_contains( $output, 'lang=' ) ) {
		return (string) preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
	}
	return trim( $output . ' lang="' . esc_attr( $lang ) . '"' );
}
add_filter( 'language_attributes', 'musicworldua_language_attributes' );

/**
 * Заголовок вкладки для поиска и 404 на языке сайта.
 */
function musicworldua_document_title_parts( array $parts ): array {
	if ( is_search() ) {
		/* translators: %s: поисковый запрос. */
		$parts['title'] = sprintf( __( 'Поиск: %s', 'musicworldua' ), get_search_query( false ) );
	} elseif ( is_404() ) {
		$parts['title'] = __( 'Страница не найдена', 'musicworldua' );
	} elseif ( is_date() ) {
		$parts['title'] = musicworldua_archive_title();
	}
	if ( isset( $parts['page'] ) && is_paged() ) {
		/* translators: %d: номер страницы. */
		$parts['page'] = sprintf( __( 'Страница %d', 'musicworldua' ), max( 2, (int) get_query_var( 'paged' ) ) );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'musicworldua_document_title_parts' );

function musicworldua_excerpt_length(): int {
	return 26;
}
add_filter( 'excerpt_length', 'musicworldua_excerpt_length' );

function musicworldua_excerpt_more(): string {
	return '…';
}
add_filter( 'excerpt_more', 'musicworldua_excerpt_more' );
