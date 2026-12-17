<?php
/**
 * A rubric tile: name, description, essay count and the newest headline.
 *
 * Args: section (item of sonnet_mythology_home_sections() with a term).
 *
 * @package sonnet-mythology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_mythology_section = $args['section'] ?? null;
$sonnet_mythology_term    = $sonnet_mythology_section['term'] ?? null;
if ( ! $sonnet_mythology_term instanceof WP_Term ) {
	return;
}
$sonnet_mythology_count = (int) $sonnet_mythology_term->count;
$sonnet_mythology_note  = trim( wp_strip_all_tags( $sonnet_mythology_term->description ) );
$sonnet_mythology_newest = $sonnet_mythology_count ? get_posts(
	array(
		'numberposts'         => 1,
		'category'            => $sonnet_mythology_term->term_id,
		'ignore_sticky_posts' => true,
	)
) : array();
?>
<article class="tile c-<?php echo (int) sonnet_mythology_category_slot( $sonnet_mythology_term ); ?>">
	<?php if ( $sonnet_mythology_count ) : ?>
		<span class="tile__count">
			<?php
			/* translators: %d: number of essays. */
			echo esc_html( sprintf( _n( '%d essay', '%d essays', $sonnet_mythology_count, 'sonnet-mythology' ), $sonnet_mythology_count ) );
			?>
		</span>
	<?php endif; ?>
	<h3 class="tile__title"><a href="<?php echo esc_url( $sonnet_mythology_section['url'] ); ?>"><?php echo sonnet_mythology_safe_title( $sonnet_mythology_section['title'] ); // Escaped inside. ?></a></h3>
	<?php if ( '' !== $sonnet_mythology_note ) : ?>
		<p class="tile__note"><?php echo esc_html( $sonnet_mythology_note ); ?></p>
	<?php endif; ?>
	<?php if ( $sonnet_mythology_newest ) : ?>
		<p class="tile__new">
			<span><?php esc_html_e( 'Newest', 'sonnet-mythology' ); ?></span>
			<a href="<?php echo esc_url( get_permalink( $sonnet_mythology_newest[0] ) ); ?>"><?php echo sonnet_mythology_post_title( $sonnet_mythology_newest[0] ); // Escaped inside. ?></a>
		</p>
	<?php endif; ?>
</article>
