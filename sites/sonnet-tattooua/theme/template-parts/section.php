<?php
/**
 * One home flash sheet for a category: a large card and two small ones, sides swapping row by row.
 *
 * Args: section (item of sonnet_tattooua_home_sections()), shown (ids above), flip (bool).
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_tattooua_section = $args['section'] ?? null;
if ( ! $sonnet_tattooua_section ) {
	return;
}
$sonnet_tattooua_term  = $sonnet_tattooua_section['term'];
$sonnet_tattooua_posts = sonnet_tattooua_row_posts( array( 'category' => $sonnet_tattooua_term->term_id ), (array) ( $args['shown'] ?? array() ) );
$sonnet_tattooua_id    = 'section-' . $sonnet_tattooua_term->term_id;
$sonnet_tattooua_big   = array_shift( $sonnet_tattooua_posts );
?>
<section class="wrap section" aria-labelledby="<?php echo esc_attr( $sonnet_tattooua_id ); ?>">
	<div class="section__head">
		<h2 id="<?php echo esc_attr( $sonnet_tattooua_id ); ?>"><?php echo sonnet_tattooua_safe_title( $sonnet_tattooua_section['title'] ); // Escaped inside. ?></h2>
		<span class="section__cut" aria-hidden="true"></span>
		<?php if ( $sonnet_tattooua_big ) : ?>
			<a class="section__more" href="<?php echo esc_url( $sonnet_tattooua_section['url'] ); ?>">
				<?php esc_html_e( 'все статьи рубрики', 'sonnet-tattooua' ); ?><span class="screen-reader-text">: <?php echo esc_html( $sonnet_tattooua_section['title'] ); ?></span>
			</a>
		<?php endif; ?>
	</div>

	<?php if ( $sonnet_tattooua_big ) : ?>
		<div class="flash<?php echo ! empty( $args['flip'] ) ? ' flash--flip' : ''; ?>">
			<?php
			get_template_part(
				'template-parts/card',
				null,
				array(
					'post'    => $sonnet_tattooua_big,
					'variant' => 'big',
				)
			);
			?>
			<?php if ( $sonnet_tattooua_posts ) : ?>
				<div class="flash__stack">
					<?php
					foreach ( $sonnet_tattooua_posts as $sonnet_tattooua_post ) {
						get_template_part(
							'template-parts/card',
							null,
							array(
								'post'    => $sonnet_tattooua_post,
								'variant' => 'small',
							)
						);
					}
					?>
				</div>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<p class="empty-line"><?php esc_html_e( 'Первые статьи этой рубрики уже пишутся.', 'sonnet-tattooua' ); ?></p>
	<?php endif; ?>
</section>
