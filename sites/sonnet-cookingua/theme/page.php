<?php
/**
 * Page: heading, picture, text, the other language.
 *
 * @package sonnet-cookingua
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
			<h1><?php echo sonnet_cookingua_post_title(); // Escaped inside. ?></h1>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="article__hero">
				<?php
				the_post_thumbnail(
					'full',
					array(
						'alt'           => sonnet_cookingua_thumbnail_alt(),
						'loading'       => false,
						'fetchpriority' => 'high',
						'sizes'         => '(min-width: 900px) 860px, 100vw',
					)
				);
				?>
			</div>
		<?php endif; ?>

		<div class="entry">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>

		<div class="article__after">
			<?php get_template_part( 'template-parts/lang-note' ); ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
