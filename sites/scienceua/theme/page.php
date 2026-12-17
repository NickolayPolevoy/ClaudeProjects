<?php
/**
 * Page: title, optional picture and the text column.
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'article wrap' ); ?>>
		<header class="article__head">
			<h1><?php echo scienceua_post_title(); // Escaped inside. ?></h1>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="article__hero media">
				<?php
				the_post_thumbnail(
					'full',
					array(
						'alt'           => scienceua_thumbnail_alt(),
						'loading'       => false,
						'fetchpriority' => 'high',
						'sizes'         => '(min-width: 961px) 840px, 100vw',
					)
				);
				?>
			</div>
		<?php endif; ?>

		<div class="article__body">
			<div class="entry">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
