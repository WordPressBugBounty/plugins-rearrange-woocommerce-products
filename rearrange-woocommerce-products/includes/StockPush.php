<?php
/**
 * Stock-Aware Auto Push: show out-of-stock products after in-stock ones.
 *
 * The push is applied when the products query runs. The saved order is never
 * written to, so turning it off shows the exact manual order again.
 *
 * @package ReWooProducts
 */

namespace ReWooProducts;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * StockPush class.
 */
class StockPush {

	/**
	 * Option: push out-of-stock products last.
	 */
	const OPTION = 'rwpp_stock_push';

	/**
	 * Option: push backorders too.
	 */
	const BACKORDERS_OPTION = 'rwpp_stock_push_backorders';

	/**
	 * Term meta: per-category override (inherit, on, off).
	 */
	const TERM_META = 'rwpp_stock_push';

	/**
	 * Register settings and AJAX handlers.
	 */
	public static function register_hooks() {
		add_action( 'admin_init', [ __CLASS__, 'register_settings' ] );
		add_action( 'wp_ajax_rwpp_save_category_stock_push', [ __CLASS__, 'save_category_setting_handler' ] );
	}

	/**
	 * Register both options in the plugin's settings group.
	 */
	public static function register_settings() {
		foreach ( [ self::OPTION, self::BACKORDERS_OPTION ] as $option ) {
			register_setting(
				'rwpp-settings-group',
				$option,
				[
					'type'              => 'boolean',
					'sanitize_callback' => 'wp_validate_boolean',
				]
			);
		}
	}

	/**
	 * Whether the global setting is on.
	 *
	 * @return bool
	 */
	public static function global_on() {
		return (bool) get_option( self::OPTION );
	}

	/**
	 * Whether backorders are pushed too.
	 *
	 * @return bool
	 */
	public static function backorders_on() {
		return (bool) get_option( self::BACKORDERS_OPTION );
	}

	/**
	 * Saved override for a category.
	 *
	 * @param int $category_id Category term ID.
	 * @return string inherit, on or off.
	 */
	public static function get_category_setting( $category_id ) {
		if ( $category_id <= 0 ) {
			return 'inherit';
		}

		return StockPushRules::sanitize_category_setting( get_term_meta( $category_id, self::TERM_META, true ) );
	}

	/**
	 * Whether the push applies to a sort scope.
	 *
	 * @param int $category_id Category term ID, 0 for the global order.
	 * @return bool
	 */
	public static function applies_to( $category_id ) {
		return StockPushRules::applies( self::get_category_setting( (int) $category_id ), self::global_on() );
	}

	/**
	 * Stock statuses to push for a sort scope.
	 *
	 * @param int $category_id Category term ID, 0 for the global order.
	 * @return string[] Empty when the push doesn't apply.
	 */
	public static function statuses_for( $category_id ) {
		return self::applies_to( $category_id ) ? StockPushRules::statuses( self::backorders_on() ) : [];
	}

	/**
	 * JOIN for the stock status that StockPushRules::order_sql() reads.
	 *
	 * @return string
	 */
	public static function join_sql() {
		global $wpdb;

		return " LEFT JOIN {$wpdb->prefix}wc_product_meta_lookup AS rwpp_stock ON {$wpdb->posts}.ID = rwpp_stock.product_id";
	}

	/**
	 * Whether WooCommerce hides out-of-stock products from the catalog.
	 *
	 * @return bool
	 */
	public static function woocommerce_hides_out_of_stock() {
		return 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' );
	}

	/**
	 * Classes for #rwpp-products-list, read by the "Shown last" badges.
	 *
	 * @param int $category_id Category term ID, 0 for the global order.
	 * @return string
	 */
	public static function list_classes( $category_id ) {
		if ( ! self::applies_to( $category_id ) ) {
			return '';
		}

		return self::backorders_on() ? 'rwpp-stock-push rwpp-stock-push-backorders' : 'rwpp-stock-push';
	}

	/**
	 * AJAX: save the override for one category.
	 */
	public static function save_category_setting_handler() {
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'rwpp-ajax-nonce' ) || ! Helpers::user_has_permission() ) {
			wp_send_json_error( null, 403 );
		}

		$category_id = isset( $_POST['category_id'] ) ? absint( $_POST['category_id'] ) : 0;
		$term        = $category_id ? get_term( $category_id, 'product_cat' ) : null;

		if ( ! $term || is_wp_error( $term ) ) {
			wp_send_json_error( null, 400 );
		}

		$value = StockPushRules::sanitize_category_setting( isset( $_POST['value'] ) ? sanitize_key( wp_unslash( $_POST['value'] ) ) : '' );

		if ( 'inherit' === $value ) {
			delete_term_meta( $category_id, self::TERM_META );
		} else {
			update_term_meta( $category_id, self::TERM_META, $value );
		}

		wp_send_json_success(
			[
				'value'      => $value,
				'applies'    => self::applies_to( $category_id ),
				'backorders' => self::backorders_on(),
			]
		);
	}
}
