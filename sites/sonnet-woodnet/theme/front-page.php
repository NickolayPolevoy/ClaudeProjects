<?php
/**
 * Front page: a top block with the latest posts, then a row per section.
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'page' === get_option( 'show_on_front' ) ) {
	get_template_part( 'page' );
	return;
}

get_header();

$sonnet_wood_sections = sonnet_wood_home_sections();
$sonnet_wood_top      = get_posts( array( 'numberposts' => 3 ) );
?>
<div class="stitle">
	<h1><?php echo sonnet_wood_safe_title( sonnet_wood_home_title() ); // Escaped inside. ?></h1>
</div>

<?php if ( $sonnet_wood_top ) : ?>
	<div class="grid">
		<div class="grid__lead">
			<?php
			get_template_part(
				'template-parts/card',
				null,
				array(
					'post'     => $sonnet_wood_top[0],
					'variant'  => 'lead',
					'heading'  => 'h2',
					'priority' => true,
				)
			);
			?>
		</div>
		<div class="grid__stack">
			<?php
			foreach ( array_slice( $sonnet_wood_top, 1 ) as $sonnet_wood_post ) {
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
		<?php get_template_part( 'template-parts/rail', null, array( 'sections' => $sonnet_wood_sections ) ); ?>
	</div>

	<?php
	$sonnet_wood_shown = wp_list_pluck( $sonnet_wood_top, 'ID' );
	$sonnet_wood_row   = 0;
	foreach ( $sonnet_wood_sections as $sonnet_wood_section ) {
		if ( 'category' !== $sonnet_wood_section['type'] ) {
			continue;
		}
		get_template_part(
			'template-parts/section',
			null,
			array(
				'section' => $sonnet_wood_section,
				'shown'   => $sonnet_wood_shown,
				'mirror'  => 1 === $sonnet_wood_row % 2,
			)
		);
		++$sonnet_wood_row;
	}
	?>
<?php else : ?>
	<?php get_template_part( 'template-parts/empty' ); ?>
<?php endif; ?>
<?php
get_footer();
