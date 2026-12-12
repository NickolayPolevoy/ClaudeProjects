<?php
/**
 * Запасной шаблон: лента записей (например, страница записей при статической главной).
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap listing">
	<header class="listing__head">
		<h1 class="listing__title">
			<?php
			$gamedevua_posts_page = (int) get_option( 'page_for_posts' );
			echo $gamedevua_posts_page ? gamedevua_post_title( $gamedevua_posts_page ) : esc_html__( 'Все материалы', 'gamedevua' ); // Экранировано.
			?>
		</h1>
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
		<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Пока нет записей.', 'gamedevua' ) ) ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
