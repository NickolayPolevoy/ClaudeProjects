<?php
/**
 * One home row for a category: a large card, two small ones and the section description.
 *
 * Args: section (item of sonnet_wood_home_sections()), shown (ids above), mirror (small cards first).
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_wood_section = $args['section'] ?? null;
if ( ! $sonnet_wood_section ) {
	return;
}
$sonnet_wood_term  = $sonnet_wood_section['term'];
$sonnet_wood_posts = sonnet_wood_row_posts( array( 'category' => $sonnet_wood_term->term_id ), (array) ( $args['shown'] ?? array() ) );
$sonnet_wood_note  = trim( wp_strip_all_tags( $sonnet_wood_term->description ) );
$sonnet_wood_id    = 'section-' . $sonnet_wood_term->term_id;
?>
<section class="section" aria-labelledby="<?php echo esc_attr( $sonnet_wood_id ); ?>">
	<div class="stitle">
		<h2 id="<?php echo esc_attr( $sonnet_wood_id ); ?>"><?php echo sonnet_wood_safe_title( $sonnet_wood_section['title'] ); // Escaped inside. ?></h2>
		<?php if ( $sonnet_wood_posts ) : ?>
			<a class="stitle__more" href="<?php echo esc_url( $sonnet_wood_section['url'] ); ?>">
				<?php
				/* translators: %s: section name. */
				echo esc_html( sprintf( __( 'All %s →', 'sonnet-wood' ), $sonnet_wood_section['title'] ) );
				?>
			</a>
		<?php endif; ?>
	</div>

	<?php if ( $sonnet_wood_posts ) : ?>
		<div class="grid<?php echo ! empty( $args['mirror'] ) ? ' grid--mirror' : ''; ?>">
			<div class="grid__lead">
				<?php
				get_template_part(
					'template-parts/card',
					null,
					array(
						'post'    => $sonnet_wood_posts[0],
						'variant' => 'lead',
					)
				);
				?>
			</div>
			<div class="grid__stack">
				<?php
				foreach ( array_slice( $sonnet_wood_posts, 1 ) as $sonnet_wood_post ) {
					get_template_part( 'template-parts/card', null, array( 'post' => $sonnet_wood_post ) );
				}
				?>
			</div>
			<?php if ( '' !== $sonnet_wood_note ) : ?>
				<p class="grid__note"><?php echo esc_html( $sonnet_wood_note ); ?></p>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<?php if ( '' !== $sonnet_wood_note ) : ?>
			<p class="lede"><?php echo esc_html( $sonnet_wood_note ); ?></p>
		<?php endif; ?>
		<p class="empty-line"><?php esc_html_e( 'The first stories in this section are on the way.', 'sonnet-wood' ); ?></p>
	<?php endif; ?>
</section>
