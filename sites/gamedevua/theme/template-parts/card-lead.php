<?php
/**
 * Лид-материал главной: картинка на всю ширину, ниже крупный заголовок.
 * Картинка грузится сразу (без lazy): это первый экран.
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'lead' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="lead__media">
			<?php
			the_post_thumbnail(
				'gamedevua-hero',
				array(
					'loading'       => false,
					'fetchpriority' => 'high',
					'alt'           => wp_strip_all_tags( get_the_title() ),
					'sizes'         => '(max-width: 1240px) 100vw, 1200px',
				)
			);
			?>
		</div>
	<?php endif; ?>
	<div class="lead__body">
		<p class="meta"><span class="meta__flag"><?php esc_html_e( 'Главное', 'gamedevua' ); ?></span><?php gamedevua_category_label(); ?><?php gamedevua_posted_on(); ?></p>
		<h2 class="lead__title"><a class="card__link" href="<?php the_permalink(); ?>"><?php echo gamedevua_post_title(); // Уже экранировано. ?></a></h2>
		<p class="lead__excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
	</div>
</article>
