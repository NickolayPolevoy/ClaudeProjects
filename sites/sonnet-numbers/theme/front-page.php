<?php
/**
 * Front page: the latest post under a pinned note, then numbered rows per section and page notes.
 *
 * @package sonnet-numbers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'page' === get_option( 'show_on_front' ) ) {
	get_template_part( 'page' );
	return;
}

get_header();

$sonnet_numbers_sections = sonnet_numbers_home_sections();
$sonnet_numbers_top      = get_posts( array( 'numberposts' => 1 ) );
?>
<h1 class="home-title"><span><?php echo sonnet_numbers_safe_title( sonnet_numbers_home_title() ); // Escaped inside. ?></span></h1>

<?php if ( $sonnet_numbers_top ) : ?>
	<?php $sonnet_numbers_lead = $sonnet_numbers_top[0]; ?>
	<article class="feature">
		<div class="feature__media">
			<?php
			echo get_the_post_thumbnail(
				$sonnet_numbers_lead,
				'full',
				array(
					'alt'           => sonnet_numbers_thumbnail_alt( $sonnet_numbers_lead ),
					'loading'       => false,
					'fetchpriority' => 'high',
					'sizes'         => '(min-width: 1180px) 1116px, 100vw',
				)
			);
			?>
		</div>
		<div class="feature__note">
			<?php sonnet_numbers_category_tag( $sonnet_numbers_lead ); ?>
			<h2 class="feature__title"><a href="<?php echo esc_url( get_permalink( $sonnet_numbers_lead ) ); ?>"><?php echo sonnet_numbers_post_title( $sonnet_numbers_lead ); // Escaped inside. ?></a></h2>
			<?php if ( has_excerpt( $sonnet_numbers_lead ) ) : ?>
				<p class="feature__excerpt"><?php echo esc_html( get_the_excerpt( $sonnet_numbers_lead ) ); ?></p>
			<?php endif; ?>
			<p class="meta"><?php sonnet_numbers_posted_on( $sonnet_numbers_lead ); ?></p>
		</div>
	</article>
<?php endif; ?>

<?php
$sonnet_numbers_shown = wp_list_pluck( $sonnet_numbers_top, 'ID' );
$sonnet_numbers_index = 0;
if ( $sonnet_numbers_top ) {
	foreach ( $sonnet_numbers_sections as $sonnet_numbers_section ) {
		if ( 'category' === $sonnet_numbers_section['type'] ) {
			get_template_part(
				'template-parts/section',
				null,
				array(
					'section' => $sonnet_numbers_section,
					'shown'   => $sonnet_numbers_shown,
					'number'  => ++$sonnet_numbers_index,
				)
			);
			continue;
		}
		?>
		<aside class="note">
			<h2 class="note__title"><a href="<?php echo esc_url( $sonnet_numbers_section['url'] ); ?>"><?php echo sonnet_numbers_safe_title( $sonnet_numbers_section['title'] ); // Escaped inside. ?></a></h2>
			<?php if ( $sonnet_numbers_section['post'] && has_excerpt( $sonnet_numbers_section['post'] ) ) : ?>
				<p><?php echo esc_html( get_the_excerpt( $sonnet_numbers_section['post'] ) ); ?></p>
			<?php endif; ?>
		</aside>
		<?php
	}
} else {
	get_template_part( 'template-parts/empty' );
}

get_footer();
