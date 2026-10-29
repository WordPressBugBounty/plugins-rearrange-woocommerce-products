<?php
/**
 * Schedules Tab Template
 *
 * @package ReWooProducts
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use ReWooProducts\SortPresets;
use ReWooProducts\SortSchedules;

// Views are not stripped from the free build, so show only the upgrade notice when the class is missing.
// No autoload: Composer's classmap still lists the stripped file.
if ( ! class_exists( 'ReWooProducts\SortSchedules', false ) ) {
	include __DIR__ . '/upgrade-notice.php';
	return;
}

// Check if user has pro license.
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$has_pro_license = function_exists( 'rwpp_fs' ) && rwpp_fs()->can_use_premium_code__premium_only();

// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$schedules = SortSchedules::get_all_schedules();

// Without a license, a running schedule still reorders the storefront. List only active
// ones (Delete only) so an owner can stop them; otherwise show just the upgrade notice.
if ( ! $has_pro_license ) {
	include __DIR__ . '/upgrade-notice.php';

	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$schedules = array_values(
		array_filter(
			$schedules,
			function ( $rwpp_schedule ) {
				return 'active' === $rwpp_schedule['status'];
			}
		)
	);

	if ( empty( $schedules ) ) {
		return;
	}
}
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$presets = $has_pro_license ? SortPresets::get_all_presets( [ 'per_page' => -1 ] ) : [];

// Status labels and end action labels.
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$status_labels = [
	'upcoming' => __( 'Upcoming', 'rearrange-woocommerce-products' ),
	'active'   => __( 'Active', 'rearrange-woocommerce-products' ),
	'finished' => __( 'Finished', 'rearrange-woocommerce-products' ),
	'failed'   => __( 'Failed', 'rearrange-woocommerce-products' ),
];
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$end_action_labels = [
	'restore' => __( 'Back to regular order', 'rearrange-woocommerce-products' ),
	'keep'    => __( 'Keep this order', 'rearrange-woocommerce-products' ),
];

// Opened from the Presets tab: ?new=1&preset_id=N opens the add form with that preset selected.
// phpcs:disable WordPress.Security.NonceVerification.Recommended
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$open_new = $has_pro_license && ! empty( $_GET['new'] );
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$new_preset_id = isset( $_GET['preset_id'] ) ? absint( $_GET['preset_id'] ) : 0;
// phpcs:enable WordPress.Security.NonceVerification.Recommended
?>

<div class="rwpp-tab-content rwpp-schedules" data-open-new="<?php echo $open_new ? '1' : '0'; ?>" data-new-preset-id="<?php echo esc_attr( $new_preset_id ); ?>">
	<h2>
		<?php esc_html_e( 'Schedules', 'rearrange-woocommerce-products' ); ?>
		<?php if ( ! $has_pro_license ) : ?>
			<span class="rwpp-pro-badge">PRO</span>
		<?php endif; ?>
	</h2>
	<p class="description">
		<?php esc_html_e( 'Show a saved preset to shoppers for a set time, such as a sale. The regular order stays as it is and comes back when the schedule ends.', 'rearrange-woocommerce-products' ); ?>
	</p>

	<div class="rwpp-schedules-toolbar">
		<span class="rwpp-schedules-timezone">
			<?php \ReWooProducts\Helpers::the_icon( 'schedule' ); ?>
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1: current store date and time, 2: store timezone, e.g. Europe/Paris or +02:00 */
					__( 'Store time: %1$s (%2$s)', 'rearrange-woocommerce-products' ),
					wp_date( 'M j, Y H:i' ),
					wp_timezone_string()
				)
			);
			?>
		</span>
		<?php if ( $has_pro_license ) : ?>
			<button type="button" class="button button-primary" id="rwpp-add-schedule">
				<?php \ReWooProducts\Helpers::the_icon( 'add' ); ?>
				<?php esc_html_e( 'Add schedule', 'rearrange-woocommerce-products' ); ?>
			</button>
		<?php endif; ?>
	</div>

	<?php if ( ! empty( $schedules ) ) : ?>
		<table class="widefat striped rwpp-schedules-table" id="rwpp-schedules-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Name', 'rearrange-woocommerce-products' ); ?></th>
					<th><?php esc_html_e( 'Preset', 'rearrange-woocommerce-products' ); ?></th>
					<th><?php esc_html_e( 'Scope', 'rearrange-woocommerce-products' ); ?></th>
					<th><?php esc_html_e( 'Start', 'rearrange-woocommerce-products' ); ?></th>
					<th><?php esc_html_e( 'End', 'rearrange-woocommerce-products' ); ?></th>
					<th><?php esc_html_e( 'When it ends', 'rearrange-woocommerce-products' ); ?></th>
					<th><?php esc_html_e( 'Status', 'rearrange-woocommerce-products' ); ?></th>
					<th><?php esc_html_e( 'Actions', 'rearrange-woocommerce-products' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php
				// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
				foreach ( $schedules as $schedule ) :
					// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
					$row_data = [
						'id'         => $schedule['id'],
						'name'       => $schedule['name'],
						'preset_id'  => $schedule['preset_id'],
						'start'      => wp_date( 'Y-m-d\TH:i', $schedule['start'] ),
						'end'        => wp_date( 'Y-m-d\TH:i', $schedule['end'] ),
						'end_action' => $schedule['end_action'],
						'status'     => $schedule['status'],
						// A "keep" schedule past its end only takes a new end action.
						'waiting'    => \ReWooProducts\ScheduleRules::is_waiting_for_commit( $schedule, time() ),
					];
					?>
					<tr data-schedule="<?php echo esc_attr( wp_json_encode( $row_data ) ); ?>">
						<td class="rwpp-schedule-name"><?php echo esc_html( $schedule['name'] ); ?></td>
						<td>
							<?php
							echo '' !== $schedule['preset_name']
								? esc_html( $schedule['preset_name'] )
								: '<em>' . esc_html__( 'Deleted preset', 'rearrange-woocommerce-products' ) . '</em>';
							?>
						</td>
						<td><?php echo esc_html( $schedule['scope_label'] ); ?></td>
						<td><?php echo esc_html( wp_date( 'M j, Y H:i', $schedule['start'] ) ); ?></td>
						<td><?php echo esc_html( wp_date( 'M j, Y H:i', $schedule['end'] ) ); ?></td>
						<td><?php echo esc_html( $end_action_labels[ $schedule['end_action'] ] ?? $end_action_labels['restore'] ); ?></td>
						<td>
							<span class="rwpp-schedule-status rwpp-schedule-status--<?php echo esc_attr( $schedule['status'] ); ?>">
								<?php echo esc_html( $status_labels[ $schedule['status'] ] ?? $schedule['status'] ); ?>
							</span>
						</td>
						<td class="rwpp-schedule-actions">
							<?php if ( $has_pro_license && in_array( $schedule['status'], [ 'upcoming', 'active' ], true ) ) : ?>
								<button type="button" class="button button-small rwpp-edit-schedule"><?php esc_html_e( 'Edit', 'rearrange-woocommerce-products' ); ?></button>
							<?php endif; ?>
							<?php if ( $has_pro_license && 'active' === $schedule['status'] ) : ?>
								<button type="button" class="button button-small rwpp-end-schedule"><?php esc_html_e( 'End now', 'rearrange-woocommerce-products' ); ?></button>
							<?php endif; ?>
							<button type="button" class="button button-small rwpp-delete-schedule"><?php esc_html_e( 'Delete', 'rearrange-woocommerce-products' ); ?></button>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php else : ?>
		<div class="rwpp-preset-empty-state rwpp-schedules-empty">
			<div class="rwpp-empty-icon"><?php \ReWooProducts\Helpers::the_icon( 'calendar_month' ); ?></div>
			<h3><?php esc_html_e( 'No schedules yet', 'rearrange-woocommerce-products' ); ?></h3>
			<p><?php esc_html_e( 'Pick a saved preset and a start and end time. Shoppers see that order while the schedule runs.', 'rearrange-woocommerce-products' ); ?></p>
		</div>
	<?php endif; ?>
</div>

<?php if ( $has_pro_license ) : ?>
<!-- Add / Edit Schedule Modal -->
<div id="rwpp-schedule-modal" class="rwpp-modal rwpp-modal-hidden">
	<div class="rwpp-modal-overlay"></div>
	<div class="rwpp-modal-content">
		<div class="rwpp-modal-header">
			<h2 id="rwpp-schedule-modal-title"><?php esc_html_e( 'Add schedule', 'rearrange-woocommerce-products' ); ?></h2>
			<button type="button" class="rwpp-modal-close">&times;</button>
		</div>
		<div class="rwpp-modal-body">
			<input type="hidden" id="rwpp-schedule-id" value="0">
			<div class="rwpp-form-field">
				<label class="rwpp-form-label" for="rwpp-schedule-name"><?php esc_html_e( 'Schedule name:', 'rearrange-woocommerce-products' ); ?> <span class="rwpp-text-danger">*</span></label>
				<input type="text" id="rwpp-schedule-name" class="widefat" placeholder="<?php esc_attr_e( 'e.g. Black Friday 2026', 'rearrange-woocommerce-products' ); ?>" maxlength="100" required>
			</div>
			<div class="rwpp-form-field">
				<label class="rwpp-form-label" for="rwpp-schedule-preset"><?php esc_html_e( 'Preset:', 'rearrange-woocommerce-products' ); ?> <span class="rwpp-text-danger">*</span></label>
				<select id="rwpp-schedule-preset" class="widefat">
					<option value=""><?php esc_html_e( 'Choose a preset', 'rearrange-woocommerce-products' ); ?></option>
					<?php
					// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
					foreach ( $presets as $preset ) :
						// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
						$scope_label = __( 'Global', 'rearrange-woocommerce-products' );
						if ( $preset->category_id > 0 ) {
							// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound, WordPress.WP.GlobalVariablesOverride.Prohibited
							$term = get_term( $preset->category_id, 'product_cat' );
							if ( $term && ! is_wp_error( $term ) ) {
								// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
								$scope_label = $term->name;
							}
						}
						// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
						$product_count = SortPresets::get_preset_actual_product_count( $preset );
						?>
						<option value="<?php echo esc_attr( $preset->id ); ?>">
							<?php
							echo esc_html(
								sprintf(
									/* translators: 1: preset name, 2: scope (Global or a category name), 3: number of products */
									_n( '%1$s (%2$s, %3$d product)', '%1$s (%2$s, %3$d products)', $product_count, 'rearrange-woocommerce-products' ),
									$preset->preset_name,
									$scope_label,
									$product_count
								)
							);
							?>
						</option>
					<?php endforeach; ?>
				</select>
				<span class="rwpp-field-hint" id="rwpp-schedule-locked-hint" style="display: none;"><?php esc_html_e( 'The preset and start time are locked while the schedule is running.', 'rearrange-woocommerce-products' ); ?></span>
			</div>
			<div class="rwpp-form-field">
				<label class="rwpp-form-label" for="rwpp-schedule-start"><?php esc_html_e( 'Starts:', 'rearrange-woocommerce-products' ); ?> <span class="rwpp-text-danger">*</span></label>
				<input type="datetime-local" id="rwpp-schedule-start" class="widefat" required>
			</div>
			<div class="rwpp-form-field">
				<label class="rwpp-form-label" for="rwpp-schedule-end"><?php esc_html_e( 'Ends:', 'rearrange-woocommerce-products' ); ?> <span class="rwpp-text-danger">*</span></label>
				<input type="datetime-local" id="rwpp-schedule-end" class="widefat" required>
				<span class="rwpp-field-hint"><?php esc_html_e( 'The schedule stops at the start of this minute.', 'rearrange-woocommerce-products' ); ?></span>
				<span class="rwpp-field-hint">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %s: store timezone */
							__( 'Times use the store timezone (%s).', 'rearrange-woocommerce-products' ),
							wp_timezone_string()
						)
					);
					?>
				</span>
			</div>
			<div class="rwpp-form-field">
				<span class="rwpp-form-label"><?php esc_html_e( 'When it ends:', 'rearrange-woocommerce-products' ); ?></span>
				<label class="rwpp-radio-option">
					<input type="radio" name="rwpp-schedule-end-action" value="restore" checked>
					<?php esc_html_e( 'Go back to the regular order', 'rearrange-woocommerce-products' ); ?>
				</label>
				<label class="rwpp-radio-option">
					<input type="radio" name="rwpp-schedule-end-action" value="keep">
					<?php esc_html_e( 'Keep this order as the regular order', 'rearrange-woocommerce-products' ); ?>
				</label>
			</div>
		</div>
		<div class="rwpp-modal-footer">
			<button type="button" class="button" id="rwpp-cancel-schedule"><?php esc_html_e( 'Cancel', 'rearrange-woocommerce-products' ); ?></button>
			<button type="button" class="button button-primary" id="rwpp-save-schedule"><?php esc_html_e( 'Save schedule', 'rearrange-woocommerce-products' ); ?></button>
		</div>
	</div>
