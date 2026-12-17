<?php
/**
 * Search results.
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap">
	<header class="page-head">
		<h1>
			<?php
			/* translators: %s: search query. */
			echo esc_html( sprintf( __( 'Пошук: %s', 'scienceua' ), get_search_query( false ) ) );
			?>
		</h1>
	</header>

	<div class="search-page">
		<?php get_search_form(); ?>
	</div>

	<?php if ( have_posts() ) : ?>
		<div class="cards">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/feed-card', null, array( 'post' => get_post() ) );
			endwhile;
			?>
		</div>
		<?php scienceua_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'За цим запитом нічого не знайдено. Спробуйте інше слово або почніть з рубрики.', 'scienceua' ) ) ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
