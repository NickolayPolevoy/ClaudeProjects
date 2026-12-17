<?php
/**
 * Not found.
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap">
	<header class="page-head">
		<h1><?php esc_html_e( 'Сторінку не знайдено', 'scienceua' ); ?></h1>
	</header>
	<div class="search-page">
		<?php get_search_form(); ?>
	</div>
	<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'За цією адресою нічого немає. Скористайтеся пошуком або почніть з рубрики.', 'scienceua' ) ) ); ?>
</div>
<?php
get_footer();
