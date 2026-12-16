<?php
/**
 * Empty state: a calm line, the sections and the published pages.
 *
 * Args: message.
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_wood_message = (string) ( $args['message'] ?? __( 'The first stories are on the way.', 'sonnet-wood' ) );
$sonnet_wood_terms   = sonnet_wood_sections_list();
$sonnet_wood_pages   = get_pages(
	array(
		'sort_column' => 'menu_order,post_title',
		'number'      => 6,
	)
);
?>
<div class="empty">
	<?php echo sonnet_wood_rings_svg( 72, 'rings empty__mark' ); // Static markup. ?>
	<p class="empty__text"><?php echo esc_html( $sonnet_wood_message ); ?></p>

	<?php if ( $sonnet_wood_terms ) : ?>
		<ul class="tiles">
			<?php foreach ( $sonnet_wood_terms as $sonnet_wood_term ) : ?>
				<li class="tiles__item">
					<a href="<?php echo esc_url( get_category_link( $sonnet_wood_term ) ); ?>"><?php echo sonnet_wood_safe_title( $sonnet_wood_term->name ); // Escaped inside. ?></a>
					<p><?php echo esc_html( wp_strip_all_tags( $sonnet_wood_term->description ) ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $sonnet_wood_pages ) : ?>
		<ul class="page-links">
			<?php foreach ( $sonnet_wood_pages as $sonnet_wood_page ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $sonnet_wood_page ) ); ?>"><?php echo sonnet_wood_post_title( $sonnet_wood_page ); // Escaped inside. ?></a></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
