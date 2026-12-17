<?php
/**
 * Not found.
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<header class="wrap page-head">
	<h1><?php esc_html_e( 'Такой страницы нет', 'sonnet-tattooua' ); ?></h1>
	<p><?php esc_html_e( 'Возможно, адрес изменился. Найдите статью поиском или начните с одной из рубрик.', 'sonnet-tattooua' ); ?></p>
	<?php get_search_form(); ?>
</header>
<?php
get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Рубрики сайта', 'sonnet-tattooua' ) ) );

get_footer();
