<?php
/**
 * Fallback list.
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="stitle">
	<h1><?php echo sonnet_wood_safe_title( sonnet_wood_archive_title() ); // Escaped inside. ?></h1>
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
	<?php get_template_part( 'template-parts/empty' ); ?>
<?php endif; ?>
<?php
get_footer();
