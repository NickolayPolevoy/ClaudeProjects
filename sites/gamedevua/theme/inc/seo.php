<?php
/**
 * SEO-разметка: JSON-LD (schema.org), Open Graph и Twitter Cards, закрытие дублей главной.
 *
 * Всё берётся из данных WordPress (записи, рубрики, пользователи, иконка сайта, поля Customizer).
 * Если активен SEO-плагин, разметку печатает он, а тема молчит.
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Главная собрана из секций и не листается: /page/N/ повторял бы её целиком.
 * Такие адреса отдают 404. Решение принимается в pre_handle_404 — до того, как SEO-плагин
 * (Rank Math и т. п.) посчитает заголовок, иначе у 404 будет заголовок главной.
 */
function gamedevua_paged_front_404( bool $preempt, WP_Query $query ): bool {
	if ( $query->is_front_page() && $query->is_home() && $query->is_paged() ) {
		$query->set_404();
		status_header( 404 );
		nocache_headers();
		return true;
	}
	return $preempt;
}
add_filter( 'pre_handle_404', 'gamedevua_paged_front_404', 10, 2 );

/**
 * Текст без тегов и HTML-сущностей (для JSON и атрибутов meta).
 */
function gamedevua_plain( string $text ): string {
	$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
}

/**
 * Адрес текущей страницы или пустая строка, если у неё нет постоянного адреса.
 */
