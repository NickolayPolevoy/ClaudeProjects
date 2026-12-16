<?php
/**
 * Empty state: a calm line, the sections and the published pages.
 *
 * Args: message.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_cookingua_message = (string) ( $args['message'] ?? __( 'Плита вже гаряча, а перші статті ще готуються.', 'sonnet-cookingua' ) );
$sonnet_cookingua_terms   = sonnet_cookingua_sections_list();
$sonnet_cookingua_pages   = get_pages(
	array(
		'sort_column' => 'menu_order,post_title',
		'number'      => 6,
	)
);
?>
<div class="empty">
	<p class="empty__text"><?php echo esc_html( $sonnet_cookingua_message ); ?></p>

	<?php if ( $sonnet_cookingua_terms ) : ?>
		<ul class="tiles">
			<?php foreach ( $sonnet_cookingua_terms as $sonnet_cookingua_term ) : ?>
				<li class="tiles__item">
					<a href="<?php echo esc_url( get_category_link( $sonnet_cookingua_term ) ); ?>"><?php echo sonnet_cookingua_safe_title( $sonnet_cookingua_term->name ); // Escaped inside. ?></a>
					<p><?php echo esc_html( wp_strip_all_tags( $sonnet_cookingua_term->description ) ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $sonnet_cookingua_pages ) : ?>
		<ul class="page-links">
			<?php foreach ( $sonnet_cookingua_pages as $sonnet_cookingua_page ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $sonnet_cookingua_page ) ); ?>"><?php echo sonnet_cookingua_post_title( $sonnet_cookingua_page ); // Escaped inside. ?></a></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
