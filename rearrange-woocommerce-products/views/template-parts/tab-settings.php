<?php
/**
 * Plugin Options
 *
 * @package ReWooProducts
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<div class="rwpp-tab-content">
	<h2><?php esc_html_e( 'Settings', 'rearrange-woocommerce-products' ); ?></h2>
	<p class="description"><?php esc_html_e( 'Configure plugin behavior and display options.', 'rearrange-woocommerce-products' ); ?></p>

		<?php if ( isset( $_GET['settings-updated'] ) ) : // phpcs:ignore ?>
			<div class="rwpp-notice-success">
				<p><strong><?php esc_html_e( 'Changes have been saved.', 'rearrange-woocommerce-products' ); ?></strong></p>
			</div>
		<?php endif; ?>

		<form action="options.php" method="post">
			<?php settings_fields( 'rwpp-settings-group' ); ?>
			<?php do_settings_sections( 'rwpp-settings-group' ); ?>

			<!-- Product Display Loop Settings -->
			<h3>
				<?php \ReWooProducts\Helpers::the_icon( 'sync' ); ?>
				<?php esc_html_e( 'Product Display Loop', 'rearrange-woocommerce-products' ); ?>
			</h3>
			<p><?php esc_html_e( 'Choose which product loops will be affected by the custom sort order.', 'rearrange-woocommerce-products' ); ?></p>

			<?php $rwpp_effected_loops = esc_attr( get_option( 'rwpp_effected_loops' ) ); ?>

			<div class="rwpp-form-field">
				<label class="rwpp-form-label"><?php esc_html_e( 'Apply Sorting To', 'rearrange-woocommerce-products' ); ?></label>
				<fieldset>
					<p class="mr-1">
						<label>
							<input
								name="rwpp_effected_loops"
								type="radio"
								value="0"
								class="tog"
								<?php echo ( empty( $rwpp_effected_loops ) ) ? 'checked' : ''; ?>
							/>
							<?php esc_html_e( 'Main Loop Only', 'rearrange-woocommerce-products' ); ?>
						</label>
						<small class="rwpp-text-muted-gray rwpp-ml-24"><?php esc_html_e( 'Only applies to the main shop/category page', 'rearrange-woocommerce-products' ); ?></small>
					</p>
					<p class="rwpp-mt-12">
						<label>
							<input
								name="rwpp_effected_loops"
								type="radio"
								value="1"
								class="tog"
								<?php echo ( ! empty( $rwpp_effected_loops ) ) ? 'checked' : ''; ?>
							/>
							<?php esc_html_e( 'All Loops', 'rearrange-woocommerce-products' ); ?>
						</label>
						<small class="rwpp-text-muted-gray rwpp-ml-24"><?php esc_html_e( 'Including shortcodes and custom queries', 'rearrange-woocommerce-products' ); ?></small>
					</p>
					<p class="rwpp-mt-12">
						<code>[product_category category="my-category-slug"]</code>
					</p>
					<p class="rwpp-mt-12">
						<small class="rwpp-text-muted-gray"><?php esc_html_e( 'Main Loop Only works for most stores. All Loops also sorts shortcodes, widgets and custom product queries, which can slow down sites that use a lot of them.', 'rearrange-woocommerce-products' ); ?></small>
					</p>
				</fieldset>
			</div>

			<hr style="margin: 30px 0;">

			<!-- Stock-Aware Auto Push -->
			<h3>
				<?php \ReWooProducts\Helpers::the_icon( 'inventory_2' ); ?>
				<?php esc_html_e( 'Stock-Aware Auto Push', 'rearrange-woocommerce-products' ); ?>
			</h3>
			<p><?php esc_html_e( 'Show out-of-stock products after in-stock ones on your store. Your saved order doesn\'t change, and a restocked product goes back to its place.', 'rearrange-woocommerce-products' ); ?></p>

			<?php if ( \ReWooProducts\StockPush::woocommerce_hides_out_of_stock() ) : ?>
				<div class="rwpp-notice-info">
					<p><?php esc_html_e( 'WooCommerce is set to hide out-of-stock products, so only backorders can move down.', 'rearrange-woocommerce-products' ); ?></p>
				</div>
			<?php endif; ?>

			<div class="rwpp-form-field rwpp-stock-push-settings">
				<fieldset>
					<p>
						<label>
							<input
								name="<?php echo esc_attr( \ReWooProducts\StockPush::OPTION ); ?>"
								id="rwpp-stock-push"
								type="checkbox"
								value="1"
								<?php checked( \ReWooProducts\StockPush::global_on() ); ?>
							/>
							<?php esc_html_e( 'Show out-of-stock products last', 'rearrange-woocommerce-products' ); ?>
						</label>
					</p>
					<?php // Muted, not disabled: a category set to "Show last" still reads it, and a disabled box wouldn't be saved. ?>
					<p class="rwpp-mt-12 rwpp-stock-push-backorders-row<?php echo \ReWooProducts\StockPush::global_on() ? '' : ' is-muted'; ?>">
						<label>
							<input
								name="<?php echo esc_attr( \ReWooProducts\StockPush::BACKORDERS_OPTION ); ?>"
								id="rwpp-stock-push-backorders"
								type="checkbox"
								value="1"
								<?php checked( \ReWooProducts\StockPush::backorders_on() ); ?>
							/>
							<?php esc_html_e( 'Also show backorders last', 'rearrange-woocommerce-products' ); ?>
						</label>
						<small class="rwpp-text-muted-gray rwpp-ml-24"><?php esc_html_e( 'Products on backorder move down with out-of-stock ones. Applies when out-of-stock products are shown last, here or in a category.', 'rearrange-woocommerce-products' ); ?></small>
					</p>
					<p class="rwpp-mt-12">
						<small class="rwpp-text-muted-gray"><?php esc_html_e( 'Each category can follow this setting or override it on the Sort by Categories page. If your site uses page caching, shop pages can show the old order until the cache clears.', 'rearrange-woocommerce-products' ); ?></small>
					</p>
				</fieldset>
			</div>

			<div class="submit-btn-wrapper">
				<?php submit_button( __( 'Save Settings', 'rearrange-woocommerce-products' ), 'primary', 'submit', false ); ?>
			</div>
		</form>
</div>
