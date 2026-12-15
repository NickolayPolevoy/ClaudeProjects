<?php
/**
 * Плашка-посилання на сторінку чи довільну адресу (пункт меню «Секції головної», результати пошуку).
 * Аргументи: title, url, post (WP_Post|null), heading (h2|h3).
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hardwareua_post    = ( isset( $args['post'] ) && $args['post'] instanceof WP_Post ) ? $args['post'] : null;
$hardwareua_title   = isset( $args['title'] ) ? (string) $args['title'] : '';
$hardwareua_url     = isset( $args['url'] ) ? (string) $args['url'] : '';
$hardwareua_heading = ( isset( $args['heading'] ) && 'h3' === $args['heading'] ) ? 'h3' : 'h2';
if ( '' === $hardwareua_url ) {
	return;
}
$hardwareua_text = ( $hardwareua_post && has_excerpt( $hardwareua_post ) ) ? $hardwareua_post->post_excerpt : '';
?>
<article class="callout">
	<?php if ( $hardwareua_post && has_post_thumbnail( $hardwareua_post ) ) : ?>
		<div class="callout__media">
			<?php
			echo get_the_post_thumbnail(
				$hardwareua_post,
				'hardwareua-card',
				array(
					'loading' => 'lazy',
					'alt'     => hardwareua_thumbnail_alt( $hardwareua_post ),
					'sizes'   => '(max-width: 640px) 100vw, 320px',
				)
			);
			?>
		</div>
	<?php endif; ?>
	<div class="callout__body">
		<<?php echo tag_escape( $hardwareua_heading ); ?> class="callout__title"><a class="card__link" href="<?php echo esc_url( $hardwareua_url ); ?>"><?php echo hardwareua_safe_title( $hardwareua_title ); // Екрановано всередині. ?></a></<?php echo tag_escape( $hardwareua_heading ); ?>>
		<?php if ( '' !== $hardwareua_text ) : ?>
			<p class="callout__text"><?php echo esc_html( $hardwareua_text ); ?></p>
		<?php endif; ?>
		<span class="callout__more" aria-hidden="true"><?php esc_html_e( 'Читати', 'hardwareua' ); ?> →</span>
	</div>
</article>
