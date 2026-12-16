<?php
/**
 * Not found.
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="stitle">
	<h1><?php esc_html_e( 'Page not found', 'sonnet-wood' ); ?></h1>
</div>
<div class="search-page">
	<?php get_search_form(); ?>
</div>
<?php
get_template_part( 'template-parts/empty', null, array( 'message' => __( 'There is nothing at this address. Search the site or start from a section.', 'sonnet-wood' ) ) );

get_footer();
