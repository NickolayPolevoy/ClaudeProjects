<?php
/**
 * Front page: heading, the latest post with a title plate, then a flash sheet per section and page links.
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'page' === get_option( 'show_on_front' ) ) {
	get_template_part( 'page' );
	return;
}

get_header();

$sonnet_tattooua_sections = sonnet_tattooua_home_sections();
$sonnet_tattooua_top      = get_posts( array( 'numberposts' => 1 ) );
$sonnet_tattooua_intro    = trim( (string) get_theme_mod( 'home_intro', sonnet_tattooua_home_intro_default() ) );
?>
<div class="wrap intro">
	<h1><?php echo sonnet_tattooua_safe_title( sonnet_tattooua_home_title() ); // Escaped inside. ?></h1>
	<?php if ( '' !== $sonnet_tattooua_intro ) : ?>
		<p><?php echo esc_html( $sonnet_tattooua_intro ); ?></p>
	<?php endif; ?>
</div>

<?php if ( $sonnet_tattooua_top ) : ?>
	<?php $sonnet_tattooua_lead = $sonnet_tattooua_top[0]; ?>
	<div class="wrap">
		<article class="lead-card">
			<div class="lead-card__media frame">
				<?php
				echo get_the_post_thumbnail(
					$sonnet_tattooua_lead,
					'full',
					array(
						'alt'           => sonnet_tattooua_thumbnail_alt( $sonnet_tattooua_lead ),
						'loading'       => false,
						'fetchpriority' => 'high',
						'sizes'         => '(min-width: 1160px) 1098px, 100vw',
					)
				);
				?>
			</div>
			<div class="plate">
				<h2><a href="<?php echo esc_url( get_permalink( $sonnet_tattooua_lead ) ); ?>"><?php echo sonnet_tattooua_post_title( $sonnet_tattooua_lead ); // Escaped inside. ?></a></h2>
				<?php if ( has_excerpt( $sonnet_tattooua_lead ) ) : ?>
					<p><?php echo esc_html( get_the_excerpt( $sonnet_tattooua_lead ) ); ?></p>
				<?php endif; ?>
				<?php sonnet_tattooua_category_tag( $sonnet_tattooua_lead ); ?>
			</div>
		</article>
	</div>
<?php endif; ?>

<?php
$sonnet_tattooua_shown = wp_list_pluck( $sonnet_tattooua_top, 'ID' );
$sonnet_tattooua_index = 0;
if ( $sonnet_tattooua_top ) {
	foreach ( $sonnet_tattooua_sections as $sonnet_tattooua_section ) {
		if ( 'category' === $sonnet_tattooua_section['type'] ) {
			get_template_part(
				'template-parts/section',
				null,
				array(
					'section' => $sonnet_tattooua_section,
					'shown'   => $sonnet_tattooua_shown,
					'flip'    => 1 === $sonnet_tattooua_index++ % 2,
				)
			);
			continue;
		}
		?>
		<aside class="wrap">
			<div class="pagelink">
				<div>
					<h2><a href="<?php echo esc_url( $sonnet_tattooua_section['url'] ); ?>"><?php echo sonnet_tattooua_safe_title( $sonnet_tattooua_section['title'] ); // Escaped inside. ?></a></h2>
					<?php if ( $sonnet_tattooua_section['post'] && has_excerpt( $sonnet_tattooua_section['post'] ) ) : ?>
						<p><?php echo esc_html( get_the_excerpt( $sonnet_tattooua_section['post'] ) ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</aside>
		<?php
	}
} else {
	get_template_part( 'template-parts/empty' );
}

get_footer();
