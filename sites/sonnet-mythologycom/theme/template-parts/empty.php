<?php
/**
 * Empty state: a calm line, the rubrics and the published pages.
 *
 * Args: message.
 *
 * @package sonnet-mythology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_mythology_message = (string) ( $args['message'] ?? __( 'The first essays are on the way.', 'sonnet-mythology' ) );
$sonnet_mythology_terms   = sonnet_mythology_sections_list();
$sonnet_mythology_pages   = get_pages(
	array(
		'sort_column' => 'menu_order,post_title',
		'number'      => 6,
	)
);
?>
<div class="empty">
	<?php echo sonnet_mythology_mark_svg( 56, 'mark empty__mark' ); // Static markup. ?>
	<p class="empty__text"><?php echo esc_html( $sonnet_mythology_message ); ?></p>

	<?php if ( $sonnet_mythology_terms ) : ?>
		<div class="tiles">
			<?php foreach ( $sonnet_mythology_terms as $sonnet_mythology_term ) : ?>
				<article class="tile c-<?php echo (int) sonnet_mythology_category_slot( $sonnet_mythology_term ); ?>">
					<h3 class="tile__title"><a href="<?php echo esc_url( get_category_link( $sonnet_mythology_term ) ); ?>"><?php echo sonnet_mythology_safe_title( $sonnet_mythology_term->name ); // Escaped inside. ?></a></h3>
					<p class="tile__note"><?php echo esc_html( wp_strip_all_tags( $sonnet_mythology_term->description ) ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $sonnet_mythology_pages ) : ?>
		<ul class="page-links">
			<?php foreach ( $sonnet_mythology_pages as $sonnet_mythology_page ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $sonnet_mythology_page ) ); ?>"><?php echo sonnet_mythology_post_title( $sonnet_mythology_page ); // Escaped inside. ?></a></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
