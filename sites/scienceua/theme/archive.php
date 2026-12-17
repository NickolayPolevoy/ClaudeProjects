<?php
/**
 * Rubric and author archives: heading with description and count, then rows of three cards.
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wp_query;
$scienceua_note  = is_author()
	? trim( (string) get_the_author_meta( 'description', (int) get_queried_object_id() ) )
	: trim( wp_strip_all_tags( term_description() ) );
$scienceua_slot  = is_category() ? scienceua_category_slot( get_queried_object() ) : 0;
$scienceua_found = (int) $wp_query->found_posts;
?>
<div class="wrap">
	<header class="page-head c-<?php echo (int) $scienceua_slot; ?>">
		<h1><?php echo scienceua_safe_title( scienceua_archive_title() ); // Escaped inside. ?></h1>
		<?php if ( '' !== $scienceua_note ) : ?>
			<p class="page-head__note"><?php echo esc_html( $scienceua_note ); ?></p>
		<?php endif; ?>
		<?php if ( $scienceua_found ) : ?>
			<p class="page-head__count"><?php echo esc_html( scienceua_count_label( $scienceua_found ) ); ?></p>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="cards">
			<?php
			$scienceua_n = 0;
			while ( have_posts() ) :
				the_post();
				get_template_part(
					'template-parts/feed-card',
					null,
					array(
						'post'     => get_post(),
						'priority' => 0 === $scienceua_n,
						'eager'    => $scienceua_n < 3,
					)
				);
				++$scienceua_n;
			endwhile;
			?>
		</div>
		<?php scienceua_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Перші матеріали цієї рубрики вже готуються.', 'scienceua' ) ) ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
