<?php
/**
 * Front page: the latest post with its title card over the picture, then the sections.
 * Section layouts alternate by their order in the home_sections menu.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'page' === get_option( 'show_on_front' ) ) {
	get_template_part( 'page' );
	return;
}

get_header();

$sonnet_cookingua_sections = sonnet_cookingua_home_sections();
$sonnet_cookingua_top      = get_posts( array( 'numberposts' => 1 ) );
?>
<h1 class="home-title"><?php echo sonnet_cookingua_safe_title( sonnet_cookingua_home_title() ); // Escaped inside. ?></h1>

<?php if ( $sonnet_cookingua_top ) : ?>
	<?php $sonnet_cookingua_lead = $sonnet_cookingua_top[0]; ?>
	<article class="feature">
		<div class="feature__media">
			<?php
			echo get_the_post_thumbnail(
				$sonnet_cookingua_lead,
				'full',
				array(
					'alt'           => sonnet_cookingua_thumbnail_alt( $sonnet_cookingua_lead ),
					'loading'       => false,
					'fetchpriority' => 'high',
					'sizes'         => '(min-width: 1180px) 1112px, 100vw',
				)
			);
			?>
		</div>
		<div class="feature__card">
			<?php sonnet_cookingua_category_tag( $sonnet_cookingua_lead ); ?>
			<h2 class="feature__title"><a href="<?php echo esc_url( get_permalink( $sonnet_cookingua_lead ) ); ?>"><?php echo sonnet_cookingua_post_title( $sonnet_cookingua_lead ); // Escaped inside. ?></a></h2>
			<?php if ( has_excerpt( $sonnet_cookingua_lead ) ) : ?>
				<p><?php echo esc_html( get_the_excerpt( $sonnet_cookingua_lead ) ); ?></p>
			<?php endif; ?>
			<p class="meta">
				<span><?php echo sonnet_cookingua_safe_title( (string) get_the_author_meta( 'display_name', (int) $sonnet_cookingua_lead->post_author ) ); // Escaped inside. ?></span>
				<?php sonnet_cookingua_posted_on( $sonnet_cookingua_lead ); ?>
			</p>
		</div>
	</article>
<?php endif; ?>

<?php
if ( $sonnet_cookingua_top ) {
	$sonnet_cookingua_shown = wp_list_pluck( $sonnet_cookingua_top, 'ID' );
	$sonnet_cookingua_index = 0;
	foreach ( $sonnet_cookingua_sections as $sonnet_cookingua_section ) {
		if ( 'category' === $sonnet_cookingua_section['type'] ) {
			get_template_part(
				'template-parts/section',
				null,
				array(
					'section' => $sonnet_cookingua_section,
					'shown'   => $sonnet_cookingua_shown,
					'index'   => $sonnet_cookingua_index++,
				)
			);
			continue;
		}
		?>
		<aside class="promo">
			<h2><a href="<?php echo esc_url( $sonnet_cookingua_section['url'] ); ?>"><?php echo sonnet_cookingua_safe_title( $sonnet_cookingua_section['title'] ); // Escaped inside. ?></a></h2>
			<?php if ( $sonnet_cookingua_section['post'] && has_excerpt( $sonnet_cookingua_section['post'] ) ) : ?>
				<p><?php echo esc_html( get_the_excerpt( $sonnet_cookingua_section['post'] ) ); ?></p>
			<?php endif; ?>
		</aside>
		<?php
	}
} else {
	get_template_part( 'template-parts/empty' );
}

get_footer();
