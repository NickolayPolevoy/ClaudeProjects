<?php
/**
 * Пустое состояние. Аргументы: message (string), search (bool).
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gamedevua_message = isset( $args['message'] ) ? (string) $args['message'] : __( 'Пока нет записей.', 'gamedevua' );
?>
<div class="empty">
	<p class="empty__text"><?php echo esc_html( $gamedevua_message ); ?></p>
	<?php if ( ! empty( $args['search'] ) ) : ?>
		<?php get_search_form(); ?>
	<?php endif; ?>
	<?php gamedevua_page_links(); ?>
</div>
