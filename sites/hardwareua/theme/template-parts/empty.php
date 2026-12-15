<?php
/**
 * Порожній стан. Аргументи: message (string), search (bool), rubrics (bool — посилання на рубрики).
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hardwareua_message = isset( $args['message'] ) ? (string) $args['message'] : __( 'Поки що тут немає матеріалів.', 'hardwareua' );
?>
<div class="empty">
	<?php echo hardwareua_chip_svg( 56, 'chip-mark empty__mark' ); // Статична розмітка. ?>
	<p class="empty__text"><?php echo esc_html( $hardwareua_message ); ?></p>
	<?php if ( ! empty( $args['search'] ) ) : ?>
		<?php get_search_form(); ?>
	<?php endif; ?>
	<?php
	if ( ! empty( $args['rubrics'] ) ) :
		$hardwareua_rubrics = hardwareua_rubrics();
		if ( $hardwareua_rubrics ) :
			?>
			<ul class="page-links">
				<?php foreach ( $hardwareua_rubrics as $hardwareua_rubric ) : ?>
					<li><a href="<?php echo esc_url( get_category_link( $hardwareua_rubric ) ); ?>"><?php echo hardwareua_safe_title( $hardwareua_rubric->name ); // Екрановано всередині. ?></a></li>
				<?php endforeach; ?>
			</ul>
			<?php
		endif;
	endif;
	?>
	<?php hardwareua_page_links(); ?>
</div>
