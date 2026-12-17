<?php
/**
 * РАЗОВЫЙ скрипт только для sonnet-tattooua. Не часть пайплайна и не образец для других сайтов и скиллов.
 *
 * Вставляет шесть картинок-примеров стилей в одну статью (slug зашит ниже), после подзаголовков из examples.json.
 * Картинки — examples/images/<file>.jpg (из Cursor, подогнаны fit_cursor.py).
 *
 * Запускать после import.php, и ещё раз после каждого импорта с update (он переписывает текст статьи):
 *   wpx.ps1 -Site sonnet-tattooua eval-file <абс. путь>/examples/add_examples.php --user=1
 *
 * Повторный запуск дублей не создаёт.
 */

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$slug  = 'kak-vybrat-stil-tatu-novichku';
$dir   = str_replace( '\\', '/', __DIR__ );
$items = json_decode( file_get_contents( "$dir/examples.json" ), true );
$post  = get_page_by_path( $slug, OBJECT, 'post' );

if ( ! $post ) {
	WP_CLI::error( "Нет записи $slug: сначала import.php" );
}

// Убрать вставленное прошлым запуском.
$content = preg_replace( '/\n*<!-- wp:image \{[^}]*"className":"style-example"[^}]*\} -->.*?<!-- \/wp:image -->/s', '', $post->post_content );

// Всё проверить до первой загрузки, чтобы не оставить статью с половиной примеров.
foreach ( $items as $item ) {
	$anchor = '<h3 class="wp-block-heading">' . esc_html( $item['heading'] ) . "</h3>\n<!-- /wp:heading -->";
	if ( 1 !== substr_count( $content, $anchor ) ) {
		WP_CLI::error( "В статье нет подзаголовка «{$item['heading']}» (или их несколько)" );
	}
	if ( ! is_readable( "$dir/images/{$item['file']}.jpg" ) ) {
		WP_CLI::error( "Нет картинки images/{$item['file']}.jpg" );
	}
}

foreach ( $items as $item ) {
	$file  = "$dir/images/{$item['file']}.jpg";
	$hash  = md5_file( $file );
	$found = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'post_parent'    => $post->ID,
			'meta_key'       => '_sonnet_tattoo_example',
			'meta_value'     => $item['file'],
			'fields'         => 'ids',
			'posts_per_page' => 1,
		)
	);
	$att = $found ? (int) $found[0] : 0;

	if ( $att && get_post_meta( $att, '_sonnet_tattoo_example_md5', true ) !== $hash ) {
		wp_delete_attachment( $att, true );
		$att = 0;
	}
	if ( ! $att ) {
		$tmp = wp_tempnam( basename( $file ) );
		copy( $file, $tmp );
		$att = media_handle_sideload(
			array(
				'name'     => basename( $file ),
				'tmp_name' => $tmp,
			),
			$post->ID,
			$item['heading'] . ': пример стиля'
		);
		if ( is_wp_error( $att ) ) {
			@unlink( $tmp );
			WP_CLI::error( "{$item['file']}: " . $att->get_error_message() );
		}
		update_post_meta( $att, '_sonnet_tattoo_example', $item['file'] );
		update_post_meta( $att, '_sonnet_tattoo_example_md5', $hash );
		WP_CLI::log( "загружено: {$item['file']} #$att" );
	}
	update_post_meta( $att, '_wp_attachment_image_alt', $item['alt'] );

	$block = sprintf(
		'<!-- wp:image {"id":%1$d,"sizeSlug":"large","linkDestination":"none","className":"style-example"} -->' . "\n"
		. '<figure class="wp-block-image size-large style-example"><img src="%2$s" alt="%3$s" class="wp-image-%1$d"/><figcaption class="wp-element-caption">%4$s</figcaption></figure>' . "\n"
		. '<!-- /wp:image -->',
		$att,
		esc_url( wp_get_attachment_image_url( $att, 'large' ) ),
		esc_attr( $item['alt'] ),
		esc_html( $item['caption'] )
	);
	$anchor  = '<h3 class="wp-block-heading">' . esc_html( $item['heading'] ) . "</h3>\n<!-- /wp:heading -->";
	$content = str_replace( $anchor, $anchor . "\n\n" . $block, $content );
}

wp_update_post(
	wp_slash(
		array(
			'ID'           => $post->ID,
			'post_content' => $content,
		)
	)
);
WP_CLI::success( 'Примеры стилей в статье: ' . count( $items ) );
