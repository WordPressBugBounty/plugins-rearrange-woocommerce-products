<?php
/**
 * Product Box
 *
 * One markup for both the list and grid views. The view is set by a class on
 * #rwpp-products-list, so only CSS changes between them.
 *
 * @package ReWooProducts
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?>
<div class="rwpp-product" data-id="<?php echo esc_attr( $post->ID ); ?>">
	<div class="rwpp-product-handle">
		<?php \ReWooProducts\Helpers::the_icon( 'drag_indicator' ); ?>
	</div>

	<div class="rwpp-product-image">
		<?php echo $product->get_image( 'woocommerce_thumbnail', [ 'sizes' => '(max-width: 782px) 50vw, 240px' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>

	<div class="rwpp-product-details">
		<div class="rwpp-product-name" title="<?php the_title_attribute(); ?>"><?php the_title(); ?></div>
		<div class="rwpp-product-meta">
			<span class="rwpp-product-sku">SKU: <?php echo $product->get_sku() ? esc_html( $product->get_sku() ) : '-'; ?></span>
			<?php if ( $product->is_in_stock() ) : ?>
				<span class="rwpp-product-stock instock"><?php esc_html_e( 'Instock', 'rearrange-woocommerce-products' ); ?></span>
			<?php else : ?>
				<span class="rwpp-product-stock outofstock"><?php esc_html_e( 'Outofstock', 'rearrange-woocommerce-products' ); ?></span>
			<?php endif; ?>
			<?php if ( in_array( $product->get_stock_status(), \ReWooProducts\StockPushRules::PUSHABLE_STATUSES, true ) ) : ?>
				<?php // Shown by the rwpp-stock-push classes on #rwpp-products-list. ?>
				<span class="rwpp-product-status shown-last" data-stock="<?php echo esc_attr( $product->get_stock_status() ); ?>"><?php esc_html_e( 'Shown last', 'rearrange-woocommerce-products' ); ?></span>
			<?php endif; ?>
			<?php if ( 'private' === get_post_status( $post->ID ) ) : ?>
				<span class="rwpp-product-status private"><?php esc_html_e( 'Private', 'rearrange-woocommerce-products' ); ?></span>
			<?php endif; ?>
		</div>
	</div>

	<div class="rwpp-product-price">
		<?php echo $product->get_price_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>

	<div class="rwpp-product-menu">
		<?php // Grid view only: View / Edit open from this button, the move buttons are hidden. ?>
		<button type="button" class="rwpp-product-menu-toggle" aria-expanded="false" aria-controls="rwpp-product-actions-<?php echo esc_attr( $post->ID ); ?>" aria-label="<?php esc_attr_e( 'More actions', 'rearrange-woocommerce-products' ); ?>" title="<?php esc_attr_e( 'More actions', 'rearrange-woocommerce-products' ); ?>">
			<?php \ReWooProducts\Helpers::the_icon( 'more_vert' ); ?>
		</button>

		<div class="rwpp-product-actions" id="rwpp-product-actions-<?php echo esc_attr( $post->ID ); ?>">
			<button type="button" class="rwpp-action-btn move-top" title="<?php esc_attr_e( 'Move to top', 'rearrange-woocommerce-products' ); ?>">
				<?php \ReWooProducts\Helpers::the_icon( 'arrow_upward' ); ?>
				<span class="rwpp-action-label"><?php esc_html_e( 'Move to top', 'rearrange-woocommerce-products' ); ?></span>
			</button>
			<button type="button" class="rwpp-action-btn move-up" title="<?php esc_attr_e( 'Move up', 'rearrange-woocommerce-products' ); ?>">
				<?php \ReWooProducts\Helpers::the_icon( 'keyboard_arrow_up' ); ?>
				<span class="rwpp-action-label"><?php esc_html_e( 'Move up', 'rearrange-woocommerce-products' ); ?></span>
			</button>
			<button type="button" class="rwpp-action-btn move-down" title="<?php esc_attr_e( 'Move down', 'rearrange-woocommerce-products' ); ?>">
				<?php \ReWooProducts\Helpers::the_icon( 'keyboard_arrow_down' ); ?>
				<span class="rwpp-action-label"><?php esc_html_e( 'Move down', 'rearrange-woocommerce-products' ); ?></span>
			</button>
			<button type="button" class="rwpp-action-btn move-bottom" title="<?php esc_attr_e( 'Move to bottom', 'rearrange-woocommerce-products' ); ?>">
				<?php \ReWooProducts\Helpers::the_icon( 'arrow_downward' ); ?>
				<span class="rwpp-action-label"><?php esc_html_e( 'Move to bottom', 'rearrange-woocommerce-products' ); ?></span>
			</button>
			<a href="<?php the_permalink(); ?>" class="button button-secondary button-compact" target="_blank" title="<?php esc_attr_e( 'View', 'rearrange-woocommerce-products' ); ?>">
				<?php \ReWooProducts\Helpers::the_icon( 'visibility' ); ?> <?php esc_html_e( 'View', 'rearrange-woocommerce-products' ); ?>
			</a>
			<a href="<?php echo esc_url( get_edit_post_link() ); ?>" class="button button-secondary button-compact" target="_blank" title="<?php esc_attr_e( 'Edit', 'rearrange-woocommerce-products' ); ?>">
				<?php \ReWooProducts\Helpers::the_icon( 'edit' ); ?> <?php esc_html_e( 'Edit', 'rearrange-woocommerce-products' ); ?>
			</a>
		</div>
	</div>
</div>
