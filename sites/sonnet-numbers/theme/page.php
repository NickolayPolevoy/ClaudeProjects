<?php
/**
 * Page: heading, picture, text on the same sheet as articles.
 *
 * @package sonnet-numbers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'article' ); ?>>
		<header class="article__head">
			<h1><?php echo sonnet_numbers_post_title(); // Escaped inside. ?></h1>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="article__hero">
				<?php
				the_post_thumbnail(
					'full',
					array(
						'alt'           => sonnet_numbers_thumbnail_alt(),
						'loading'       => false,
						'fetchpriority' => 'high',
						'sizes'         => '(min-width: 960px) 920px, 100vw',
					)
				);
				?>
			</div>
		<?php endif; ?>

		<div class="sheet">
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
