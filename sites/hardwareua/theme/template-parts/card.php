<?php
/**
 * Картка запису з ілюстрацією.
 * Аргументи: heading (h2|h3), size (lg|md), excerpt (bool), lazy (bool, за замовчуванням true).
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hardwareua_heading = ( isset( $args['heading'] ) && 'h2' === $args['heading'] ) ? 'h2' : 'h3';
$hardwareua_size    = ( isset( $args['size'] ) && 'lg' === $args['size'] ) ? 'lg' : 'md';
$hardwareua_lazy    = ! isset( $args['lazy'] ) || $args['lazy'];
$hardwareua_excerpt = ! isset( $args['excerpt'] ) || $args['excerpt'];
?>
<article <?php post_class( 'card card--' . $hardwareua_size ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="card__media">
			<?php
			$hardwareua_attrs = array(
				'alt'   => hardwareua_thumbnail_alt(),
				'sizes' => 'lg' === $hardwareua_size ? '(max-width: 900px) 100vw, 720px' : '(max-width: 640px) 100vw, (max-width: 900px) 50vw, 380px',
			);
			if ( $hardwareua_lazy ) {
				$hardwareua_attrs['loading'] = 'lazy';
			} else {
				$hardwareua_attrs['loading']       = false;
				$hardwareua_attrs['fetchpriority'] = 'high';
			}
			the_post_thumbnail( 'lg' === $hardwareua_size ? 'hardwareua-hero' : 'hardwareua-card', $hardwareua_attrs );
			?>
		</div>
	<?php endif; ?>
	<div class="card__body">
		<<?php echo tag_escape( $hardwareua_heading ); ?> class="card__title"><a class="card__link" href="<?php the_permalink(); ?>"><?php echo hardwareua_post_title(); // Екрановано всередині. ?></a></<?php echo tag_escape( $hardwareua_heading ); ?>>
		<?php if ( $hardwareua_excerpt && has_excerpt() ) : ?>
			<p class="card__excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
		<?php endif; ?>
		<p class="meta"><?php hardwareua_category_link(); ?><span class="meta__dot" aria-hidden="true">·</span><?php hardwareua_posted_on(); ?></p>
	</div>
</article>
