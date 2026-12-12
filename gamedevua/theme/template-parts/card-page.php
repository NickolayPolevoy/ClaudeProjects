<?php
/**
 * Плашка-ссылка на страницу или произвольный адрес в секциях главной.
 * Аргументы: title, url, post (WP_Post|null).
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gamedevua_post  = ( isset( $args['post'] ) && $args['post'] instanceof WP_Post ) ? $args['post'] : null;
$gamedevua_title = isset( $args['title'] ) ? (string) $args['title'] : '';
$gamedevua_url   = isset( $args['url'] ) ? (string) $args['url'] : '';
if ( '' === $gamedevua_url ) {
	return;
}
$gamedevua_text = '';
if ( $gamedevua_post ) {
	$gamedevua_text = has_excerpt( $gamedevua_post )
		? $gamedevua_post->post_excerpt
		: wp_trim_words( wp_strip_all_tags( strip_shortcodes( $gamedevua_post->post_content ) ), 22, '…' );
}
?>
<article class="promo">
	<?php if ( $gamedevua_post && has_post_thumbnail( $gamedevua_post ) ) : ?>
		<div class="promo__media">
			<?php
			echo get_the_post_thumbnail(
				$gamedevua_post,
				'gamedevua-card',
				array(
					'loading' => 'lazy',
					'alt'     => wp_strip_all_tags( get_the_title( $gamedevua_post ) ),
					'sizes'   => '(max-width: 640px) 100vw, 320px',
				)
			);
			?>
		</div>
	<?php endif; ?>
	<div class="promo__body">
		<h3 class="promo__title"><a class="card__link" href="<?php echo esc_url( $gamedevua_url ); ?>"><?php echo gamedevua_safe_title( $gamedevua_title ); // Уже экранировано. ?></a></h3>
		<?php if ( '' !== $gamedevua_text ) : ?>
			<p class="promo__text"><?php echo esc_html( $gamedevua_text ); ?></p>
		<?php endif; ?>
		<span class="promo__arrow" aria-hidden="true">→</span>
	</div>
</article>
