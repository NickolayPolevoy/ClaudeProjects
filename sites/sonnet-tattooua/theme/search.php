<?php
/**
 * Search results.
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<header class="wrap page-head">
	<h1>
		<?php
		/* translators: %s: search query. */
		echo esc_html( sprintf( __( 'Поиск: %s', 'sonnet-tattooua' ), get_search_query( false ) ) );
		?>
	</h1>
	<?php get_search_form(); ?>
</header>

<?php if ( have_posts() ) : ?>
	<div class="wrap cards">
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
	<?php sonnet_tattooua_pagination(); ?>
<?php else : ?>
	<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Ничего не нашлось. Попробуйте другое слово или загляните в рубрики.', 'sonnet-tattooua' ) ) ); ?>
<?php endif; ?>
<?php
get_footer();
