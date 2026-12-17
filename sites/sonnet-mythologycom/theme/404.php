<?php
/**
 * Not found.
 *
 * @package sonnet-mythology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap">
	<header class="page-head">
		<h1><?php esc_html_e( 'Page not found', 'sonnet-mythology' ); ?></h1>
	</header>
	<div class="search-page">
		<?php get_search_form(); ?>
	</div>
	<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'There is nothing at this address. Search the site or start from a rubric.', 'sonnet-mythology' ) ) ); ?>
</div>
<?php
get_footer();
