<?php
/**
 * List / Grid view switch for the products list.
 *
 * Expects $rwpp_products_view ('list' or 'grid').
 *
 * @package ReWooProducts
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$rwpp_view_options = [
	'list' => [
		'icon'  => 'view_list',
		'label' => __( 'List view', 'rearrange-woocommerce-products' ),
	],
	'grid' => [
		'icon'  => 'grid_view',
		'label' => __( 'Grid view', 'rearrange-woocommerce-products' ),
	],
];
?>
<div class="rwpp-view-switch" role="group" aria-label="<?php esc_attr_e( 'View', 'rearrange-woocommerce-products' ); ?>">
	<?php foreach ( $rwpp_view_options as $rwpp_view_key => $rwpp_view_option ) : ?>
		<button type="button" class="rwpp-view-switch-btn" data-view="<?php echo esc_attr( $rwpp_view_key ); ?>" aria-pressed="<?php echo $rwpp_view_key === $rwpp_products_view ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( $rwpp_view_option['label'] ); ?>" title="<?php echo esc_attr( $rwpp_view_option['label'] ); ?>">
			<?php \ReWooProducts\Helpers::the_icon( $rwpp_view_option['icon'] ); ?>
		</button>
	<?php endforeach; ?>
</div>
