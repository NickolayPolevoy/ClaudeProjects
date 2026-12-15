<?php
/**
 * Запасной шаблон: список записей.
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
			<h1 class="listing__title"><?php esc_html_e( 'Материалы', 'musicworldua' ); ?></h1>
		</div>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="row">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', null, array( 'heading' => 'h2' ) );
			endwhile;
			?>
		</div>
		<?php musicworldua_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/empty' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
