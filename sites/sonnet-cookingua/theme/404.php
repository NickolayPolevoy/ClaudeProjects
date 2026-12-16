<?php
/**
 * Not found.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<header class="page-head">
	<h1><?php esc_html_e( '404: такої сторінки немає', 'sonnet-cookingua' ); ?></h1>
	<p><?php esc_html_e( 'Адреса могла змінитися або в ній є помилка. Спробуйте пошук чи одну з рубрик.', 'sonnet-cookingua' ); ?></p>
	<?php get_search_form(); ?>
</header>
<?php
get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Почніть з однієї з рубрик.', 'sonnet-cookingua' ) ) );

get_footer();
