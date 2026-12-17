<?php
/**
 * Empty state: a calm line, the rubrics and the published pages.
 *
 * Args: message.
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$scienceua_message = (string) ( $args['message'] ?? __( 'Перші матеріали вже готуються.', 'scienceua' ) );
$scienceua_terms   = scienceua_sections_list();
$scienceua_pages   = get_pages(
	array(
		'sort_column' => 'menu_order,post_title',
		'number'      => 6,
	)
);
?>
<div class="empty">
	<?php echo scienceua_mark_svg( 48, 'mark empty__mark' ); // Static markup. ?>
	<p class="empty__text"><?php echo esc_html( $scienceua_message ); ?></p>

	<?php if ( $scienceua_terms ) : ?>
		<div class="tiles">
			<?php foreach ( $scienceua_terms as $scienceua_term ) : ?>
				<article class="tile c-<?php echo (int) scienceua_category_slot( $scienceua_term ); ?>">
					<h3 class="tile__title"><a href="<?php echo esc_url( get_category_link( $scienceua_term ) ); ?>"><?php echo scienceua_safe_title( $scienceua_term->name ); // Escaped inside. ?></a></h3>
					<p class="tile__note"><?php echo esc_html( wp_strip_all_tags( $scienceua_term->description ) ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $scienceua_pages ) : ?>
		<ul class="page-links">
			<?php foreach ( $scienceua_pages as $scienceua_page ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $scienceua_page ) ); ?>"><?php echo scienceua_post_title( $scienceua_page ); // Escaped inside. ?></a></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
