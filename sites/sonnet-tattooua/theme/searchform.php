<?php
/**
 * Search form. It appears twice on the search page, hence the unique field id.
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_tattooua_field = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $sonnet_tattooua_field ); ?>"><?php esc_html_e( 'Поиск по сайту', 'sonnet-tattooua' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $sonnet_tattooua_field ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Олд-скул, эскиз, ласточка…', 'sonnet-tattooua' ); ?>">
	<button type="submit"><?php esc_html_e( 'Найти', 'sonnet-tattooua' ); ?></button>
</form>
