<?php
/**
 * One home row for a category: its ordinal number, the description and three cards.
 *
 * Args: section (item of sonnet_numbers_home_sections()), shown (ids above), number (1, 2, 3…).
 *
 * @package sonnet-numbers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_numbers_section = $args['section'] ?? null;
if ( ! $sonnet_numbers_section ) {
	return;
}
$sonnet_numbers_term  = $sonnet_numbers_section['term'];
$sonnet_numbers_posts = sonnet_numbers_row_posts( array( 'category' => $sonnet_numbers_term->term_id ), (array) ( $args['shown'] ?? array() ) );
$sonnet_numbers_note  = trim( wp_strip_all_tags( $sonnet_numbers_term->description ) );
$sonnet_numbers_id    = 'section-' . $sonnet_numbers_term->term_id;
?>
<section class="section" aria-labelledby="<?php echo esc_attr( $sonnet_numbers_id ); ?>">
	<div class="section__head">
		<span class="section__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', (int) ( $args['number'] ?? 1 ) ) ); ?></span>
		<div>
			<h2 id="<?php echo esc_attr( $sonnet_numbers_id ); ?>"><?php echo sonnet_numbers_safe_title( $sonnet_numbers_section['title'] ); // Escaped inside. ?></h2>
			<?php if ( '' !== $sonnet_numbers_note ) : ?>
				<p><?php echo esc_html( $sonnet_numbers_note ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $sonnet_numbers_posts ) : ?>
			<a class="section__more" href="<?php echo esc_url( $sonnet_numbers_section['url'] ); ?>">
				<?php esc_html_e( 'Вся рубрика', 'sonnet-numbers' ); ?><span class="screen-reader-text">: <?php echo esc_html( $sonnet_numbers_section['title'] ); ?></span> <span aria-hidden="true">→</span>
			</a>
		<?php endif; ?>
	</div>

	<?php if ( $sonnet_numbers_posts ) : ?>
		<div class="cards">
			<?php
			foreach ( $sonnet_numbers_posts as $sonnet_numbers_post ) {
				get_template_part( 'template-parts/card', null, array( 'post' => $sonnet_numbers_post ) );
			}
			?>
		</div>
	<?php else : ?>
		<p class="empty-line"><?php esc_html_e( 'Первые статьи этой рубрики уже пишутся.', 'sonnet-numbers' ); ?></p>
	<?php endif; ?>
</section>
