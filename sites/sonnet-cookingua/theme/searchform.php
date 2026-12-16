<?php
/**
 * Search form. It appears more than once on a page, hence the unique field id.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_cookingua_field = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( sonnet_cookingua_home_url() ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $sonnet_cookingua_field ); ?>"><?php esc_html_e( 'Пошук по сайту', 'sonnet-cookingua' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $sonnet_cookingua_field ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Борщ, даші, спеції…', 'sonnet-cookingua' ); ?>">
	<button type="submit"><?php esc_html_e( 'Знайти', 'sonnet-cookingua' ); ?></button>
</form>
