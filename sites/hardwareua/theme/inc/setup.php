<?php
/**
 * Підтримка теми, меню, розміри картинок, ассети, meta description, мова розмітки.
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Версія теми із заголовка style.css.
 */
function hardwareua_version(): string {
	return (string) wp_get_theme( get_template() )->get( 'Version' );
}

/**
 * Мова публічної частини (BCP 47) — з site.json → locale. Від локалі адмінки не залежить.
 */
function hardwareua_lang(): string {
	return (string) apply_filters( 'hardwareua_html_lang', 'uk-UA' );
}

function hardwareua_setup(): void {
	load_theme_textdomain( 'hardwareua', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'responsive-embeds' );

	add_image_size( 'hardwareua-hero', 1600, 900, true );
	add_image_size( 'hardwareua-card', 800, 450, true );
	add_image_size( 'hardwareua-thumb', 320, 180, true );

	register_nav_menus(
		array(
			'primary'       => __( 'Шапка', 'hardwareua' ),
			'footer'        => __( 'Підвал', 'hardwareua' ),
			'home_sections' => __( 'Секції головної', 'hardwareua' ),
		)
	);
}
add_action( 'after_setup_theme', 'hardwareua_setup' );

function hardwareua_content_width(): void {
	$GLOBALS['content_width'] = 720;
}
add_action( 'after_setup_theme', 'hardwareua_content_width', 0 );

function hardwareua_assets(): void {
	$ver = hardwareua_version();
	wp_enqueue_style( 'hardwareua-main', get_template_directory_uri() . '/assets/css/main.css', array(), $ver );
	wp_enqueue_script(
		'hardwareua-site',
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
add_action( 'wp_enqueue_scripts', 'hardwareua_assets' );

/**
 * Клас .js ставиться до відмальовування, щоб меню й підменю не блимали розкритими,
 * поки вантажиться відкладений site.js.
 */
function hardwareua_js_class(): void {
	wp_print_inline_script_tag( "document.documentElement.classList.add('js');" );
}
add_action( 'wp_head', 'hardwareua_js_class', 0 );

/**
 * Світла й темна схеми: браузер малює форми й смуги прокрутки під обрану схему.
 */
function hardwareua_color_scheme_meta(): void {
	echo '<meta name="color-scheme" content="light dark">' . "\n";
}
add_action( 'wp_head', 'hardwareua_color_scheme_meta', 1 );

/**
 * Чи активний SEO-плагін, який сам друкує description, Open Graph, JSON-LD і canonical.
 */
function hardwareua_has_seo_plugin(): bool {
	$constants = array( 'WPSEO_VERSION', 'RANK_MATH_VERSION', 'AIOSEO_VERSION', 'SEOPRESS_VERSION', 'THE_SEO_FRAMEWORK_VERSION' );
	foreach ( $constants as $constant ) {
		if ( defined( $constant ) ) {
			return true;
		}
	}
	return (bool) apply_filters( 'hardwareua_has_seo_plugin', false );
}

/**
 * Текст опису поточної сторінки: анонс запису, опис рубрики, біографія автора, опис головної.
 * Спільний для meta description, Open Graph і JSON-LD.
 */
function hardwareua_meta_description_text(): string {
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

function hardwareua_meta_description(): void {
	if ( hardwareua_has_seo_plugin() ) {
		return;
	}
	$text = hardwareua_meta_description_text();
	if ( '' === $text ) {
		return;
	}
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $text ) );
}
add_action( 'wp_head', 'hardwareua_meta_description', 1 );

/**
 * lang у <html> — мова сайту, а не локаль адмінки.
 */
function hardwareua_language_attributes( string $output ): string {
	$lang = hardwareua_lang();
	if ( str_contains( $output, 'lang=' ) ) {
		return (string) preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
	}
	return trim( $output . ' lang="' . esc_attr( $lang ) . '"' );
}
add_filter( 'language_attributes', 'hardwareua_language_attributes' );

/**
 * Заголовок вкладки для пошуку, 404 і дат — мовою сайту.
 */
function hardwareua_document_title_parts( array $parts ): array {
	if ( is_search() ) {
		/* translators: %s: пошуковий запит. */
		$parts['title'] = sprintf( __( 'Пошук: %s', 'hardwareua' ), get_search_query( false ) );
	} elseif ( is_404() ) {
		$parts['title'] = __( 'Сторінку не знайдено', 'hardwareua' );
	} elseif ( is_date() ) {
		$parts['title'] = hardwareua_archive_title();
	}
	if ( isset( $parts['page'] ) && is_paged() ) {
		/* translators: %d: номер сторінки. */
		$parts['page'] = sprintf( __( 'Сторінка %d', 'hardwareua' ), max( 2, (int) get_query_var( 'paged' ) ) );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'hardwareua_document_title_parts' );

function hardwareua_document_title_separator(): string {
	return '—';
}
add_filter( 'document_title_separator', 'hardwareua_document_title_separator' );

function hardwareua_excerpt_length(): int {
	return 28;
}
add_filter( 'excerpt_length', 'hardwareua_excerpt_length' );

function hardwareua_excerpt_more(): string {
	return '…';
}
add_filter( 'excerpt_more', 'hardwareua_excerpt_more' );
