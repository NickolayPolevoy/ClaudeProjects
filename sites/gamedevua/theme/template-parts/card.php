<?php
/**
 * Карточка записи. Аргументы: heading (h2|h3), excerpt (bool).
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gamedevua_heading = isset( $args['heading'] ) && in_array( $args['heading'], array( 'h2', 'h3' ), true ) ? $args['heading'] : 'h3';
$gamedevua_excerpt = ! isset( $args['excerpt'] ) || $args['excerpt'];
?>
<article <?php post_class( 'card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="card__media">
			<?php
			the_post_thumbnail(
				'gamedevua-card',
				array(
					'loading' => 'lazy',
					'alt'     => wp_strip_all_tags( get_the_title() ),
					'sizes'   => '(max-width: 640px) 100vw, (max-width: 1100px) 50vw, 400px',
				)
			);
			?>
		</div>
	<?php endif; ?>
	<div class="card__body">
		<p class="meta"><?php gamedevua_category_label(); ?><?php gamedevua_posted_on(); ?></p>
		<<?php echo tag_escape( $gamedevua_heading ); ?> class="card__title">
			<a class="card__link" href="<?php the_permalink(); ?>"><?php echo gamedevua_post_title(); // Уже экранировано. ?></a>
		</<?php echo tag_escape( $gamedevua_heading ); ?>>
		<?php if ( $gamedevua_excerpt ) : ?>
			<p class="card__excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
		<?php endif; ?>
	</div>
</article>
