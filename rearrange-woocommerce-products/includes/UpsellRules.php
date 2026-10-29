<?php
/**
 * Pure decision rules for the Pro previews shown to free users.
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
 * UpsellRules class.
 */
class UpsellRules {

	/**
	 * Pro features, in upgrade page order.
	 */
	const FEATURES = [ 'presets', 'schedules', 'smart-sort', 'import-export' ];

	/**
	 * Features the post-save hint rotates through.
	 */
	const HINT_FEATURES = [ 'schedules', 'presets', 'smart-sort' ];

	/**
	 * Admin page slug for each feature.
	 */
	const PAGES = [
		'rwpp-sort-presets-page'  => 'presets',
		'rwpp-schedules-page'     => 'schedules',
		'rwpp-smart-sort-page'    => 'smart-sort',
		'rwpp-import-export-page' => 'import-export',
	];

	/**
	 * Days the post-save hint stays hidden after the user dismisses it.
	 */
	const DISMISS_DAYS = 30;

	/**
	 * Whether a dismissal is still active.
	 *
	 * @param int $dismissed_at Unix time of the dismissal, 0 if never dismissed.
	 * @param int $now          Current Unix time.
	 * @return bool
	 */
	public static function is_dismissed( int $dismissed_at, int $now ): bool {
		return $dismissed_at > 0 && $now - $dismissed_at < self::DISMISS_DAYS * 86400;
	}

	/**
	 * Show the post-save hint on the 1st save and then on every 5th save.
	 *
	 * @param int  $save_count Saves so far, including this one.
	 * @param bool $dismissed  Whether the user dismissed the hint.
	 * @param bool $has_pro    Whether a Pro license is active.
	 * @return bool
	 */
	public static function should_show_save_hint( int $save_count, bool $dismissed, bool $has_pro ): bool {
		if ( $has_pro || $dismissed || $save_count < 1 ) {
			return false;
		}

		return 1 === $save_count || 0 === $save_count % 5;
	}

	/**
	 * Pick the feature for the hint shown on this save.
	 *
	 * @param int $save_count Saves so far, including this one.
	 * @return string One of HINT_FEATURES.
	 */
	public static function hint_feature( int $save_count ): string {
		$shown = ( $save_count <= 1 ) ? 0 : intdiv( $save_count, 5 );

		return self::HINT_FEATURES[ $shown % count( self::HINT_FEATURES ) ];
	}

	/**
	 * Map an admin page slug to its feature. Unknown pages fall back to Presets.
	 *
	 * @param string $page Admin page slug.
	 * @return string One of FEATURES.
	 */
	public static function feature_for_page( string $page ): string {
		return self::PAGES[ $page ] ?? 'presets';
	}

	/**
	 * Offer the free trial only when the plan has one and this site hasn't used it.
	 *
	 * @param bool $has_trial_plan Whether a plan with a trial exists.
	 * @param bool $trial_utilized Whether the trial was already used.
	 * @return bool
	 */
	public static function trial_offered( bool $has_trial_plan, bool $trial_utilized ): bool {
		return $has_trial_plan && ! $trial_utilized;
	}
}
