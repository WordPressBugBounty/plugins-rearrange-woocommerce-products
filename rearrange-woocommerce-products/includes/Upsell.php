<?php
/**
 * Pro previews for free users: feature copy, Freemius links and the post-save hint.
 *
 * Nothing here unlocks Pro functionality. It only renders copy and links.
 *
 * @package ReWooProducts
 */

namespace ReWooProducts;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Upsell class.
 */
class Upsell {

	/**
	 * User meta key for the number of saves.
	 */
	const SAVE_COUNT_META = 'rwpp_upsell_save_count';

	/**
	 * User meta key holding the Unix time the hint was dismissed.
	 * The hint comes back after UpsellRules::DISMISS_DAYS.
	 */
	const DISMISSED_META = 'rwpp_upsell_hint_dismissed';

	/**
	 * Register AJAX handlers.
	 */
	public static function register_hooks() {
		add_action( 'wp_ajax_rwpp_upsell_record_save', [ __CLASS__, 'record_save_handler' ] );
		add_action( 'wp_ajax_rwpp_upsell_dismiss_hint', [ __CLASS__, 'dismiss_hint_handler' ] );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_notice_style' ] );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_account_style' ] );
	}

	/**
	 * Style the Freemius Account page. Loads after Freemius's own account.css.
	 */
	public static function enqueue_account_style() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin page check, no data modification.
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		$path = RWPP_LOCATION . '/build/account.css';

		if ( 'rwpp-page-account' !== $page || ! file_exists( $path ) ) {
			return;
		}

		$deps = wp_style_is( 'fs_account', 'registered' ) ? [ 'fs_account' ] : [];

		wp_enqueue_style( 'rwpp_account_css', RWPP_LOCATION_URL . '/build/account.css', $deps, (string) filemtime( $path ) );
	}

	/**
	 * Style the Freemius trial notice. Freemius can show it on any admin page,
	 * so this small stylesheet loads admin-wide for free users.
	 */
	public static function enqueue_notice_style() {
		$path = RWPP_LOCATION . '/build/notice.css';

		if ( self::has_pro() || ! file_exists( $path ) ) {
			return;
		}

		wp_enqueue_style( 'rwpp_notice_css', RWPP_LOCATION_URL . '/build/notice.css', [], (string) filemtime( $path ) );
	}

	/**
	 * Whether a Pro license is active.
	 *
	 * @return bool
	 */
	public static function has_pro() {
		return function_exists( 'rwpp_fs' ) && rwpp_fs()->can_use_premium_code__premium_only();
	}

	/**
	 * Freemius upgrade (pricing) URL.
	 *
	 * @return string
	 */
	public static function upgrade_url() {
		return function_exists( 'rwpp_fs' ) ? rwpp_fs()->get_upgrade_url() : admin_url( 'admin.php?page=rwpp-page' );
	}

	/**
	 * Whether the free trial can still be started on this site.
	 *
	 * @return bool
	 */
	public static function trial_available() {
		return function_exists( 'rwpp_fs' ) && UpsellRules::trial_offered( (bool) rwpp_fs()->has_trial_plan(), (bool) rwpp_fs()->is_trial_utilized() );
	}

	/**
	 * Freemius trial URL, or the upgrade URL when the trial isn't available.
	 *
	 * @return string
	 */
	public static function trial_url() {
		return self::trial_available() ? rwpp_fs()->get_trial_url() : self::upgrade_url();
	}

	/**
	 * Label for the main call to action: the trial when available, pricing otherwise.
	 *
	 * @return string
	 */
	public static function cta_label() {
		return self::trial_available() ? __( 'Start free trial', 'rearrange-woocommerce-products' ) : __( 'See pricing', 'rearrange-woocommerce-products' );
	}

	/**
	 * Copy, image and page for one Pro feature.
	 *
	 * @param string $feature One of UpsellRules::FEATURES.
	 * @return array{title: string, headline: string, description: string, benefits: string[], image: string, icon: string, page: string}
	 */
	public static function feature_content( $feature ) {
		$content = [
			'presets'       => [
				'title'       => __( 'Presets', 'rearrange-woocommerce-products' ),
				'headline'    => __( 'Save an arrangement and bring it back in one click', 'rearrange-woocommerce-products' ),
				'description' => __( 'Keep your favourite product orders, switch between them for sales or seasons, and apply them to any category.', 'rearrange-woocommerce-products' ),
				'benefits'    => [
					__( 'Save the current order with a name and a note', 'rearrange-woocommerce-products' ),
					__( 'Apply a saved order to the whole store or one category', 'rearrange-woocommerce-products' ),
					__( 'Duplicate a preset to try a variation', 'rearrange-woocommerce-products' ),
				],
				'image'       => RWPP_LOCATION_URL . '/img/screenshots/presets.webp',
				'icon'        => 'star-fill',
				'page'        => 'rwpp-sort-presets-page',
			],
			'schedules'     => [
				'title'       => __( 'Schedules', 'rearrange-woocommerce-products' ),
				'headline'    => __( 'Got a sale coming up?', 'rearrange-woocommerce-products' ),
				'description' => __( 'Pick a preset and a date range. The order switches on at the start and goes back on its own when the sale ends.', 'rearrange-woocommerce-products' ),
				'benefits'    => [
					__( 'Set up a sale order days in advance', 'rearrange-woocommerce-products' ),
					__( 'Restore the previous order automatically when it ends', 'rearrange-woocommerce-products' ),
					__( 'Schedule the whole store or a single category', 'rearrange-woocommerce-products' ),
				],
				'image'       => RWPP_LOCATION_URL . '/img/screenshots/schedules.webp',
				'icon'        => 'schedule',
				'page'        => 'rwpp-schedules-page',
			],
			'smart-sort'    => [
				'title'       => __( 'Smart Sort', 'rearrange-woocommerce-products' ),
				'headline'    => __( 'Sort hundreds of products in one click', 'rearrange-woocommerce-products' ),
				'description' => __( 'Order products by best sellers, rating, stock status, price or date instead of dragging them one by one.', 'rearrange-woocommerce-products' ),
				'benefits'    => [
					__( 'Put best sellers or in-stock products first', 'rearrange-woocommerce-products' ),
					__( 'Sort the whole store or one category', 'rearrange-woocommerce-products' ),
					__( 'Fine-tune the result with drag and drop afterwards', 'rearrange-woocommerce-products' ),
				],
				'image'       => RWPP_LOCATION_URL . '/img/screenshots/smart-sort.webp',
				'icon'        => 'swap_vert',
				'page'        => 'rwpp-smart-sort-page',
			],
			'import-export' => [
				'title'       => __( 'Import / Export', 'rearrange-woocommerce-products' ),
				'headline'    => __( 'Back up your product order or move it to another site', 'rearrange-woocommerce-products' ),
				'description' => __( 'Export every arrangement to a file and import it on staging, a new store or after a reset.', 'rearrange-woocommerce-products' ),
				'benefits'    => [
					__( 'Keep a backup before big catalog changes', 'rearrange-woocommerce-products' ),
					__( 'Copy your order from staging to the live store', 'rearrange-woocommerce-products' ),
					__( 'Includes category orders and presets', 'rearrange-woocommerce-products' ),
				],
				'image'       => RWPP_LOCATION_URL . '/img/screenshots/import-export.webp',
				'icon'        => 'database_upload',
				'page'        => 'rwpp-import-export-page',
			],
		];

		return $content[ $feature ] ?? $content['presets'];
	}

	/**
	 * License tiers shown on the upgrade page.
	 *
	 * @return array<int, array{label: string, sites: string, featured?: bool}>
	 */
	public static function license_tiers() {
		$tiers = [
			[
				'label' => __( 'Single site', 'rearrange-woocommerce-products' ),
				'sites' => __( '1 store', 'rearrange-woocommerce-products' ),
			],
			[
				'label' => __( 'Growth', 'rearrange-woocommerce-products' ),
				'sites' => __( 'Up to 5 stores', 'rearrange-woocommerce-products' ),
			],
			[
				'label'    => __( 'Agency', 'rearrange-woocommerce-products' ),
				'sites'    => __( 'Up to 25 stores', 'rearrange-woocommerce-products' ),
				'featured' => true,
			],
		];

		/**
		 * Filter the license tiers shown on the upgrade page.
		 *
		 * @param array $tiers List of [ 'label' => string, 'sites' => string, 'featured' => bool (optional) ].
		 */
		return (array) apply_filters( 'rwpp_upsell_license_tiers', $tiers );
	}

	/**
	 * Whether the post-save hint can show for the current user.
	 *
	 * @return bool
	 */
	public static function hint_enabled_for_current_user() {
		return ! self::has_pro() && ! self::hint_dismissed( get_current_user_id() );
	}

	/**
	 * Whether the user dismissed the hint in the last UpsellRules::DISMISS_DAYS.
	 *
	 * @param int $user_id User ID.
	 * @return bool
	 */
	public static function hint_dismissed( $user_id ) {
		return UpsellRules::is_dismissed( (int) get_user_meta( $user_id, self::DISMISSED_META, true ), time() );
	}

	/**
	 * AJAX: count a save and return the hint markup when it is due.
	 */
	public static function record_save_handler() {
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'rwpp-ajax-nonce' ) || ! Helpers::user_has_permission() ) {
			wp_send_json_error( null, 403 );
		}

		$user_id = get_current_user_id();
		$count   = (int) get_user_meta( $user_id, self::SAVE_COUNT_META, true ) + 1;
		update_user_meta( $user_id, self::SAVE_COUNT_META, $count );

		$dismissed = self::hint_dismissed( $user_id );
		$html      = UpsellRules::should_show_save_hint( $count, $dismissed, self::has_pro() ) ? self::render_save_hint( UpsellRules::hint_feature( $count ) ) : '';

		wp_send_json_success( [ 'html' => $html ] );
	}

	/**
	 * AJAX: hide the hint for the current user for UpsellRules::DISMISS_DAYS.
	 */
	public static function dismiss_hint_handler() {
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'rwpp-ajax-nonce' ) || ! Helpers::user_has_permission() ) {
			wp_send_json_error( null, 403 );
		}

		update_user_meta( get_current_user_id(), self::DISMISSED_META, time() );

		wp_send_json_success();
	}

	/**
	 * Hint markup for one feature.
	 *
	 * @param string $feature One of UpsellRules::HINT_FEATURES.
	 * @return string
	 */
	public static function render_save_hint( $feature ) {
		$copy = [
			'schedules'  => [
				__( 'Saved. Want this order to switch back on its own after a sale?', 'rearrange-woocommerce-products' ),
				__( 'See Schedules', 'rearrange-woocommerce-products' ),
			],
			'presets'    => [
				__( 'Saved. Want to keep this order and bring it back later?', 'rearrange-woocommerce-products' ),
				__( 'See Presets', 'rearrange-woocommerce-products' ),
			],
			'smart-sort' => [
				__( 'Saved. Tired of dragging? Sort by best sellers or stock in one click.', 'rearrange-woocommerce-products' ),
				__( 'See Smart Sort', 'rearrange-woocommerce-products' ),
			],
		];

		if ( ! isset( $copy[ $feature ] ) ) {
			return '';
		}

		[ $text, $link_text ] = $copy[ $feature ];
		$content              = self::feature_content( $feature );

		return sprintf(
			'<div class="rwpp-upsell-hint"><span class="rwpp-upsell-hint__icon" aria-hidden="true">%1$s</span><p>%2$s <a href="%3$s">%4$s</a> <span class="rwpp-promo-pill">PRO</span></p><button type="button" class="rwpp-upsell-hint-dismiss" aria-label="%5$s">&times;</button></div>',
			Helpers::get_icon( $content['icon'] ), // Already sanitized with wp_kses.
			esc_html( $text ),
			esc_url( admin_url( 'admin.php?page=' . $content['page'] ) ),
			esc_html( $link_text ),
			esc_attr__( 'Dismiss', 'rearrange-woocommerce-products' )
		);
	}
}
