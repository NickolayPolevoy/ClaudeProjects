<?php
/**
 * Post card: picture, rubric label, headline, excerpt, byline.
 *
 * Args: post (WP_Post), priority (first picture on the page: no lazy loading, high fetch priority),
 * eager (above the fold, but not the first: no lazy loading).
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$scienceua_args = wp_parse_args(
	$args,
	array(
		'post'     => null,
		'priority' => false,
		'eager'    => false,
	)
);
$scienceua_post = get_post( $scienceua_args['post'] );
if ( ! $scienceua_post ) {
	return;
}

$scienceua_attr = array(
	'alt'   => scienceua_thumbnail_alt( $scienceua_post ),
	'sizes' => '(min-width: 1001px) 380px, (min-width: 721px) 46vw, 100vw',
);
if ( $scienceua_args['priority'] ) {
	$scienceua_attr['loading']       = false;
	$scienceua_attr['fetchpriority'] = 'high';
} elseif ( $scienceua_args['eager'] ) {
	$scienceua_attr['loading'] = false;
} else {
	$scienceua_attr['loading'] = 'lazy';
}
$scienceua_cat   = scienceua_primary_category( $scienceua_post );
$scienceua_slot  = $scienceua_cat ? scienceua_category_slot( $scienceua_cat ) : 0;
$scienceua_author = (int) $scienceua_post->post_author;
?>
<article class="card c-<?php echo (int) $scienceua_slot; ?>">
	<a class="card__media media" href="<?php echo esc_url( get_permalink( $scienceua_post ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail( $scienceua_post ) ) {
			echo get_the_post_thumbnail( $scienceua_post, 'scienceua-card', $scienceua_attr );
		} else {
			echo scienceua_mark_svg( 48, 'mark media__placeholder' ); // Static markup.
		}
		?>
	</a>
	<?php scienceua_category_tag( $scienceua_post ); ?>
	<h3 class="card__title"><a href="<?php echo esc_url( get_permalink( $scienceua_post ) ); ?>"><?php echo scienceua_post_title( $scienceua_post ); // Escaped inside. ?></a></h3>
	<?php if ( has_excerpt( $scienceua_post ) ) : ?>
		<p class="card__excerpt"><?php echo esc_html( get_the_excerpt( $scienceua_post ) ); ?></p>
	<?php endif; ?>
	<p class="byline">
		<a href="<?php echo esc_url( get_author_posts_url( $scienceua_author ) ); ?>" rel="author"><?php echo scienceua_safe_title( (string) get_the_author_meta( 'display_name', $scienceua_author ) ); // Escaped inside. ?></a>
		<span aria-hidden="true">&middot;</span>
		<?php scienceua_posted_on( $scienceua_post ); ?>
		<span aria-hidden="true">&middot;</span>
		<?php
		/* translators: %d: minutes. */
		echo esc_html( sprintf( __( '%d хв', 'scienceua' ), scienceua_reading_time( $scienceua_post ) ) );
		?>
	</p>
</article>
