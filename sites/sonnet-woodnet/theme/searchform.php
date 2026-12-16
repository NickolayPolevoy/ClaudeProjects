<?php
/**
 * Search form. It appears twice on the search page, hence the unique field id.
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_wood_field = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $sonnet_wood_field ); ?>"><?php esc_html_e( 'Search the site', 'sonnet-wood' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $sonnet_wood_field ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Spoons, joints, walnut…', 'sonnet-wood' ); ?>">
	<button type="submit"><?php esc_html_e( 'Search', 'sonnet-wood' ); ?></button>
</form>
