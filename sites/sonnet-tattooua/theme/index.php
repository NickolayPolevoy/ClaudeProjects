<?php
/**
 * Fallback list.
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<header class="wrap page-head">
	<h1><?php echo sonnet_tattooua_safe_title( sonnet_tattooua_archive_title() ); // Escaped inside. ?></h1>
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
	<?php get_template_part( 'template-parts/empty' ); ?>
<?php endif; ?>
<?php
get_footer();