function gamedevua_current_url(): string {
	$url = '';
	if ( is_singular() ) {
		$url = (string) get_permalink();
	} elseif ( is_front_page() || is_home() ) {
		$url = home_url( '/' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$link = get_term_link( get_queried_object() );
		$url  = is_wp_error( $link ) ? '' : $link;
	} elseif ( is_author() ) {
		$url = get_author_posts_url( (int) get_queried_object_id() );
	}
	if ( $url && is_paged() && ! is_singular() ) {
		$url = get_pagenum_link( max( 2, (int) get_query_var( 'paged' ) ), false );
	}
	return $url;
}

/**
 * Картинка для превью: миниатюра записи, иначе иконка сайта.
 *
 * @return array{url:string,width:int,height:int,alt:string}|null
 */
function gamedevua_share_image(): ?array {
	if ( is_singular() && has_post_thumbnail() ) {
		$id  = (int) get_post_thumbnail_id();
		$src = wp_get_attachment_image_src( $id, 'gamedevua-hero' );
		if ( $src ) {
			$alt = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
			return array(
				'url'    => (string) $src[0],
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
				'alt'    => gamedevua_plain( '' !== $alt ? $alt : get_the_title() ),
			);
		}
	}
	$icon = get_site_icon_url( 512 );
	if ( $icon ) {
		return array(
			'url'    => $icon,
			'width'  => 512,
			'height' => 512,
			'alt'    => gamedevua_plain( get_bloginfo( 'name' ) ),
		);
	}
	return null;
}

/**
 * Заголовок для превью: имя записи, рубрики или автора; для главной — заголовок вкладки.
 */
function gamedevua_share_title(): string {
	if ( is_singular() ) {
		return gamedevua_plain( get_the_title() );
	}
	if ( is_category() || is_tag() || is_tax() || is_author() ) {
		return gamedevua_plain( gamedevua_archive_title() );
	}
	return gamedevua_plain( wp_get_document_title() );
}

/**
 * Ссылки на соцсети из Customizer (для sameAs).
 */
function gamedevua_social_urls(): array {
	$urls = array();
	foreach ( array_keys( gamedevua_social_fields() ) as $key ) {
		$url = esc_url_raw( (string) get_theme_mod( $key, '' ) );
		if ( $url ) {
			$urls[] = $url;
		}
	}
	return $urls;
}

/**
 * Узел Person для пользователя-автора.
 */
function gamedevua_person_node( int $user_id ): array {
	$url  = get_author_posts_url( $user_id );
	$node = array(
		'@type' => 'Person',
		'@id'   => $url . '#person',
		'name'  => gamedevua_plain( get_the_author_meta( 'display_name', $user_id ) ),
		'url'   => $url,
	);
	$bio = gamedevua_plain( (string) get_the_author_meta( 'description', $user_id ) );
	if ( '' !== $bio ) {
		$node['description'] = $bio;
	}
	return $node;
}

/**
 * JSON-LD: издание, сайт, страница, хлебные крошки, статья или профиль автора.
 */
function gamedevua_json_ld(): void {
	if ( gamedevua_has_seo_plugin() || is_404() || is_search() ) {
		return;
	}
	$home  = home_url( '/' );
	$lang  = (string) apply_filters( 'gamedevua_html_lang', 'ru-RU' );
	$name  = gamedevua_plain( get_bloginfo( 'name' ) );
	$org   = $home . '#organization';
	$graph = array();

	$organization = array(
		'@type' => 'Organization',
		'@id'   => $org,
		'name'  => $name,
		'url'   => $home,
	);
	$icon         = get_site_icon_url( 512 );
	if ( $icon ) {
		$organization['logo'] = array(
			'@type'  => 'ImageObject',
			'url'    => $icon,
			'width'  => 512,
			'height' => 512,
		);
	}
	$email = sanitize_email( (string) get_theme_mod( 'email', '' ) );
	if ( $email ) {
		$organization['email'] = $email;
	}
	$same_as = gamedevua_social_urls();
	if ( $same_as ) {
		$organization['sameAs'] = $same_as;
	}
	$graph[] = $organization;

	$website = array(
		'@type'      => 'WebSite',
		'@id'        => $home . '#website',
		'url'        => $home,
		'name'       => $name,
		'inLanguage' => $lang,
		'publisher'  => array( '@id' => $org ),
	);
	$tagline = gamedevua_plain( get_bloginfo( 'description' ) );
	if ( '' !== $tagline ) {
		$website['description'] = $tagline;
	}
	$graph[] = $website;

	$url = gamedevua_current_url();
	if ( '' === $url ) {
		gamedevua_print_json_ld( $graph );
		return;
	}

	// Хлебные крошки: Главная → (рубрика) → текущая страница.
	$crumbs = array();
	if ( ! is_front_page() ) {
		$crumbs[] = array( __( 'Главная', 'gamedevua' ), $home );
		if ( is_singular( 'post' ) ) {
			$cat = gamedevua_primary_category();
			if ( $cat ) {
				$crumbs[] = array( $cat->name, get_category_link( $cat ) );
			}
		}
		$crumbs[] = array( gamedevua_share_title(), $url );
	}

	$type = 'WebPage';
	if ( is_author() ) {
		$type = 'ProfilePage';
	} elseif ( is_category() || is_tag() || is_tax() || is_date() ) {
		$type = 'CollectionPage';
	}
	$page = array(
		'@type'      => $type,
		'@id'        => $url . '#webpage',
		'url'        => $url,
		'name'       => gamedevua_plain( wp_get_document_title() ),
		'isPartOf'   => array( '@id' => $home . '#website' ),
		'inLanguage' => $lang,
	);
	$description = gamedevua_meta_description_text();
	if ( '' !== $description ) {
		$page['description'] = $description;
	}
	if ( $crumbs ) {
		$page['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
	}
	$image = gamedevua_share_image();
	if ( $image && is_singular() && has_post_thumbnail() ) {
		$page['primaryImageOfPage'] = array( '@id' => $url . '#primaryimage' );
		$graph[]                    = array(
			'@type'      => 'ImageObject',
			'@id'        => $url . '#primaryimage',
			'url'        => $image['url'],
			'contentUrl' => $image['url'],
			'width'      => $image['width'],
			'height'     => $image['height'],
			'caption'    => $image['alt'],
		);
	}
	if ( is_author() ) {
		$person         = gamedevua_person_node( (int) get_queried_object_id() );
		$page['mainEntity'] = array( '@id' => $person['@id'] );
		$graph[]        = $person;
	}
	$graph[] = $page;

	if ( $crumbs ) {
		$items = array();
		foreach ( $crumbs as $i => $crumb ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => gamedevua_plain( $crumb[0] ),
				'item'     => $crumb[1],
			);
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $url . '#breadcrumb',
			'itemListElement' => $items,
		);
	}

	if ( is_singular( 'post' ) ) {
		$post      = get_queried_object();
		$author_id = (int) $post->post_author;
		$person    = gamedevua_person_node( $author_id );
		$article   = array(
			'@type'            => 'Article',
			'@id'              => $url . '#article',
			'headline'         => mb_substr( gamedevua_share_title(), 0, 110 ),
			'datePublished'    => get_the_date( DATE_W3C, $post ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $post ),
			'author'           => array( '@id' => $person['@id'] ),
			'publisher'        => array( '@id' => $org ),
			'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
			'isPartOf'         => array( '@id' => $url . '#webpage' ),
			'inLanguage'       => $lang,
			'wordCount'        => count( (array) preg_split( '/\s+/u', gamedevua_plain( strip_shortcodes( $post->post_content ) ), -1, PREG_SPLIT_NO_EMPTY ) ),
		);
		if ( '' !== $description ) {
			$article['description'] = $description;
		}
		if ( $image && has_post_thumbnail( $post ) ) {
			$article['image'] = array( '@id' => $url . '#primaryimage' );
		}
		$cat = gamedevua_primary_category( $post );
		if ( $cat ) {
			$article['articleSection'] = gamedevua_plain( $cat->name );
		}
		$graph[] = $article;
		$graph[] = $person;
	}

	gamedevua_print_json_ld( $graph );
}
add_action( 'wp_head', 'gamedevua_json_ld', 20 );

/**
 * Печать графа. Кириллица остаётся в виде \uXXXX (только ASCII), < и > экранируются.
 */
function gamedevua_print_json_ld( array $graph ): void {
	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
	);
	if ( $json ) {
		echo '<script type="application/ld+json">' . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON с JSON_HEX_TAG.
	}
}

