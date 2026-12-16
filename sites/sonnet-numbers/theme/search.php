<?php
/**
 * Search results.
 *
 * @package sonnet-numbers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<header class="page-head">
	<h1>
		<?php
		/* translators: %s: search query. */
		echo esc_html( sprintf( __( 'Поиск: %s', 'sonnet-numbers' ), get_search_query( false ) ) );
		?>
	</h1>
	<?php get_search_form(); ?>
</header>

<?php if ( have_posts() ) : ?>
	<div class="cards">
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
	<?php sonnet_numbers_pagination(); ?>
<?php else : ?>
	<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Ничего не нашлось. Попробуйте другое слово или загляните в рубрики.', 'sonnet-numbers' ) ) ); ?>
<?php endif; ?>
<?php
get_footer();
