<?php
/**
 * Тело страницы.
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'entry entry--page' ); ?>>
	<header class="entry__header wrap wrap--text">
		<h1 class="entry__title"><?php echo musicworldua_post_title(); // Уже экранировано. ?></h1>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="entry__media wrap wrap--text">
			<?php
			the_post_thumbnail(
				'musicworldua-hero',
				array(
					'loading'       => false,
					'fetchpriority' => 'high',
					'alt'           => musicworldua_thumbnail_alt(),
					'sizes'         => '(max-width: 830px) 100vw, 780px',
				)
			);
			?>
		</figure>
	<?php endif; ?>

	<div class="entry__content wrap wrap--text">
		<?php the_content(); ?>
	</div>
</article>