/**
 * Open Graph и Twitter Cards.
 */
function gamedevua_social_meta(): void {
	if ( gamedevua_has_seo_plugin() || is_404() || is_search() ) {
		return;
	}
	$lang = (string) apply_filters( 'gamedevua_html_lang', 'ru-RU' );
	$tags = array(
		'og:locale'    => str_replace( '-', '_', $lang ),
		'og:site_name' => gamedevua_plain( get_bloginfo( 'name' ) ),
		'og:type'      => is_singular( 'post' ) ? 'article' : ( is_author() ? 'profile' : 'website' ),
		'og:title'     => gamedevua_share_title(),
	);
	$description = gamedevua_meta_description_text();
	if ( '' !== $description ) {
		$tags['og:description'] = $description;
	}
	$url = gamedevua_current_url();
	if ( '' !== $url ) {
		$tags['og:url'] = $url;
	}
	$image = gamedevua_share_image();
	if ( $image ) {
		$tags['og:image']        = $image['url'];
		$tags['og:image:width']  = (string) $image['width'];
		$tags['og:image:height'] = (string) $image['height'];
		$tags['og:image:alt']    = $image['alt'];
	}
	if ( is_singular( 'post' ) ) {
		$tags['article:published_time'] = get_the_date( DATE_W3C );
		$tags['article:modified_time']   = get_the_modified_date( DATE_W3C );
		$tags['article:author']          = get_author_posts_url( (int) get_post_field( 'post_author', get_queried_object_id() ) );
		$cat                             = gamedevua_primary_category();
		if ( $cat ) {
			$tags['article:section'] = gamedevua_plain( $cat->name );
		}
	}
	foreach ( $tags as $property => $content ) {
		printf( '<meta property="%1$s" content="%2$s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
	}

	$wide = $image && $image['width'] > $image['height'];
	printf( '<meta name="twitter:card" content="%s">' . "\n", $wide ? 'summary_large_image' : 'summary' );
}
add_action( 'wp_head', 'gamedevua_social_meta', 2 );

/**
 * rel="canonical" для главной, рубрик, меток и авторов (для записей и страниц его печатает ядро).
 */
function gamedevua_canonical(): void {
	if ( gamedevua_has_seo_plugin() || is_singular() || is_404() || is_search() ) {
		return;
	}
	$url = gamedevua_current_url();
	if ( '' !== $url ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}
}
add_action( 'wp_head', 'gamedevua_canonical', 3 );

/**
 * Архивы по датам повторяют списки рубрик: закрыть от индексации, ссылки оставить.
 */
function gamedevua_robots( array $robots ): array {
	if ( ! gamedevua_has_seo_plugin() && is_date() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'gamedevua_robots' );

/**
 * Заголовок вкладки записи и страницы: своё поле seo_title, если задано;
 * название сайта отбрасывается, когда вместе с ним выходит длиннее 60 знаков (обрезается в выдаче).
 */
function gamedevua_short_title_parts( array $parts ): array {
	if ( gamedevua_has_seo_plugin() || ! is_singular() ) {
		return $parts;
	}
	$custom = trim( (string) get_post_meta( (int) get_queried_object_id(), 'seo_title', true ) );
	if ( '' !== $custom ) {
		$parts['title'] = $custom;
	}
	if ( isset( $parts['site'] ) ) {
		$full = gamedevua_plain( ( $parts['title'] ?? '' ) . ' — ' . $parts['site'] );
		if ( mb_strlen( $full ) > 60 ) {
			unset( $parts['site'] );
		}
	}
	return $parts;
}
add_filter( 'document_title_parts', 'gamedevua_short_title_parts', 20 );

/*
 * Поправки для Rank Math (тема ему уступает, но эти две вещи плагин берёт не оттуда):
 * - og:locale он строит из локали админки, а не из языка сайта;
 * - на главной из секций он ставит rel="next" на /page/2/, а этот адрес — 404.
 */
function gamedevua_rank_math_og_locale(): string {
	return str_replace( '-', '_', (string) apply_filters( 'gamedevua_html_lang', 'ru-RU' ) );
}
add_filter( 'rank_math/opengraph/facebook/og_locale', 'gamedevua_rank_math_og_locale' );

function gamedevua_rank_math_no_adjacent_on_front( $disable ) {
	return ( is_front_page() && is_home() ) ? true : $disable;
}
add_filter( 'rank_math/frontend/disable_adjacent_rel_links', 'gamedevua_rank_math_no_adjacent_on_front' );
