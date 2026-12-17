<?php
/**
 * A key card of the home page: number, rubric icon, name, description, count and the newest headline.
 *
 * Args: section (item of scienceua_home_sections() with a term), index (1-based position).
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$scienceua_section = $args['section'] ?? null;
$scienceua_term    = $scienceua_section['term'] ?? null;
if ( ! $scienceua_term instanceof WP_Term ) {
	return;
}
$scienceua_index  = (int) ( $args['index'] ?? 1 );
$scienceua_slot   = scienceua_category_slot( $scienceua_term );
$scienceua_count  = (int) $scienceua_term->count;
$scienceua_note   = trim( wp_strip_all_tags( $scienceua_term->description ) );
$scienceua_newest = $scienceua_count ? get_posts(
	array(
		'numberposts'         => 1,
		'category'            => $scienceua_term->term_id,
		'ignore_sticky_posts' => true,
	)
) : array();
$scienceua_icons  = array(
	1 => '<path d="M7 16a4 4 0 0 1-.6-7.96A5.5 5.5 0 0 1 17 7.5a4 4 0 0 1 .5 7.97"/><path d="M13 12l-3 5h4l-3 5"/>',
	2 => '<path d="M9 4a3 3 0 0 0-3 3 3 3 0 0 0-2 5 3 3 0 0 0 2 5 3 3 0 0 0 6 1V5a2 2 0 0 0-3-1z"/><path d="M15 4a3 3 0 0 1 3 3 3 3 0 0 1 2 5 3 3 0 0 1-2 5 3 3 0 0 1-6 1"/>',
	3 => '<circle cx="12" cy="5" r="2.2"/><circle cx="5" cy="18" r="2.2"/><circle cx="19" cy="18" r="2.2"/><path d="M11 7l-5 9M13 7l5 9M7.2 18h9.6"/>',
	4 => '<circle cx="12" cy="12" r="1.6"/><ellipse cx="12" cy="12" rx="9" ry="3.6"/><ellipse cx="12" cy="12" rx="9" ry="3.6" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="9" ry="3.6" transform="rotate(120 12 12)"/>',
);
?>
<a class="key c-<?php echo (int) $scienceua_slot; ?>" href="<?php echo esc_url( $scienceua_section['url'] ); ?>">
	<span class="key__top">
		<span class="key__no" aria-hidden="true"><?php echo esc_html( str_pad( (string) $scienceua_index, 2, '0', STR_PAD_LEFT ) ); ?></span>
		<?php if ( isset( $scienceua_icons[ $scienceua_slot ] ) ) : ?>
			<span class="key__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><?php echo $scienceua_icons[ $scienceua_slot ]; // Static markup. ?></svg></span>
		<?php endif; ?>
	</span>
	<h3 class="key__title"><?php echo scienceua_safe_title( $scienceua_section['title'] ); // Escaped inside. ?></h3>
	<?php if ( '' !== $scienceua_note ) : ?>
		<span class="key__note"><?php echo esc_html( $scienceua_note ); ?></span>
	<?php endif; ?>
	<?php if ( $scienceua_newest ) : ?>
		<span class="key__last">
			<small>
				<?php
				echo esc_html( scienceua_count_label( $scienceua_count ) );
				?>
				&middot; <?php esc_html_e( 'новіше', 'scienceua' ); ?>
			</small>
			<strong><?php echo scienceua_post_title( $scienceua_newest[0] ); // Escaped inside. ?></strong>
		</span>
	<?php endif; ?>
</a>
