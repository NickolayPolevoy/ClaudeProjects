<?php
/**
 * Блок «Рубрики»: плитки з описом і лічильником. На нього веде пункт меню «Рубрики» (#rubryky).
 * Аргументи: title (string), note (string — фраза під заголовком).
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hardwareua_rubrics = hardwareua_rubrics();
if ( ! $hardwareua_rubrics ) {
	return;
}
$hardwareua_title = isset( $args['title'] ) ? (string) $args['title'] : __( 'Рубрики', 'hardwareua' );
$hardwareua_note  = isset( $args['note'] ) ? (string) $args['note'] : '';
// Поки на сайті немає жодного запису, підпис «готуються» під кожною плиткою лише повторює вступ.
$hardwareua_any = (int) wp_count_posts( 'post' )->publish > 0;
?>
<section class="wrap rubrics" id="rubryky" aria-labelledby="rubryky-title">
	<header class="section-head">
		<h2 class="section-head__title" id="rubryky-title"><?php echo esc_html( $hardwareua_title ); ?></h2>
		<?php if ( '' !== $hardwareua_note ) : ?>
			<p class="section-head__desc"><?php echo esc_html( $hardwareua_note ); ?></p>
		<?php endif; ?>
	</header>
	<ul class="rubrics__grid">
		<?php foreach ( $hardwareua_rubrics as $hardwareua_rubric ) : ?>
			<li class="rubric">
				<?php echo hardwareua_chip_svg( 26, 'chip-mark rubric__mark' ); // Статична розмітка. ?>
				<h3 class="rubric__title"><a class="card__link" href="<?php echo esc_url( get_category_link( $hardwareua_rubric ) ); ?>"><?php echo hardwareua_safe_title( $hardwareua_rubric->name ); // Екрановано всередині. ?></a></h3>
				<?php if ( $hardwareua_rubric->description ) : ?>
					<p class="rubric__desc"><?php echo esc_html( wp_strip_all_tags( $hardwareua_rubric->description ) ); ?></p>
				<?php endif; ?>
				<?php if ( (int) $hardwareua_rubric->count > 0 ) : ?>
					<p class="meta"><?php echo esc_html( hardwareua_count_label( (int) $hardwareua_rubric->count ) ); ?></p>
				<?php elseif ( $hardwareua_any ) : ?>
					<p class="meta"><?php esc_html_e( 'Перші матеріали готуються', 'hardwareua' ); ?></p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
