<?php
/**
 * Rubric and author archives: heading with description, one wide card, then rows of three.
 *
 * @package sonnet-mythology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wp_query;
$sonnet_mythology_posts = $wp_query->posts;
$sonnet_mythology_note  = is_author()
	? trim( (string) get_the_author_meta( 'description', (int) get_queried_object_id() ) )
	: trim( wp_strip_all_tags( term_description() ) );
$sonnet_mythology_first = ! is_paged();
$sonnet_mythology_rest  = $sonnet_mythology_first ? array_slice( $sonnet_mythology_posts, 1 ) : $sonnet_mythology_posts;
$sonnet_mythology_slot  = is_category() ? sonnet_mythology_category_slot( get_queried_object() ) : 0;
?>
<div class="wrap">
	<header class="page-head c-<?php echo (int) $sonnet_mythology_slot; ?>">
		<h1><?php echo sonnet_mythology_safe_title( sonnet_mythology_archive_title() ); // Escaped inside. ?></h1>
		<?php if ( '' !== $sonnet_mythology_note ) : ?>
			<p class="page-head__note"><?php echo esc_html( $sonnet_mythology_note ); ?></p>
		<?php endif; ?>
	</header>

	<?php if ( $sonnet_mythology_posts && $sonnet_mythology_first ) : ?>
		<div class="archive-lead">
			<?php
			get_template_part(
				'template-parts/card',
				null,
				array(
					'post'     => $sonnet_mythology_posts[0],
					'variant'  => 'wide',
					'priority' => true,
				)
			);
			?>
		</div>
	<?php endif; ?>

	<?php if ( $sonnet_mythology_rest ) : ?>
		<div class="cards">
			<?php
			foreach ( $sonnet_mythology_rest as $sonnet_mythology_post ) {
				get_template_part( 'template-parts/card', null, array( 'post' => $sonnet_mythology_post ) );
			}
			?>
		</div>
	<?php endif; ?>

	<?php
	if ( $sonnet_mythology_posts ) {
		sonnet_mythology_pagination();
	} else {
		get_template_part( 'template-parts/empty', null, array( 'message' => __( 'The first essays in this rubric are on the way.', 'sonnet-mythology' ) ) );
	}
	?>
</div>
<?php
get_footer();
