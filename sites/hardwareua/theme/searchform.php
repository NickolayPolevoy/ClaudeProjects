<?php
/**
 * Форма пошуку. id поля унікальний: форма буває на сторінці двічі (шапка і результати).
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hardwareua_field_id = wp_unique_id( 'search-field-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="search-form__label" for="<?php echo esc_attr( $hardwareua_field_id ); ?>"><?php esc_html_e( 'Пошук по сайту', 'hardwareua' ); ?></label>
	<div class="search-form__row">
		<input type="search" id="<?php echo esc_attr( $hardwareua_field_id ); ?>" class="search-form__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Нейромережі, смартфон, паролі…', 'hardwareua' ); ?>">
		<button type="submit" class="search-form__submit"><?php esc_html_e( 'Знайти', 'hardwareua' ); ?></button>
	</div>
</form>
