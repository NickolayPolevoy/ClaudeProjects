<?php
/**
 * Строка-ссылка на страницу или произвольный адрес в секциях главной.
 * Аргументы: title, url, post (WP_Post|null).
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$musicworldua_post  = ( isset( $args['post'] ) && $args['post'] instanceof WP_Post ) ? $args['post'] : null;
$musicworldua_title = isset( $args['title'] ) ? (string) $args['title'] : '';
$musicworldua_url   = isset( $args['url'] ) ? (string) $args['url'] : '';
if ( '' === $musicworldua_url ) {
	return;
}
$musicworldua_text = ( $musicworldua_post && has_excerpt( $musicworldua_post ) ) ? $musicworldua_post->post_excerpt : '';
?>
<article class="pagelink">
	<div class="pagelink__text">
		<h2 class="pagelink__title"><a class="card__link" href="<?php echo esc_url( $musicworldua_url ); ?>"><?php echo musicworldua_safe_title( $musicworldua_title ); // Уже экранировано. ?></a></h2>
		<?php if ( '' !== $musicworldua_text ) : ?>
			<p class="pagelink__excerpt"><?php echo esc_html( $musicworldua_text ); ?></p>
		<?php endif; ?>
	</div>
	<span class="pagelink__more" aria-hidden="true"><?php esc_html_e( 'Читать', 'musicworldua' ); ?> →</span>
</article>
