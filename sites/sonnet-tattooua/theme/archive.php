<?php
/**
 * Section, tag and author archives: heading, description, rows of three cards.
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$sonnet_tattooua_note = is_author()
	? trim( (string) get_the_author_meta( 'description', (int) get_queried_object_id() ) )
	: trim( wp_strip_all_tags( term_description() ) );
?>
<header class="wrap page-head">
	<h1><?php echo sonnet_tattooua_safe_title( sonnet_tattooua_archive_title() ); // Escaped inside. ?></h1>
	<?php if ( '' !== $sonnet_tattooua_note ) : ?>
		<p><?php echo esc_html( $sonnet_tattooua_note ); ?></p>
	<?php endif; ?>
</header>

<?php if ( have_posts() ) : ?>
	<div class="wrap cards">
		<?php
		$sonnet_tattooua_first = true;
		while ( have_posts() ) :
			the_post();
			get_template_part(
				'template-parts/card',
				null,
				array(
					'post'     => get_post(),
					'heading'  => 'h2',
					'priority' => $sonnet_tattooua_first,
				)
			);
			$sonnet_tattooua_first = false;
		endwhile;
		?>
	</div>
	<?php sonnet_tattooua_pagination(); ?>
<?php else : ?>
	<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Первые статьи этой рубрики уже пишутся.', 'sonnet-tattooua' ) ) ); ?>
<?php endif; ?>
<?php
get_footer();
