<?php
/**
 * Under an article or a page: the same text in the other language.
 *
 * With two languages one Ukrainian source string can name "Russian" and its Russian translation "Ukrainian".
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_cookingua_other = sonnet_cookingua_translation( (int) get_the_ID() );
if ( ! $sonnet_cookingua_other ) {
	return;
}
?>
<aside class="lang-note">
	<p><?php esc_html_e( 'Цей текст є й іншою мовою', 'sonnet-cookingua' ); ?></p>
	<a href="<?php echo esc_url( $sonnet_cookingua_other['url'] ); ?>" hreflang="<?php echo esc_attr( $sonnet_cookingua_other['lang'] ); ?>">
		<?php echo is_page() ? esc_html__( 'Читати цю сторінку російською', 'sonnet-cookingua' ) : esc_html__( 'Читати цю статтю російською', 'sonnet-cookingua' ); ?> <span aria-hidden="true">→</span>
	</a>
</aside>
