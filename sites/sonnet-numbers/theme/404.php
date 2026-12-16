<?php
/**
 * Not found.
 *
 * @package sonnet-numbers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<header class="page-head">
	<h1><?php esc_html_e( '404: страница не найдена', 'sonnet-numbers' ); ?></h1>
	<p><?php esc_html_e( 'Такого адреса нет. 404 — тоже интересное число, но статья о нём ещё не написана.', 'sonnet-numbers' ); ?></p>
	<?php get_search_form(); ?>
</header>
<?php
get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Начните с одной из рубрик.', 'sonnet-numbers' ) ) );

get_footer();
