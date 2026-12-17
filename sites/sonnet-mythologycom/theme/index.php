<?php
/**
 * Fallback list.
 *
 * @package sonnet-mythology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap">
	<header class="page-head">
		<h1><?php echo sonnet_mythology_safe_title( sonnet_mythology_archive_title() ); // Escaped inside. ?></h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="cards">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', null, array( 'post' => get_post() ) );
			endwhile;
			?>
		</div>
		<?php sonnet_mythology_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/empty' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
