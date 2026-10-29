<?php
/**
 * Stock-Aware Auto Push notice above the products list.
 *
 * Expects $rwpp_stock_push_category_id (0 for the global order). Rendered
 * hidden when the push doesn't apply, so the category override can show it
 * without a reload.
 *
 * @package ReWooProducts
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$rwpp_stock_push_text = \ReWooProducts\StockPush::backorders_on()
	? __( 'Out-of-stock and backorder products are shown last on your store. The list below keeps your saved order.', 'rearrange-woocommerce-products' )
	: __( 'Out-of-stock products are shown last on your store. The list below keeps your saved order.', 'rearrange-woocommerce-products' );
?>
<div class="rwpp-notice-info rwpp-stock-push-notice" id="rwpp-stock-push-notice"<?php echo \ReWooProducts\StockPush::applies_to( $rwpp_stock_push_category_id ) ? '' : ' hidden'; ?>>
	<p>
		<?php echo esc_html( $rwpp_stock_push_text ); ?>
		<a href="<?php echo esc_url( \ReWooProducts\Helpers::get_admin_url( 'rwpp-settings-page' ) ); ?>"><?php esc_html_e( 'Change', 'rearrange-woocommerce-products' ); ?></a>
	</p>
</div>
