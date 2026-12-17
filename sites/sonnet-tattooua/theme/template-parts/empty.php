<?php
/**
 * Empty state: a calm line, the sections and the published pages.
 *
 * Args: message.
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_tattooua_message = (string) ( $args['message'] ?? __( 'Лист пока чистый: первые статьи уже пишутся.', 'sonnet-tattooua' ) );
$sonnet_tattooua_terms   = sonnet_tattooua_sections_list();
$sonnet_tattooua_pages   = get_pages(
	array(
		'sort_column' => 'menu_order,post_title',
		'number'      => 6,
	)
);
?>
<div class="wrap empty">
	<p class="empty__text"><?php echo esc_html( $sonnet_tattooua_message ); ?></p>

	<?php if ( $sonnet_tattooua_terms ) : ?>
		<ul class="tiles">
			<?php foreach ( $sonnet_tattooua_terms as $sonnet_tattooua_term ) : ?>
				<li class="tiles__item">
					<a href="<?php echo esc_url( get_category_link( $sonnet_tattooua_term ) ); ?>"><?php echo sonnet_tattooua_safe_title( $sonnet_tattooua_term->name ); // Escaped inside. ?></a>
					<p><?php echo esc_html( wp_strip_all_tags( $sonnet_tattooua_term->description ) ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $sonnet_tattooua_pages ) : ?>
		<ul class="page-links">
			<?php foreach ( $sonnet_tattooua_pages as $sonnet_tattooua_page ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $sonnet_tattooua_page ) ); ?>"><?php echo sonnet_tattooua_post_title( $sonnet_tattooua_page ); // Escaped inside. ?></a></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
