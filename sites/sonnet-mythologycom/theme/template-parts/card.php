<?php
/**
 * Post card: picture, rubric label, headline, date; the wide variant adds the excerpt.
 *
 * Args: post (WP_Post), variant 'wide'|'small', priority (first picture on the page).
 *
 * @package sonnet-mythology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_mythology_args = wp_parse_args(
	$args,
	array(
		'post'     => null,
		'variant'  => 'small',
		'priority' => false,
	)
);
$sonnet_mythology_post = get_post( $sonnet_mythology_args['post'] );
$sonnet_mythology_wide = 'wide' === $sonnet_mythology_args['variant'];
if ( ! $sonnet_mythology_post ) {
	return;
}

$sonnet_mythology_attr = array(
	'alt'   => sonnet_mythology_thumbnail_alt( $sonnet_mythology_post ),
	'sizes' => $sonnet_mythology_wide ? '(min-width: 861px) 600px, 100vw' : '(min-width: 861px) 360px, 100vw',
);
if ( $sonnet_mythology_args['priority'] ) {
	$sonnet_mythology_attr['loading']       = false;
	$sonnet_mythology_attr['fetchpriority'] = 'high';
} else {
	$sonnet_mythology_attr['loading'] = 'lazy';
}
?>
<article class="card<?php echo $sonnet_mythology_wide ? ' card--wide' : ''; ?>">
	<div class="card__media media">
		<?php
		if ( has_post_thumbnail( $sonnet_mythology_post ) ) {
			echo get_the_post_thumbnail( $sonnet_mythology_post, 'sonnet-mythology-card', $sonnet_mythology_attr );
		} else {
			echo sonnet_mythology_mark_svg( 48, 'mark media__placeholder' ); // Static markup.
		}
		?>
	</div>
	<div class="card__text">
		<?php sonnet_mythology_category_tag( $sonnet_mythology_post ); ?>
		<h2 class="card__title">
			<a href="<?php echo esc_url( get_permalink( $sonnet_mythology_post ) ); ?>"><?php echo sonnet_mythology_post_title( $sonnet_mythology_post ); // Escaped inside. ?></a>
		</h2>
		<?php if ( $sonnet_mythology_wide && has_excerpt( $sonnet_mythology_post ) ) : ?>
			<p class="card__excerpt"><?php echo esc_html( get_the_excerpt( $sonnet_mythology_post ) ); ?></p>
		<?php endif; ?>
		<p class="byline"><?php sonnet_mythology_posted_on( $sonnet_mythology_post ); ?></p>
	</div>
</article>
