<?php
/**
 * Сторінку не знайдено.
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap listing listing--404">
	<header class="listing__head">
		<div>
			<p class="kicker">404</p>
			<h1 class="listing__title"><?php esc_html_e( 'Такої сторінки немає', 'hardwareua' ); ?></h1>
			<div class="listing__desc"><p><?php esc_html_e( 'Можливо, адреса змінилася або в ній помилка. Знайдіть матеріал пошуком чи почніть з рубрик.', 'hardwareua' ); ?></p></div>
		</div>
	</header>
	<?php
	get_template_part(
		'template-parts/empty',
		null,
		array(
			'message' => __( 'Пошук по сайту, рубрики й сторінки проєкту:', 'hardwareua' ),
			'search'  => true,
			'rubrics' => true,
		)
	);
	?>
</div>
<?php
get_footer();
