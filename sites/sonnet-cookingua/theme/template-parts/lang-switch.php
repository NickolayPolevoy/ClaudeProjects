<?php
/**
 * Language switch in the header.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_cookingua_languages = sonnet_cookingua_languages();
if ( count( $sonnet_cookingua_languages ) < 2 ) {
	echo '<span></span>';
	return;
}
?>
<ul class="lang" aria-label="<?php esc_attr_e( 'Мова сайту', 'sonnet-cookingua' ); ?>">
	<?php foreach ( $sonnet_cookingua_languages as $sonnet_cookingua_item ) : ?>
		<li>
			<a href="<?php echo esc_url( $sonnet_cookingua_item['url'] ); ?>" lang="<?php echo esc_attr( $sonnet_cookingua_item['slug'] ); ?>" hreflang="<?php echo esc_attr( $sonnet_cookingua_item['slug'] ); ?>"<?php echo $sonnet_cookingua_item['current'] ? ' aria-current="true"' : ''; ?>>
				<span aria-hidden="true"><?php echo esc_html( $sonnet_cookingua_item['short'] ); ?></span>
				<span class="screen-reader-text"><?php echo esc_html( $sonnet_cookingua_item['name'] ); ?></span>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
