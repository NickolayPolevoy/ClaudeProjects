<?php
/**
 * Category, author, and date listings.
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
			<?php if ( is_author() ) : ?>
				<p class="archive-lead__kicker"><?php esc_html_e( 'Автор', 'autosportua-theme' ); ?></p>
			<?php else : ?>
				<p class="archive-lead__kicker"><?php esc_html_e( 'Рубрика', 'autosportua-theme' ); ?></p>
			<?php endif; ?>
			<h1><?php the_archive_title(); ?></h1>
			<?php the_archive_description( '<div class="archive-lead__text">', '</div>' ); ?>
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
			<p><?php esc_html_e( 'Пока нет новостей.', 'autosportua-theme' ); ?></p>
		<?php endif; ?>
	</div>
	<?php get_template_part( 'template-parts/sidebar' ); ?>
</main>
<?php
get_footer();
