<?php
/**
 * Результаты поиска.
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap listing">
	<header class="listing__head">
		<div>
			<p class="listing__kicker"><?php esc_html_e( 'Поиск', 'musicworldua' ); ?></p>
			<h1 class="listing__title">
				<?php
				/* translators: %s: поисковый запрос. */
				echo musicworldua_safe_title( sprintf( __( 'Результаты: «%s»', 'musicworldua' ), get_search_query( false ) ) ); // Уже экранировано.
				?>
			</h1>
			<div class="listing__search"><?php get_search_form(); ?></div>
		</div>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="row">
			<?php
			while ( have_posts() ) :
				the_post();
				if ( 'post' === get_post_type() ) {
					get_template_part( 'template-parts/card', null, array( 'heading' => 'h2' ) );
				} else {
					get_template_part(
						'template-parts/card',
						'page',
						array(
							'title' => get_the_title(),
							'url'   => get_permalink(),
							'post'  => get_post(),
						)
					);
				}
			endwhile;
			?>
		</div>
		<?php musicworldua_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Ничего не нашлось. Попробуйте другое слово или загляните в разделы сайта.', 'musicworldua' ) ) ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
