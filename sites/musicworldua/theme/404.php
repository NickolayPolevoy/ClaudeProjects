<?php
/**
 * Страница не найдена.
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap listing listing--404">
	<header class="listing__head">
		<div>
			<p class="listing__kicker">404</p>
			<h1 class="listing__title"><?php esc_html_e( 'Здесь тишина', 'musicworldua' ); ?></h1>
			<div class="listing__desc"><p><?php esc_html_e( 'Такой страницы нет: возможно, адрес изменился. Найдите материал поиском или начните с главной.', 'musicworldua' ); ?></p></div>
		</div>
	</header>
	<?php
	get_template_part(
		'template-parts/empty',
		null,
		array(
			'message' => __( 'Поиск по сайту и основные разделы:', 'musicworldua' ),
			'search'  => true,
		)
	);
	?>
</div>
<?php
get_footer();
