<?php
/**
 * Search results use the same cards as the listings.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content" class="wrap listing-layout">
	<div class="listing-layout__main">
		<header class="archive-lead">
			<p class="archive-lead__kicker"><?php esc_html_e( 'Поиск', 'autosportua-theme' ); ?></p>
			<h1>
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Результаты: %s', 'autosportua-theme' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="story-list__grid">
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<?php get_template_part( 'template-parts/card', 'story' ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Ничего не нашлось. Попробуйте другое слово.', 'autosportua-theme' ); ?></p>
		<?php endif; ?>
	</div>
	<?php get_template_part( 'template-parts/sidebar' ); ?>
</main>
<?php
get_footer();
