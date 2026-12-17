<?php
/**
 * Search form. It appears twice on the search page, hence the unique field id.
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$scienceua_field = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $scienceua_field ); ?>"><?php esc_html_e( 'Пошук по сайту', 'scienceua' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $scienceua_field ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Гроза, сон, інтернет…', 'scienceua' ); ?>">
	<button type="submit"><?php esc_html_e( 'Шукати', 'scienceua' ); ?></button>
</form>
