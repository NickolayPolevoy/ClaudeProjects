<?php
/**
 * Результаты поиска.
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wp_query;
?>
<div class="wrap listing">
	<header class="listing__head">
		<p class="listing__kicker"><?php esc_html_e( 'Поиск', 'gamedevua' ); ?></p>
		<h1 class="listing__title">
			<?php
			/* translators: %s: поисковый запрос. */
			echo esc_html( sprintf( __( '«%s»', 'gamedevua' ), get_search_query( false ) ) );
			?>
		</h1>
		<?php if ( have_posts() ) : ?>
			<p class="listing__desc">
				<?php
				/* translators: %d: число найденных материалов. */
				echo esc_html( sprintf( __( 'Найдено материалов: %d', 'gamedevua' ), (int) $wp_query->found_posts ) );
				?>
			</p>
		<?php endif; ?>
		<div class="listing__search"><?php get_search_form(); ?></div>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', null, array( 'heading' => 'h2' ) );
			endwhile;
			?>
		</div>
		<?php gamedevua_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Ничего не найдено. Попробуйте другие слова или загляните в разделы сайта.', 'gamedevua' ) ) ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
