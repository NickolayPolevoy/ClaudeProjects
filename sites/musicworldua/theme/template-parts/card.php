<?php
/**
 * Карточка записи. Аргументы: heading (h2|h3), size (card|mini), lazy (bool, по умолчанию true).
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$musicworldua_heading = ( isset( $args['heading'] ) && 'h2' === $args['heading'] ) ? 'h2' : 'h3';
$musicworldua_lazy    = ! isset( $args['lazy'] ) || $args['lazy'];
?>
<article <?php post_class( 'tile' ); ?>>
	<div class="tile__media">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'musicworldua-card',
				array(
					'loading' => $musicworldua_lazy ? 'lazy' : false,
					'alt'     => musicworldua_thumbnail_alt(),
					'sizes'   => '(max-width: 640px) 100vw, (max-width: 1000px) 50vw, 400px',
				)
			);
		}
		?>
	</div>
	<div class="tile__body">
		<?php musicworldua_category_label(); ?>
		<<?php echo tag_escape( $musicworldua_heading ); ?> class="tile__title"><a class="card__link" href="<?php the_permalink(); ?>"><?php echo musicworldua_post_title(); // Уже экранировано. ?></a></<?php echo tag_escape( $musicworldua_heading ); ?>>
		<p class="meta"><?php musicworldua_author_link(); ?><span class="meta__dot" aria-hidden="true">·</span><?php musicworldua_posted_on(); ?></p>
	</div>
</article>
