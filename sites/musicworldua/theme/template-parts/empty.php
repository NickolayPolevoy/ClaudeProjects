<?php
/**
 * Пустое состояние. Аргументы: message (string), search (bool).
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$musicworldua_message = isset( $args['message'] ) ? (string) $args['message'] : __( 'Пока нет записей.', 'musicworldua' );
?>
<div class="empty">
	<span class="eq eq--big" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></span>
	<p class="empty__text"><?php echo esc_html( $musicworldua_message ); ?></p>
	<?php if ( ! empty( $args['search'] ) ) : ?>
		<?php get_search_form(); ?>
	<?php endif; ?>
	<?php musicworldua_page_links(); ?>
</div>
