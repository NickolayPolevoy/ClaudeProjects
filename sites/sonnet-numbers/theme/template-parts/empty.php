<?php
/**
 * Empty state: a big zero, a calm line, the sections and the published pages.
 *
 * Args: message.
 *
 * @package sonnet-numbers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_numbers_message = (string) ( $args['message'] ?? __( 'Пока здесь ноль статей, но это тоже число. Первые тексты уже пишутся.', 'sonnet-numbers' ) );
$sonnet_numbers_terms   = sonnet_numbers_sections_list();
$sonnet_numbers_pages   = get_pages(
	array(
		'sort_column' => 'menu_order,post_title',
		'number'      => 6,
	)
);
?>
<div class="empty">
	<span class="empty__zero" aria-hidden="true">0</span>
	<p class="empty__text"><?php echo esc_html( $sonnet_numbers_message ); ?></p>

	<?php if ( $sonnet_numbers_terms ) : ?>
		<ul class="tiles">
			<?php foreach ( $sonnet_numbers_terms as $sonnet_numbers_term ) : ?>
				<li class="tiles__item">
					<a href="<?php echo esc_url( get_category_link( $sonnet_numbers_term ) ); ?>"><?php echo sonnet_numbers_safe_title( $sonnet_numbers_term->name ); // Escaped inside. ?></a>
					<p><?php echo esc_html( wp_strip_all_tags( $sonnet_numbers_term->description ) ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $sonnet_numbers_pages ) : ?>
		<ul class="page-links">
			<?php foreach ( $sonnet_numbers_pages as $sonnet_numbers_page ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $sonnet_numbers_page ) ); ?>"><?php echo sonnet_numbers_post_title( $sonnet_numbers_page ); // Escaped inside. ?></a></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
