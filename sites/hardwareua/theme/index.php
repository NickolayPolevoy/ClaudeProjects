<?php
/**
 * Запасний шаблон: список записів.
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap listing">
	<header class="listing__head">
		<div>
			<h1 class="listing__title"><?php esc_html_e( 'Матеріали', 'hardwareua' ); ?></h1>
		</div>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="grid-2">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', null, array( 'heading' => 'h2' ) );
			endwhile;
			?>
		</div>
		<?php hardwareua_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/empty', null, array( 'rubrics' => true ) ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