</div>
<?php endif; ?>

<!-- Confirm Modal (Generic) -->
<div id="rwpp-confirm-modal" class="rwpp-modal rwpp-modal-hidden">
	<div class="rwpp-modal-overlay"></div>
	<div class="rwpp-modal-content">
		<div class="rwpp-modal-header">
			<h2 id="rwpp-confirm-modal-title"><?php esc_html_e( 'Confirm Action', 'rearrange-woocommerce-products' ); ?></h2>
			<button type="button" class="rwpp-modal-close" data-action="cancel">&times;</button>
		</div>
		<div class="rwpp-modal-body">
			<p id="rwpp-confirm-modal-message"></p>
		</div>
		<div class="rwpp-modal-footer">
			<button type="button" class="button" data-action="cancel"><?php esc_html_e( 'Cancel', 'rearrange-woocommerce-products' ); ?></button>
			<button type="button" class="button button-primary" id="rwpp-confirm-modal-confirm"><?php esc_html_e( 'Confirm', 'rearrange-woocommerce-products' ); ?></button>
		</div>
	</div>
</div>

<!-- Alert Modal (Generic) -->
<div id="rwpp-alert-modal" class="rwpp-modal rwpp-modal-hidden">
	<div class="rwpp-modal-overlay"></div>
	<div class="rwpp-modal-content">
		<div class="rwpp-modal-header">
			<h2 id="rwpp-alert-modal-title"><?php esc_html_e( 'Notice', 'rearrange-woocommerce-products' ); ?></h2>
			<button type="button" class="rwpp-modal-close" data-action="close">&times;</button>
		</div>
		<div class="rwpp-modal-body">
			<div id="rwpp-alert-modal-message"></div>
		</div>
		<div class="rwpp-modal-footer">
			<button type="button" class="button button-primary" data-action="close"><?php esc_html_e( 'Close', 'rearrange-woocommerce-products' ); ?></button>
		</div>
	</div>
</div>
