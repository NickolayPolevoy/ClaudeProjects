<?php
/**
 * Section and author archives: one large card, two small ones, the description, then rows of three.
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wp_query;
$sonnet_wood_posts = $wp_query->posts;
$sonnet_wood_note  = is_author()
	? trim( (string) get_the_author_meta( 'description', (int) get_queried_object_id() ) )
	: trim( wp_strip_all_tags( term_description() ) );
$sonnet_wood_first = ! is_paged();
$sonnet_wood_rest  = $sonnet_wood_first ? array_slice( $sonnet_wood_posts, 3 ) : $sonnet_wood_posts;
?>
<div class="stitle">
	<h1><?php echo sonnet_wood_safe_title( sonnet_wood_archive_title() ); // Escaped inside. ?></h1>
</div>

<?php if ( $sonnet_wood_posts && $sonnet_wood_first ) : ?>
	<div class="grid grid--archive">
		<div class="grid__lead">
			<?php
			get_template_part(
				'template-parts/card',
				null,
				array(
					'post'     => $sonnet_wood_posts[0],
					'variant'  => 'lead',
					'heading'  => 'h2',
					'priority' => true,
				)
			);
			?>
		</div>
		<div class="grid__stack">
			<?php
			foreach ( array_slice( $sonnet_wood_posts, 1, 2 ) as $sonnet_wood_post ) {
				get_template_part(
					'template-parts/card',
					null,
					array(
						'post'    => $sonnet_wood_post,
						'heading' => 'h2',
					)
				);
			}
			?>
		</div>
		<?php if ( '' !== $sonnet_wood_note ) : ?>
			<p class="grid__note"><?php echo esc_html( $sonnet_wood_note ); ?></p>
		<?php endif; ?>
	</div>
<?php elseif ( '' !== $sonnet_wood_note ) : ?>
	<p class="lede"><?php echo esc_html( $sonnet_wood_note ); ?></p>
<?php endif; ?>

<?php if ( $sonnet_wood_rest ) : ?>
	<div class="three three--rest">
		<?php
		foreach ( $sonnet_wood_rest as $sonnet_wood_post ) {
			get_template_part(
				'template-parts/card',
				null,
				array(
					'post'    => $sonnet_wood_post,
					'heading' => 'h2',
				)
			);
		}
		?>
	</div>
<?php endif; ?>

<?php
if ( $sonnet_wood_posts ) {
	sonnet_wood_pagination();
} else {
	get_template_part( 'template-parts/empty', null, array( 'message' => __( 'The first stories in this section are on the way.', 'sonnet-wood' ) ) );
}

get_footer();
