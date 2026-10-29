<?php
/**
 * Pure decision rules for Stock-Aware Auto Push.
 *
 * No WordPress functions are called here, so the class can be unit tested without WordPress.
 *
 * @package ReWooProducts
 */

namespace ReWooProducts;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * StockPushRules class.
 */
class StockPushRules {

	/**
	 * Per-category values: follow the global setting, always push, never push.
	 */
	const CATEGORY_VALUES = [ 'inherit', 'on', 'off' ];

	/**
	 * Stock statuses that can be pushed to the end.
	 */
	const PUSHABLE_STATUSES = [ 'outofstock', 'onbackorder' ];

	/**
	 * Sanitize a per-category setting. Anything unknown falls back to 'inherit'.
	 *
	 * @param mixed $value Raw value.
	 * @return string One of CATEGORY_VALUES.
	 */
	public static function sanitize_category_setting( $value ): string {
		return in_array( $value, self::CATEGORY_VALUES, true ) ? $value : 'inherit';
	}

	/**
	 * Whether the push applies, given the category setting and the global one.
	 *
	 * @param string $category_setting One of CATEGORY_VALUES.
	 * @param bool   $global_on        Whether the global setting is on.
	 * @return bool
	 */
	public static function applies( string $category_setting, bool $global_on ): bool {
		if ( 'on' === $category_setting ) {
			return true;
		}

		if ( 'off' === $category_setting ) {
			return false;
		}

		return $global_on;
	}

	/**
	 * Stock statuses to push to the end.
	 *
	 * @param bool $include_backorders Whether backorders are pushed too.
	 * @return string[]
	 */
	public static function statuses( bool $include_backorders ): array {
		return $include_backorders ? self::PUSHABLE_STATUSES : [ 'outofstock' ];
	}

	/**
	 * ORDER BY term that puts the given statuses last. Reads the rwpp_stock alias
	 * joined by StockPush::join_sql(). Unknown statuses are dropped, so only the
	 * fixed status names ever reach the SQL.
	 *
	 * @param string[] $statuses Statuses to push.
	 * @return string SQL, or an empty string when nothing is pushed.
	 */
	public static function order_sql( array $statuses ): string {
		$statuses = array_values( array_intersect( self::PUSHABLE_STATUSES, $statuses ) );

		if ( empty( $statuses ) ) {
			return '';
		}

		return "CASE WHEN rwpp_stock.stock_status IN ('" . implode( "','", $statuses ) . "') THEN 1 ELSE 0 END ASC";
	}
}
