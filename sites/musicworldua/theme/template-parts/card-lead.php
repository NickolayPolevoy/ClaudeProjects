<?php
/**
 * Большая плитка мозаики: картинка во всю плитку, текст поверх затемнения.
 * Первая картинка страницы — без lazy и с высоким приоритетом.
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'tile tile--big' ); ?>>
	<div class="tile__media">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'musicworldua-hero',
				array(
					'loading'       => false,
					'fetchpriority' => 'high',
					'alt'           => musicworldua_thumbnail_alt(),
					'sizes'         => '(max-width: 900px) 100vw, 620px',
				)
			);
		}
		?>
	</div>
	<div class="tile__body">
		<?php musicworldua_category_label(); ?>
		<h2 class="tile__title"><a class="card__link" href="<?php the_permalink(); ?>"><?php echo musicworldua_post_title(); // Уже экранировано. ?></a></h2>
		<?php if ( has_excerpt() ) : ?>
			<p class="tile__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
		<p class="meta"><?php musicworldua_author_link(); ?><span class="meta__dot" aria-hidden="true">·</span><?php musicworldua_posted_on(); ?></p>
	</div>
</article>
