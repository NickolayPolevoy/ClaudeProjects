<?php
/**
 * Форма поиска.
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gamedevua_field_id = wp_unique_id( 'search-field-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="search-form__label" for="<?php echo esc_attr( $gamedevua_field_id ); ?>"><?php esc_html_e( 'Поиск по сайту', 'gamedevua' ); ?></label>
	<div class="search-form__row">
		<input type="search" id="<?php echo esc_attr( $gamedevua_field_id ); ?>" class="search-form__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Движок, жанр, профессия…', 'gamedevua' ); ?>">
		<button type="submit" class="search-form__submit"><?php esc_html_e( 'Найти', 'gamedevua' ); ?></button>
	</div>
</form>
