<?php
/**
 * Notice shown on the rearrange screens while a sort schedule is live.
 *
 * Expects $rwpp_notice_category_id (int): the category being edited, 0 for all products.
 *
 * @package ReWooProducts
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// The schedules class is missing from the free build, so show nothing there.
// No autoload: Composer's classmap still lists the stripped file.
if ( ! class_exists( 'ReWooProducts\SortSchedules', false ) ) {
	return;
}

// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$rwpp_notice_scope = isset( $rwpp_notice_category_id ) ? (int) $rwpp_notice_category_id : 0;
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$rwpp_live_schedule = \ReWooProducts\SortSchedules::get_live_schedule( $rwpp_notice_scope );

if ( ! $rwpp_live_schedule ) {
	return;
}

// Show the year only when the end is not in the current year.
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$rwpp_notice_end_format = wp_date( 'Y', $rwpp_live_schedule['end'] ) === wp_date( 'Y' ) ? 'M j, H:i' : 'M j, Y H:i';
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$rwpp_notice_end = wp_date( $rwpp_notice_end_format, $rwpp_live_schedule['end'] );

// Schedules store default-language category IDs, so map a translated category the way get_live_schedule() does.
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$rwpp_notice_scope_default = $rwpp_notice_scope;
if ( $rwpp_notice_scope > 0 && \ReWooProducts\Database::is_wpml_active() ) {
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$rwpp_notice_default_lang = apply_filters( 'wpml_default_language', null ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML hook, not ours.
	if ( ! empty( $rwpp_notice_default_lang ) ) {
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
		$rwpp_notice_mapped = (int) apply_filters( 'wpml_object_id', $rwpp_notice_scope, 'product_cat', true, $rwpp_notice_default_lang ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML hook, not ours.
		if ( $rwpp_notice_mapped > 0 ) {
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
			$rwpp_notice_scope_default = $rwpp_notice_mapped;
		}
	}
}

// A "keep" schedule only replaces the order of its own scope. A global one leaves category orders alone.
if ( 'keep' === $rwpp_live_schedule['end_action'] && (int) $rwpp_live_schedule['category_id'] === $rwpp_notice_scope_default ) {
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$rwpp_notice_text = sprintf(
		/* translators: 1: schedule name, 2: end date and time, 3: preset name */
		__( "'%1\$s' is live until %2\$s and its order will replace this one when it ends. Changes you make here to products in '%3\$s' will be overwritten. To change what shoppers see now, edit the preset.", 'rearrange-woocommerce-products' ),
		$rwpp_live_schedule['name'],
		$rwpp_notice_end,
		$rwpp_live_schedule['preset_name']
	);
} else {
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$rwpp_notice_text = sprintf(
		/* translators: 1: schedule name, 2: end date and time, 3: preset name */
		__( "'%1\$s' is live until %2\$s. You're editing your regular order, which returns when it ends. To change what shoppers see now, edit the '%3\$s' preset.", 'rearrange-woocommerce-products' ),
		$rwpp_live_schedule['name'],
		$rwpp_notice_end,
		$rwpp_live_schedule['preset_name']
	);
}

// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$rwpp_notice_can_end = function_exists( 'rwpp_fs' ) && rwpp_fs()->can_use_premium_code__premium_only();
?>
<div class="rwpp-notice-warning rwpp-schedule-notice">
	<p>
		<?php echo esc_html( $rwpp_notice_text ); ?>
		<?php if ( $rwpp_notice_can_end ) : ?>
			<a href="#" class="rwpp-end-schedule-notice" data-schedule-id="<?php echo esc_attr( $rwpp_live_schedule['id'] ); ?>"><?php esc_html_e( 'End now', 'rearrange-woocommerce-products' ); ?></a>
		<?php endif; ?>
	</p>
</div>
