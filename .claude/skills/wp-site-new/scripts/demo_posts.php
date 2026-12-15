<?php
/**
 * Временные записи для проверки темы пустого сайта (content: empty) «как со статьями»:
 * секции главной, карточки, запись (буквица, лид, цитата, метки), архив рубрики со счётчиком.
 *
 * Запуск (сайт в Local запущен):
 *   wpx.ps1 -Site <сайт> eval-file <абс. путь>/demo_posts.php create   — создать
 *   wpx.ps1 -Site <сайт> eval-file <абс. путь>/demo_posts.php delete   — удалить всё созданное, насовсем
 *
 * Записи помечены мета-полем _demo_post и меткой «demo»; delete трогает только их.
 * Распределение по рубрикам неравное (3, 5, 2, 1, 3, …) — чтобы увидеть и пары секций, и одиночную,
 * и рубрику с одной записью. Рубрики — из меню home_sections, иначе все, кроме стандартной.
 * Картинки — уже загруженные миниатюры страниц (новых вложений скрипт не создаёт).
 * После проверки обязательно delete: check_site.py на демо-записях даёт ложные замечания (длинные
 * заголовки, одинаковые анонсы), а в карте сайта и счётчиках рубрик их быть не должно.
 *
 * @package wp-site-new
 */

if ( ! defined( 'WP_CLI' ) ) {
	exit;
}

$mode = $args[0] ?? '';

if ( 'delete' === $mode ) {
	$ids = get_posts(
		array(
			'post_type'   => 'post',
			'post_status' => 'any',
			'numberposts' => -1,
			'meta_key'    => '_demo_post',
			'fields'      => 'ids',
		)
	);
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}
	$tag = get_term_by( 'slug', 'demo', 'post_tag' );
	if ( $tag && 0 === (int) get_term( $tag->term_id, 'post_tag' )->count ) {
		wp_delete_term( $tag->term_id, 'post_tag' );
	}
	WP_CLI::success( 'удалено демо-записей: ' . count( $ids ) );
	return;
}

if ( 'create' !== $mode ) {
	WP_CLI::error( 'аргумент: create | delete' );
}

$terms     = array();
$locations = get_nav_menu_locations();
if ( ! empty( $locations['home_sections'] ) ) {
	foreach ( (array) wp_get_nav_menu_items( $locations['home_sections'] ) as $item ) {
		if ( 'taxonomy' === $item->type && 'category' === $item->object ) {
			$terms[] = (int) $item->object_id;
		}
	}
}
if ( ! $terms ) {
	$default = (int) get_option( 'default_category' );
	foreach ( get_categories( array( 'hide_empty' => false ) ) as $cat ) {
		if ( $cat->term_id !== $default ) {
			$terms[] = (int) $cat->term_id;
		}
	}
}
if ( ! $terms ) {
	WP_CLI::error( 'нет рубрик: сначала импорт рубрик' );
}

$thumbs = array_values(
	array_filter(
		array_map(
			'get_post_thumbnail_id',
			get_posts(
				array(
					'post_type'   => 'page',
					'numberposts' => 10,
				)
			)
		)
	)
);
if ( ! $thumbs ) {
	WP_CLI::warning( 'у страниц нет миниатюр — демо-записи будут без картинок' );
}

$counts  = array( 3, 5, 2, 1, 3, 2, 4 );
$content = implode(
	"\n\n",
	array(
		"<!-- wp:paragraph {\"className\":\"lead\"} -->\n<p class=\"lead\">Demo lead paragraph. It is longer than usual to show the drop cap, the line height and how the first letter wraps.</p>\n<!-- /wp:paragraph -->",
		"<!-- wp:heading -->\n<h2>Demo subheading</h2>\n<!-- /wp:heading -->",
		"<!-- wp:paragraph -->\n<p>Regular paragraph with an <a href=\"/\">internal link</a> to the home page.</p>\n<!-- /wp:paragraph -->",
		"<!-- wp:list -->\n<ul class=\"wp-block-list\"><!-- wp:list-item -->\n<li>List item one</li>\n<!-- /wp:list-item --><!-- wp:list-item -->\n<li>List item two</li>\n<!-- /wp:list-item --></ul>\n<!-- /wp:list -->",
		"<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>Demo quote to check the style.</p>\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->",
	)
);

$n = 0;
foreach ( $terms as $i => $term_id ) {
	$count = $counts[ $i % count( $counts ) ];
	for ( $k = 0; $k < $count; $k++ ) {
		++$n;
		$id = wp_insert_post(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'post_title'     => "Demo post {$n}: a deliberately long headline to see how it wraps in cards and lists",
				'post_name'      => "demo-post-{$n}",
				'post_excerpt'   => 'Demo excerpt for cards: two lines of text to see wrapping, spacing and the meta row under it.',
				'post_content'   => $content,
				'post_category'  => array( $term_id ),
				'post_date'      => wp_date( 'Y-m-d H:i:s', time() - $n * DAY_IN_SECONDS ),
				'post_author'    => 1,
				'tags_input'     => array( 'demo' ),
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			WP_CLI::warning( $id->get_error_message() );
			continue;
		}
		update_post_meta( $id, '_demo_post', 1 );
		if ( $thumbs ) {
			set_post_thumbnail( $id, $thumbs[ $n % count( $thumbs ) ] );
		}
	}
}
WP_CLI::success( "создано демо-записей: $n — после проверки: demo_posts.php delete" );
