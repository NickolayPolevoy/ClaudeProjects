<?php
/**
 * Section, tag and author archives: heading, description, rows of three.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$sonnet_cookingua_note = is_author()
	? trim( (string) get_the_author_meta( 'description', (int) get_queried_object_id() ) )
	: trim( wp_strip_all_tags( term_description() ) );
?>
<header class="page-head">
	<h1><?php echo sonnet_cookingua_safe_title( sonnet_cookingua_archive_title() ); // Escaped inside. ?></h1>
	<?php if ( '' !== $sonnet_cookingua_note ) : ?>
		<p><?php echo esc_html( $sonnet_cookingua_note ); ?></p>
	<?php endif; ?>
</header>

<?php if ( have_posts() ) : ?>
	<div class="cards">
		<?php
		$sonnet_cookingua_first = true;
		while ( have_posts() ) :
			the_post();
			get_template_part(
				'template-parts/card',
				null,
				array(
					'post'     => get_post(),
					'heading'  => 'h2',
					'priority' => $sonnet_cookingua_first,
				)
			);
			$sonnet_cookingua_first = false;
		endwhile;
		?>
	</div>
	<?php sonnet_cookingua_pagination(); ?>
<?php else : ?>
	<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Перші статті цієї рубрики вже готуються.', 'sonnet-cookingua' ) ) ); ?>
<?php endif; ?>
<?php
get_footer();
