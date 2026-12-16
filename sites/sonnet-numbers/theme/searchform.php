<?php
/**
 * Search form. It appears twice on the search page, hence the unique field id.
 *
 * @package sonnet-numbers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_numbers_field = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $sonnet_numbers_field ); ?>"><?php esc_html_e( 'Поиск по сайту', 'sonnet-numbers' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $sonnet_numbers_field ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Тринадцать, Фибоначчи, парадокс…', 'sonnet-numbers' ); ?>">
	<button type="submit"><?php esc_html_e( 'Найти', 'sonnet-numbers' ); ?></button>
</form>
