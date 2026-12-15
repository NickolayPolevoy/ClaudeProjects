<?php
/**
 * Рядок списку заголовків (вузька колонка секції): знак, заголовок, дата.
 * Аргументи: heading (h3|h4).
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hardwareua_heading = ( isset( $args['heading'] ) && 'h4' === $args['heading'] ) ? 'h4' : 'h3';
?>
<li class="row-item">
	<?php echo hardwareua_chip_svg( 18, 'chip-mark row-item__mark' ); // Статична розмітка. ?>
	<div class="row-item__body">
		<<?php echo tag_escape( $hardwareua_heading ); ?> class="row-item__title"><a class="card__link" href="<?php the_permalink(); ?>"><?php echo hardwareua_post_title(); // Екрановано всередині. ?></a></<?php echo tag_escape( $hardwareua_heading ); ?>>
		<p class="meta"><?php hardwareua_posted_on(); ?></p>
	</div>
</li>
