<?php
/**
 * Тіло сторінки.
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'entry entry--page' ); ?>>
	<header class="entry__head wrap wrap--text">
		<h1 class="entry__title"><?php echo hardwareua_post_title(); // Екрановано всередині. ?></h1>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="entry__media wrap wrap--media">
			<?php
			the_post_thumbnail(
				'hardwareua-hero',
				array(
					'loading'       => false,
					'fetchpriority' => 'high',
					'alt'           => hardwareua_thumbnail_alt(),
					'sizes'         => '(max-width: 960px) 100vw, 920px',
				)
			);
			?>
		</figure>
	<?php endif; ?>

	<div class="entry__content wrap wrap--text">
		<?php the_content(); ?>
	</div>
</article>
