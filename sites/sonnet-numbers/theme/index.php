<?php
/**
 * Fallback list.
 *
 * @package sonnet-numbers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<header class="page-head">
	<h1><?php echo sonnet_numbers_safe_title( sonnet_numbers_archive_title() ); // Escaped inside. ?></h1>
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
	<?php get_template_part( 'template-parts/empty' ); ?>
<?php endif; ?>
<?php
get_footer();
