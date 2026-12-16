<?php
/**
 * Search results.
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="stitle">
	<h1>
		<?php
		/* translators: %s: search query. */
		echo esc_html( sprintf( __( 'Search: %s', 'sonnet-wood' ), get_search_query( false ) ) );
		?>
	</h1>
</div>

<div class="search-page">
	<?php get_search_form(); ?>
</div>

<?php if ( have_posts() ) : ?>
	<div class="three three--rest">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part(
				'template-parts/card',
				null,
				array(
					'post'    => get_post(),
					'heading' => 'h2',
				)
			);
		endwhile;
		?>
	</div>
	<?php sonnet_wood_pagination(); ?>
<?php else : ?>
	<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Nothing matched that search. Try another word, or browse a section.', 'sonnet-wood' ) ) ); ?>
<?php endif; ?>
<?php
get_footer();
