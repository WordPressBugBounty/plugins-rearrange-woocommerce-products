<?php
/**
 * Upgrade card on the Freemius Account page, for sites without a Pro license.
 *
 * @package ReWooProducts
 */

use ReWooProducts\Helpers;
use ReWooProducts\Upsell;
use ReWooProducts\UpsellRules;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<div class="rwpp-account-upgrade">
	<div class="rwpp-account-upgrade__copy">
		<p class="rwpp-account-upgrade__eyebrow">
			<?php esc_html_e( 'Free plan', 'rearrange-woocommerce-products' ); ?>
			<span class="rwpp-promo-pill">PRO</span>
		</p>
		<h2 class="rwpp-account-upgrade__title"><?php esc_html_e( 'Get the Pro tools for sorting', 'rearrange-woocommerce-products' ); ?></h2>
		<p class="rwpp-account-upgrade__text"><?php esc_html_e( 'Save orders as presets, schedule them for sales, sort hundreds of products at once and move your order between sites. Licenses cover 1, 5 or 25 stores.', 'rearrange-woocommerce-products' ); ?></p>
		<ul class="rwpp-account-upgrade__features">
			<?php foreach ( UpsellRules::FEATURES as $rwpp_feature ) : ?>
				<?php $rwpp_content = Upsell::feature_content( $rwpp_feature ); ?>
				<li><?php Helpers::the_icon( $rwpp_content['icon'] ); ?><?php echo esc_html( $rwpp_content['title'] ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<div class="rwpp-account-upgrade__actions">
		<a href="<?php echo esc_url( Upsell::trial_url() ); ?>" class="rwpp-account-upgrade__cta"><?php echo esc_html( Upsell::cta_label() ); ?></a>
		<?php if ( Upsell::trial_available() ) : ?>
			<a href="<?php echo esc_url( Upsell::upgrade_url() ); ?>" class="rwpp-account-upgrade__link"><?php esc_html_e( 'See pricing', 'rearrange-woocommerce-products' ); ?></a>
		<?php endif; ?>
	</div>
</div>
