<?php
/**
 * Fallback list.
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
		<h1><?php echo scienceua_safe_title( scienceua_archive_title() ); // Escaped inside. ?></h1>
	</header>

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
		<?php get_template_part( 'template-parts/empty' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
