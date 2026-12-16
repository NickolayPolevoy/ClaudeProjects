<?php
/**
 * Fallback loop for listings.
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
		<?php if ( have_posts() ) : ?>
			<div class="story-list__grid">
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<?php get_template_part( 'template-parts/card', 'story' ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Пока нет новостей.', 'autosportua-theme' ); ?></p>
		<?php endif; ?>
	</div>
	<?php get_template_part( 'template-parts/sidebar' ); ?>
</main>
<?php
get_footer();
