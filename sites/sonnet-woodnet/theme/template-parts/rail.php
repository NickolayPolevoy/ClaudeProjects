<?php
/**
 * Home rail: the first page from home_sections, extra links and the sections with their descriptions.
 *
 * Args: sections (result of sonnet_wood_home_sections()).
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_wood_sections = (array) ( $args['sections'] ?? array() );
$sonnet_wood_by_type  = array(
	'category' => array(),
	'page'     => array(),
	'link'     => array(),
);
foreach ( $sonnet_wood_sections as $sonnet_wood_section ) {
	$sonnet_wood_by_type[ $sonnet_wood_section['type'] ][] = $sonnet_wood_section;
}
?>
<aside class="rail">
	<?php foreach ( $sonnet_wood_by_type['page'] as $sonnet_wood_page ) : ?>
		<h2 class="rail__title"><?php echo sonnet_wood_safe_title( $sonnet_wood_page['title'] ); // Escaped inside. ?></h2>
		<?php if ( has_excerpt( $sonnet_wood_page['post'] ) ) : ?>
			<p><?php echo esc_html( get_the_excerpt( $sonnet_wood_page['post'] ) ); ?></p>
		<?php endif; ?>
		<a class="rail__more" href="<?php echo esc_url( $sonnet_wood_page['url'] ); ?>">
			<?php esc_html_e( 'Read more', 'sonnet-wood' ); ?><span class="screen-reader-text">: <?php echo esc_html( wp_strip_all_tags( $sonnet_wood_page['title'] ) ); ?></span> <span aria-hidden="true">→</span>
		</a>
	<?php endforeach; ?>

	<ul class="rail__list">
		<?php foreach ( $sonnet_wood_by_type['category'] as $sonnet_wood_item ) : ?>
			<li>
				<a href="<?php echo esc_url( $sonnet_wood_item['url'] ); ?>"><?php echo sonnet_wood_safe_title( $sonnet_wood_item['title'] ); // Escaped inside. ?></a>
				<?php
				// The rail takes the opening phrase only; the full description stands beside the section row below.
				$sonnet_wood_short = explode( ':', wp_strip_all_tags( $sonnet_wood_item['term']->description ) );
				echo esc_html( wp_trim_words( $sonnet_wood_short[0], 10, '…' ) );
				?>
			</li>
		<?php endforeach; ?>
		<?php foreach ( $sonnet_wood_by_type['link'] as $sonnet_wood_item ) : ?>
			<li><a href="<?php echo esc_url( $sonnet_wood_item['url'] ); ?>"><?php echo sonnet_wood_safe_title( $sonnet_wood_item['title'] ); // Escaped inside. ?></a></li>
		<?php endforeach; ?>
	</ul>
</aside>
