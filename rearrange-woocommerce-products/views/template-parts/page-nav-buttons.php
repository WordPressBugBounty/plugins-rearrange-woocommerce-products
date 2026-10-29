<?php
/**
 * Back to Top / Jump to Bottom buttons, shown at the right end of .rwpp-footer
 *
 * @package ReWooProducts
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<!-- Page Navigation Buttons -->
<div class="rwpp-page-nav-buttons">
	<button id="rwpp-scroll-to-top" type="button" class="button button-secondary button-large rwpp-page-nav-btn rwpp-scroll-top" style="display: none;" aria-label="<?php esc_attr_e( 'Back to Top', 'rearrange-woocommerce-products' ); ?>">
		<?php \ReWooProducts\Helpers::the_icon( 'keyboard_arrow_up' ); ?>
		<span class="rwpp-nav-label"><?php esc_html_e( 'Back to Top', 'rearrange-woocommerce-products' ); ?></span>
	</button>
	<button id="rwpp-scroll-to-bottom" type="button" class="button button-secondary button-large rwpp-page-nav-btn rwpp-scroll-bottom" style="display: none;" aria-label="<?php esc_attr_e( 'Jump to Bottom', 'rearrange-woocommerce-products' ); ?>">
		<?php \ReWooProducts\Helpers::the_icon( 'keyboard_arrow_down' ); ?>
		<span class="rwpp-nav-label"><?php esc_html_e( 'Jump to Bottom', 'rearrange-woocommerce-products' ); ?></span>
	</button>
</div>
