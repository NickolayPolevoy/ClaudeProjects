<?php
/**
 * Search results.
 *
 * @package sonnet-mythology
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
			echo esc_html( sprintf( __( 'Search: %s', 'sonnet-mythology' ), get_search_query( false ) ) );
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
				get_template_part( 'template-parts/card', null, array( 'post' => get_post() ) );
			endwhile;
			?>
		</div>
		<?php sonnet_mythology_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Nothing matched that search. Try another word, or start from a rubric.', 'sonnet-mythology' ) ) ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
