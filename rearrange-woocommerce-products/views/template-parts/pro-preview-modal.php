<?php
/**
 * Presets preview modal for free users, opened by the Save as Preset button.
 *
 * Shows copy and a screenshot only. The current (unsaved) order stays on screen.
 *
 * @package ReWooProducts
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$rwpp_preview = \ReWooProducts\Upsell::feature_content( 'presets' );
?>
<div class="rwpp-modal rwpp-pro-preview-modal rwpp-promo" id="rwpp-pro-preview-modal" aria-hidden="true">
	<div class="rwpp-modal__overlay" tabindex="-1" data-micromodal-close>
		<div class="rwpp-modal__container" role="dialog" aria-modal="true" aria-labelledby="rwpp-pro-preview-title">
			<button type="button" class="rwpp-modal__close rwpp-pro-preview-close" aria-label="<?php esc_attr_e( 'Close modal', 'rearrange-woocommerce-products' ); ?>" data-micromodal-close>&times;</button>

			<div class="rwpp-pro-preview-visual">
				<?php if ( $rwpp_preview['image'] ) : ?>
					<div class="rwpp-promo-window">
						<div class="rwpp-promo-window__bar" aria-hidden="true"><span></span><span></span><span></span></div>
						<img src="<?php echo esc_url( $rwpp_preview['image'] ); ?>" alt="<?php esc_attr_e( 'Presets screen', 'rearrange-woocommerce-products' ); ?>" loading="lazy" />
					</div>
				<?php endif; ?>
			</div>

			<div class="rwpp-modal__content rwpp-pro-preview-body">
				<p class="rwpp-promo-eyebrow">
					<span class="rwpp-promo-eyebrow__icon"><?php \ReWooProducts\Helpers::the_icon( $rwpp_preview['icon'] ); ?></span>
					<?php echo esc_html( $rwpp_preview['title'] ); ?>
					<span class="rwpp-promo-pill">PRO</span>
				</p>
				<h2 id="rwpp-pro-preview-title" class="rwpp-pro-preview-title"><?php echo esc_html( $rwpp_preview['headline'] ); ?></h2>
				<p class="rwpp-pro-preview-lede"><?php echo esc_html( $rwpp_preview['description'] ); ?></p>
				<?php if ( \ReWooProducts\Upsell::trial_available() ) : ?>
					<p class="rwpp-pro-preview-note"><?php esc_html_e( '3-day free trial. Cancel any time.', 'rearrange-woocommerce-products' ); ?></p>
				<?php endif; ?>
			</div>

			<?php // New tab, so unsaved drags on this screen aren't lost. ?>
			<div class="rwpp-modal__footer rwpp-pro-preview-footer">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $rwpp_preview['page'] ) ); ?>" class="rwpp-promo-btn rwpp-promo-btn--quiet" target="_blank" rel="noopener"><?php esc_html_e( 'See all Pro features', 'rearrange-woocommerce-products' ); ?></a>
				<a href="<?php echo esc_url( \ReWooProducts\Upsell::trial_url() ); ?>" class="rwpp-promo-btn rwpp-promo-btn--primary" target="_blank" rel="noopener"><?php echo esc_html( \ReWooProducts\Upsell::cta_label() ); ?></a>
			</div>
		</div>
	</div>
</div>
