<?php
/**
 * Upgrade Notice Template
 *
 * Displayed when users try to access pro features without a valid license.
 * Leads with the feature of the current page, then the other Pro features.
 *
 * @package ReWooProducts
 */

use ReWooProducts\Upsell;
use ReWooProducts\UpsellRules;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$rwpp_page    = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';
$rwpp_feature = UpsellRules::feature_for_page( $rwpp_page );
$rwpp_content = Upsell::feature_content( $rwpp_feature );
$rwpp_others  = array_diff( UpsellRules::FEATURES, [ $rwpp_feature ] );
?>
<div class="rwpp-tab-content rwpp-upgrade-notice-tab">
	<div class="rwpp-upgrade-page rwpp-promo">
		<div class="rwpp-upgrade-content-wrapper">

			<!-- Hero -->
			<section class="rwpp-promo-hero">
				<div class="rwpp-promo-hero__copy">
					<p class="rwpp-promo-eyebrow">
						<span class="rwpp-promo-eyebrow__icon"><?php \ReWooProducts\Helpers::the_icon( $rwpp_content['icon'] ); ?></span>
						<?php echo esc_html( $rwpp_content['title'] ); ?>
						<span class="rwpp-promo-pill">PRO</span>
					</p>
					<h1 class="rwpp-promo-title"><?php echo esc_html( $rwpp_content['headline'] ); ?></h1>
					<p class="rwpp-promo-lede"><?php echo esc_html( $rwpp_content['description'] ); ?></p>

					<ol class="rwpp-promo-ranks">
						<?php foreach ( array_values( $rwpp_content['benefits'] ) as $rwpp_i => $rwpp_benefit ) : ?>
							<li style="--rwpp-rank: <?php echo (int) $rwpp_i; ?>">
								<span class="rwpp-promo-ranks__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $rwpp_i + 1 ) ); ?></span>
								<span class="rwpp-promo-ranks__text"><?php echo esc_html( $rwpp_benefit ); ?></span>
								<span class="rwpp-promo-ranks__handle" aria-hidden="true"><?php \ReWooProducts\Helpers::the_icon( 'drag_indicator' ); ?></span>
							</li>
						<?php endforeach; ?>
					</ol>

					<div class="rwpp-promo-actions">
						<?php if ( Upsell::trial_available() ) : ?>
							<a href="<?php echo esc_url( Upsell::trial_url() ); ?>" class="rwpp-promo-btn rwpp-promo-btn--primary"><?php esc_html_e( 'Start free trial', 'rearrange-woocommerce-products' ); ?></a>
							<a href="<?php echo esc_url( Upsell::upgrade_url() ); ?>" class="rwpp-promo-btn rwpp-promo-btn--ghost"><?php esc_html_e( 'See pricing', 'rearrange-woocommerce-products' ); ?></a>
						<?php else : ?>
							<a href="<?php echo esc_url( Upsell::upgrade_url() ); ?>" class="rwpp-promo-btn rwpp-promo-btn--primary"><?php esc_html_e( 'See pricing', 'rearrange-woocommerce-products' ); ?></a>
						<?php endif; ?>
					</div>

					<p class="rwpp-promo-note">
						<?php if ( Upsell::trial_available() ) : ?>
							<span><?php esc_html_e( '3-day free trial. Cancel any time.', 'rearrange-woocommerce-products' ); ?></span>
						<?php endif; ?>
						<a href="https://wordpress.org/plugins/rearrange-woocommerce-products/" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Trusted by 20,000+ active stores', 'rearrange-woocommerce-products' ); ?>
						</a>
					</p>
				</div>

				<?php if ( $rwpp_content['image'] ) : ?>
					<div class="rwpp-promo-hero__visual">
						<div class="rwpp-promo-window">
							<div class="rwpp-promo-window__bar" aria-hidden="true"><span></span><span></span><span></span></div>
							<img src="<?php echo esc_url( $rwpp_content['image'] ); ?>" alt="<?php echo esc_attr( sprintf( /* translators: %s: feature name */ __( '%s screen', 'rearrange-woocommerce-products' ), $rwpp_content['title'] ) ); ?>" loading="lazy" />
						</div>
					</div>
				<?php endif; ?>
			</section>

			<!-- Also in Pro -->
			<section class="rwpp-promo-section rwpp-promo-more">
				<div class="rwpp-promo-section__head">
					<h2 class="rwpp-promo-section__title"><?php esc_html_e( 'Also in Pro', 'rearrange-woocommerce-products' ); ?></h2>
					<p class="rwpp-promo-section__lede"><?php esc_html_e( 'One license unlocks every Pro feature.', 'rearrange-woocommerce-products' ); ?></p>
				</div>

				<div class="rwpp-promo-strip">
					<?php
					foreach ( $rwpp_others as $rwpp_other ) :
						$rwpp_other_content = Upsell::feature_content( $rwpp_other );
						?>
						<a class="rwpp-promo-strip__item" href="<?php echo esc_url( admin_url( 'admin.php?page=' . $rwpp_other_content['page'] ) ); ?>">
							<span class="rwpp-promo-strip__icon"><?php \ReWooProducts\Helpers::the_icon( $rwpp_other_content['icon'] ); ?></span>
							<span class="rwpp-promo-strip__text">
								<span class="rwpp-promo-strip__title"><?php echo esc_html( $rwpp_other_content['title'] ); ?></span>
								<span class="rwpp-promo-strip__desc"><?php echo esc_html( $rwpp_other_content['headline'] ); ?></span>
							</span>
							<span class="rwpp-promo-strip__arrow" aria-hidden="true"><?php \ReWooProducts\Helpers::the_icon( 'chevron_right' ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</section>

			<!-- Pricing -->
			<section class="rwpp-promo-band">
				<div class="rwpp-promo-band__copy">
					<p class="rwpp-promo-eyebrow"><?php esc_html_e( 'Licenses', 'rearrange-woocommerce-products' ); ?></p>
					<h2 class="rwpp-promo-section__title"><?php esc_html_e( 'Pick a license', 'rearrange-woocommerce-products' ); ?></h2>
					<p class="rwpp-promo-band__lede"><?php esc_html_e( 'Every license includes all Pro features and priority support.', 'rearrange-woocommerce-products' ); ?></p>
					<?php if ( is_multisite() ) : ?>
						<p class="rwpp-promo-band__agency"><?php esc_html_e( 'Managing several stores? The Agency license covers them all.', 'rearrange-woocommerce-products' ); ?></p>
					<?php endif; ?>
					<div class="rwpp-promo-actions">
						<a href="<?php echo esc_url( Upsell::upgrade_url() ); ?>" class="rwpp-promo-btn rwpp-promo-btn--primary"><?php esc_html_e( 'See pricing', 'rearrange-woocommerce-products' ); ?></a>
						<?php if ( Upsell::trial_available() ) : ?>
							<a href="<?php echo esc_url( Upsell::trial_url() ); ?>" class="rwpp-promo-btn rwpp-promo-btn--ghost"><?php esc_html_e( 'Start free trial', 'rearrange-woocommerce-products' ); ?></a>
						<?php endif; ?>
					</div>
				</div>

				<ol class="rwpp-promo-tiers">
					<?php foreach ( array_values( Upsell::license_tiers() ) as $rwpp_i => $rwpp_tier ) : ?>
						<li class="rwpp-promo-tier<?php echo ! empty( $rwpp_tier['featured'] ) ? ' rwpp-promo-tier--featured' : ''; ?>">
							<span class="rwpp-promo-ranks__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $rwpp_i + 1 ) ); ?></span>
							<span class="rwpp-promo-tier__label"><?php echo esc_html( $rwpp_tier['label'] ?? '' ); ?></span>
							<span class="rwpp-promo-tier__sites"><?php echo esc_html( $rwpp_tier['sites'] ?? '' ); ?></span>
							<?php if ( ! empty( $rwpp_tier['featured'] ) ) : ?>
								<span class="rwpp-promo-tier__ribbon"><?php esc_html_e( 'Best for agencies', 'rearrange-woocommerce-products' ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>
			</section>

			<!-- Testimonials -->
			<section class="rwpp-promo-section rwpp-promo-voices">
				<div class="rwpp-promo-section__head">
					<h2 class="rwpp-promo-section__title"><?php esc_html_e( 'What store owners say', 'rearrange-woocommerce-products' ); ?></h2>
					<p class="rwpp-promo-section__lede"><?php esc_html_e( 'Reviews from WordPress.org.', 'rearrange-woocommerce-products' ); ?></p>
				</div>

		<!-- Testimonial Section -->
		<div class="rwpp-testimonial-carousel">
			<div class="rwpp-testimonial-carousel-wrapper">
				<div class="rwpp-testimonial-slides">
					<div class="rwpp-testimonial-slide active">
						<div class="rwpp-testimonial-card">
							<div class="rwpp-testimonial-header">
								<div class="rwpp-testimonial-avatar">M</div>
								<div class="rwpp-testimonial-author">
									<div class="rwpp-author-name"><?php esc_html_e( 'medusa88', 'rearrange-woocommerce-products' ); ?></div>
								</div>
							</div>
							<p class="rwpp-testimonial-text">
								<?php esc_html_e( '"Great plugin. Very happy with the new update with product images, which makes it much easier to rearrange. Had a small issue which was fixed within a day – great support!"', 'rearrange-woocommerce-products' ); ?>
							</p>
							<div class="rwpp-testimonial-rating">
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
							</div>
						</div>
					</div>

					<div class="rwpp-testimonial-slide">
						<div class="rwpp-testimonial-card">
							<div class="rwpp-testimonial-header">
								<div class="rwpp-testimonial-avatar">DD</div>
								<div class="rwpp-testimonial-author">
									<div class="rwpp-author-name"><?php esc_html_e( 'DesignDNA', 'rearrange-woocommerce-products' ); ?></div>
								</div>
							</div>
							<p class="rwpp-testimonial-text">
								<?php esc_html_e( '"Easy to use and WORKS!!!"', 'rearrange-woocommerce-products' ); ?>
							</p>
							<div class="rwpp-testimonial-rating">
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
							</div>
						</div>
					</div>

					<div class="rwpp-testimonial-slide">
						<div class="rwpp-testimonial-card">
							<div class="rwpp-testimonial-header">
								<div class="rwpp-testimonial-avatar">DO</div>
								<div class="rwpp-testimonial-author">
									<div class="rwpp-author-name"><?php esc_html_e( 'dreamoutlaw', 'rearrange-woocommerce-products' ); ?></div>
								</div>
							</div>
							<p class="rwpp-testimonial-text">
								<?php esc_html_e( '"OMG! What a time saver! This was a perfect solution for me. After agonizing over the thought of manually rearranging the products in my Woocommerce site, I literally installed the plugin in seconds, and rearranged my products in seconds. Results were instantaneous. Not exaggerating. Very grateful!"', 'rearrange-woocommerce-products' ); ?>
							</p>
							<div class="rwpp-testimonial-rating">
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
							</div>
						</div>
					</div>

					<div class="rwpp-testimonial-slide">
						<div class="rwpp-testimonial-card">
							<div class="rwpp-testimonial-header">
								<div class="rwpp-testimonial-avatar">TC</div>
								<div class="rwpp-testimonial-author">
									<div class="rwpp-author-name"><?php esc_html_e( 'TomCobbley', 'rearrange-woocommerce-products' ); ?></div>
								</div>
							</div>
							<p class="rwpp-testimonial-text">
								<?php esc_html_e( '"Before I found this I spent ages trying to re-order my products in various categories. This plugin is easy to use and does a good job."', 'rearrange-woocommerce-products' ); ?>
							</p>
							<div class="rwpp-testimonial-rating">
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
							</div>
						</div>
					</div>

					<div class="rwpp-testimonial-slide">
						<div class="rwpp-testimonial-card">
							<div class="rwpp-testimonial-header">
								<div class="rwpp-testimonial-avatar">YC</div>
								<div class="rwpp-testimonial-author">
									<div class="rwpp-author-name"><?php esc_html_e( 'Yuriy Chamkoriyski', 'rearrange-woocommerce-products' ); ?></div>
								</div>
							</div>
							<p class="rwpp-testimonial-text">
								<?php esc_html_e( '"This plugin is very small, but very useful. It allows you to arrange your store products as you wish. The support from the author is simple outstanding! Fast and thoughfull! Thanks"', 'rearrange-woocommerce-products' ); ?>
							</p>
							<div class="rwpp-testimonial-rating">
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
							</div>
						</div>
					</div>

					<div class="rwpp-testimonial-slide">
						<div class="rwpp-testimonial-card">
							<div class="rwpp-testimonial-header">
								<div class="rwpp-testimonial-avatar">AS</div>
								<div class="rwpp-testimonial-author">
									<div class="rwpp-author-name"><?php esc_html_e( 'Ahmad Syauqie', 'rearrange-woocommerce-products' ); ?></div>
								</div>
							</div>
							<p class="rwpp-testimonial-text">
								<?php esc_html_e( '"I tried so many attempts to arrange product orders on WooCommerce, none of them are working. After I found this plugin, and voila! It works like charms! Thanks dude, you saved my day!"', 'rearrange-woocommerce-products' ); ?>
							</p>
							<div class="rwpp-testimonial-rating">
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
								<?php \ReWooProducts\Helpers::the_icon( 'star-fill' ); ?>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Dots Navigation -->
			<div class="rwpp-carousel-dots">
				<button class="rwpp-carousel-dot active" aria-label="<?php esc_attr_e( 'Go to testimonial 1', 'rearrange-woocommerce-products' ); ?>" data-slide="0"></button>
				<button class="rwpp-carousel-dot" aria-label="<?php esc_attr_e( 'Go to testimonial 2', 'rearrange-woocommerce-products' ); ?>" data-slide="1"></button>
				<button class="rwpp-carousel-dot" aria-label="<?php esc_attr_e( 'Go to testimonial 3', 'rearrange-woocommerce-products' ); ?>" data-slide="2"></button>
				<button class="rwpp-carousel-dot" aria-label="<?php esc_attr_e( 'Go to testimonial 4', 'rearrange-woocommerce-products' ); ?>" data-slide="3"></button>
				<button class="rwpp-carousel-dot" aria-label="<?php esc_attr_e( 'Go to testimonial 5', 'rearrange-woocommerce-products' ); ?>" data-slide="4"></button>
				<button class="rwpp-carousel-dot" aria-label="<?php esc_attr_e( 'Go to testimonial 6', 'rearrange-woocommerce-products' ); ?>" data-slide="5"></button>
			</div>
		</div>
			</section>
		</div>
	</div>
</div>
