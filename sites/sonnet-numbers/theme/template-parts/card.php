<?php
/**
 * Post card: picture, section label, title, excerpt and date.
 *
 * Args: post (WP_Post), heading 'h2'|'h3', priority (first picture on the page).
 *
 * @package sonnet-numbers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_numbers_args    = wp_parse_args(
	$args,
	array(
		'post'     => null,
		'heading'  => 'h3',
		'priority' => false,
	)
);
$sonnet_numbers_post    = get_post( $sonnet_numbers_args['post'] );
$sonnet_numbers_heading = 'h2' === $sonnet_numbers_args['heading'] ? 'h2' : 'h3';
if ( ! $sonnet_numbers_post ) {
	return;
}

$sonnet_numbers_attr = array(
	'alt'   => sonnet_numbers_thumbnail_alt( $sonnet_numbers_post ),
	'sizes' => '(min-width: 961px) 360px, (min-width: 601px) 50vw, 100vw',
);
if ( $sonnet_numbers_args['priority'] ) {
	$sonnet_numbers_attr['loading']       = false;
	$sonnet_numbers_attr['fetchpriority'] = 'high';
} else {
	$sonnet_numbers_attr['loading'] = 'lazy';
}
?>
<article class="card">
	<div class="card__media">
		<?php
		if ( has_post_thumbnail( $sonnet_numbers_post ) ) {
			echo get_the_post_thumbnail( $sonnet_numbers_post, 'sonnet-numbers-card', $sonnet_numbers_attr );
		} else {
			echo '<span class="card__placeholder" aria-hidden="true">&#8470;</span>';
		}
		?>
	</div>
	<div class="card__body">
		<?php sonnet_numbers_category_tag( $sonnet_numbers_post ); ?>
		<<?php echo tag_escape( $sonnet_numbers_heading ); ?> class="card__title">
			<a href="<?php echo esc_url( get_permalink( $sonnet_numbers_post ) ); ?>"><?php echo sonnet_numbers_post_title( $sonnet_numbers_post ); // Escaped inside. ?></a>
		</<?php echo tag_escape( $sonnet_numbers_heading ); ?>>
		<?php if ( has_excerpt( $sonnet_numbers_post ) ) : ?>
			<p class="card__excerpt"><?php echo esc_html( get_the_excerpt( $sonnet_numbers_post ) ); ?></p>
		<?php endif; ?>
		<p class="meta"><?php sonnet_numbers_posted_on( $sonnet_numbers_post ); ?></p>
	</div>
</article>
