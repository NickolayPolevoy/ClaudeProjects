<?php
/**
 * Тело статической страницы.
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'entry entry--page' ); ?>>
	<header class="entry__header wrap wrap--text">
		<h1 class="entry__title"><?php echo gamedevua_post_title(); // Уже экранировано. ?></h1>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="entry__media wrap wrap--wide">
			<?php
			the_post_thumbnail(
				'gamedevua-hero',
				array(
					'loading'       => false,
					'fetchpriority' => 'high',
					'alt'           => wp_strip_all_tags( get_the_title() ),
					'sizes'         => '(max-width: 1040px) 100vw, 1000px',
				)
			);
			?>
		</figure>
	<?php endif; ?>

	<div class="entry__content wrap wrap--text">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<nav class="page-links-nav" aria-label="' . esc_attr__( 'Части страницы', 'gamedevua' ) . '">',
				'after'  => '</nav>',
			)
		);
		?>
	</div>
</article>
