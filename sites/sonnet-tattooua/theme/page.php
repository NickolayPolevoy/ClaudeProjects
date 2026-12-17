<?php
/**
 * Page: heading, framed picture, text in the article column.
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'article' ); ?>>
		<header class="article__head col">
			<h1><?php echo sonnet_tattooua_post_title(); // Escaped inside. ?></h1>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="article__hero">
				<div class="frame">
				<?php
				the_post_thumbnail(
					'full',
					array(
						'alt'           => sonnet_tattooua_thumbnail_alt(),
						'loading'       => false,
						'fetchpriority' => 'high',
						'sizes'         => '(min-width: 960px) 920px, 100vw',
					)
				);
				?>
				</div>
			</div>
		<?php endif; ?>

		<div class="col">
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
