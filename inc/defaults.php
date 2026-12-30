<?php
/**
 * Default content for every Customizer-controlled string, so the theme renders
 * the full design out of the box and every value stays editable.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

/**
 * All theme-mod defaults.
 *
 * @return array<string, mixed>
 */
function vela_defaults() {
	static $defaults = null;
	if ( null !== $defaults ) {
		return $defaults;
	}

	$defaults = array(
		// Announcement bar.
		'announce_enabled'   => true,
		'announce_label'     => __( 'Seasonal Sale:', 'vela' ),
		'announce_highlight' => __( 'Up to 35% off curated essentials', 'vela' ),
		'announce_extra'     => __( 'Free express shipping over {threshold}', 'vela' ),
		'announce_code'      => 'VELA15',
		'announce_link_text' => __( 'Shop Deals', 'vela' ),
		'announce_link_url'  => '#deals',

		// Brand.
		'brand_tagline'      => __( 'Storefront', 'vela' ),
		'footer_about'       => __( 'A modular storefront built for modern brands—combining vibrant gradient highlights with crisp product presentation.', 'vela' ),
		'footer_copyright'   => __( '© {year} {site}. All rights reserved.', 'vela' ),

		// Store promises (used by trust strip, PDP and drawer).
		'free_shipping_threshold' => 75,
		'trust_1_title'      => __( 'Free Shipping', 'vela' ),
		'trust_1_text'       => __( 'On orders over {threshold}', 'vela' ),
		'trust_2_title'      => __( 'Secure Checkout', 'vela' ),
		'trust_2_text'       => __( 'Encrypted payments', 'vela' ),
		'trust_3_title'      => __( '30-Day Returns', 'vela' ),
		'trust_3_text'       => __( 'Hassle-free exchanges', 'vela' ),
		'trust_4_title'      => __( '24/7 Support', 'vela' ),
		'trust_4_text'       => __( 'Dedicated specialists', 'vela' ),
		'pdp_guarantee_1'    => __( 'Free express delivery on orders over {threshold}', 'vela' ),
		'pdp_guarantee_2'    => __( '30-day risk-free returns & 2-year warranty', 'vela' ),
		'pdp_shipping_text'  => __( 'Orders placed before 2:00 PM ship the same business day via insured express courier. Every order includes a 30-day prepaid return window and a full 2-year hardware warranty.', 'vela' ),

		// Hero slides.
		'hero_1_badge'  => __( 'New Season Collection', 'vela' ),
		'hero_1_title'  => __( 'Curated essentials for every space', 'vela' ),
		'hero_1_text'   => __( 'Modular audio, architectural home objects, and everyday carry designed for modern living.', 'vela' ),
		'hero_1_button' => __( 'Shop Collection', 'vela' ),
		'hero_1_url'    => '#featured',
		'hero_1_image'  => 0,
		'hero_2_badge'  => __( 'Smart Home Event · Save 25%', 'vela' ),
		'hero_2_title'  => __( 'Elevate your kitchen and living room', 'vela' ),
		'hero_2_text'   => __( 'Brushed-steel espresso makers, ambient lighting, and connected speakers engineered for daily rituals.', 'vela' ),
		'hero_2_button' => __( 'Shop Home Deals', 'vela' ),
		'hero_2_url'    => '#deals',
		'hero_2_image'  => 0,
		'hero_3_badge'  => __( 'Workspace & Carry Drop', 'vela' ),
		'hero_3_title'  => __( 'Precision gear built for focus anywhere', 'vela' ),
		'hero_3_text'   => __( 'Pair anodized mechanical keyboards, commuter packs, and noise-isolating earbuds with bundle savings.', 'vela' ),
		'hero_3_button' => __( 'Build Your Kit', 'vela' ),
		'hero_3_url'    => '#bundles',
		'hero_3_image'  => 0,

		// Quick promo cards beside the hero.
		'promo_a_kicker' => __( 'Up to 30% Off', 'vela' ),
		'promo_a_title'  => __( 'Flash Deals', 'vela' ),
		'promo_a_url'    => '#deals',
		'promo_b_kicker' => __( 'Save 25%', 'vela' ),
		'promo_b_title'  => __( 'Daily Kits', 'vela' ),
		'promo_b_url'    => '#bundles',

		// Home sections.
		'home_categories_title'    => __( 'Shop by Category', 'vela' ),
		'home_categories_subtitle' => __( 'Browse departments or filter the catalog below', 'vela' ),
		'home_deals_title'         => __( 'Weekly Flash Deals', 'vela' ),
		'home_trending_title'      => __( 'Trending Products', 'vela' ),
		'home_trending_subtitle'   => __( 'Top-rated picks ready for same-day dispatch', 'vela' ),
		'home_reviews_title'       => __( 'Trusted by Everyday Buyers', 'vela' ),
		'home_faq_title'           => __( 'Frequently Asked Questions', 'vela' ),
		'home_faq_subtitle'        => __( 'Quick answers on shipping, returns, and warranty coverage', 'vela' ),

		'bundle_badge'   => __( 'Bundle & Save', 'vela' ),
		'bundle_title'   => __( 'Build your daily kit and save 25%', 'vela' ),
		'bundle_text'    => __( 'Combine any two or more essentials across departments for instant bundle pricing.', 'vela' ),
		'bundle_button'  => __( 'Explore Bundles', 'vela' ),
		'bundle_url'     => '',
		'bundle_image'   => 0,
		'member_badge'   => __( 'Members Exclusive', 'vela' ),
		'member_title'   => __( 'Extra 15% off your first order', 'vela' ),
		'member_text'    => __( 'Unlock early access to limited drops, priority dispatch, and extended 2-year coverage.', 'vela' ),
		'member_code'    => 'VELA15',
		'member_button'  => __( 'Redeem Now', 'vela' ),
		'member_url'     => '',

		'faq_1_q' => __( 'How fast do orders ship?', 'vela' ),
		'faq_1_a' => __( 'Orders placed before 2:00 PM ship the same business day. Express delivery arrives in 1–2 business days and is free on orders over {threshold}.', 'vela' ),
		'faq_2_q' => __( 'What is your 30-day return policy?', 'vela' ),
		'faq_2_a' => __( 'You can return or exchange any unused item within 30 days of delivery with a prepaid return label—no restocking fees.', 'vela' ),
		'faq_3_q' => __( 'Do bundle discounts apply automatically?', 'vela' ),
		'faq_3_a' => __( 'Yes. Add any two or more eligible products to your cart and the bundle discount is calculated automatically before checkout.', 'vela' ),
		'faq_4_q' => '',
		'faq_4_a' => '',

		// Auth screen.
		'auth_kicker'   => __( 'V E L A · S T O R E', 'vela' ),
		'auth_title'    => __( 'Curate, collect and shop', 'vela' ),
		'auth_accent'   => __( 'timeless everyday essentials', 'vela' ),
		'auth_text'     => __( 'Your unified member portal for fast checkout, live order tracking, and early access to seasonal releases.', 'vela' ),
	);

	return $defaults;
}

/**
 * Get a theme mod with its Vela default.
 *
 * @param string $key Mod key (without prefix).
 * @return mixed
 */
function vela_mod( $key ) {
	$defaults = vela_defaults();
	$default  = $defaults[ $key ] ?? '';
	return get_theme_mod( 'vela_' . $key, $default );
}

/**
 * Get a text mod with {threshold}, {year} and {site} placeholders resolved.
 *
 * @param string $key Mod key.
 * @return string
 */
function vela_text( $key ) {
	$value = (string) vela_mod( $key );
	if ( '' === $value ) {
		return '';
	}
	return strtr(
		$value,
		array(
			'{threshold}' => vela_free_shipping_threshold_label(),
			'{year}'      => wp_date( 'Y' ),
			'{site}'      => get_bloginfo( 'name' ),
		)
	);
}

/**
 * Free-shipping threshold as a number. The Vela Store Setup plugin is the
 * source of truth when active; the Customizer value is the fallback.
 *
 * @return float
 */
function vela_free_shipping_threshold() {
	$value = apply_filters( 'vela_free_shipping_threshold', null );
	if ( null === $value ) {
		$value = vela_mod( 'free_shipping_threshold' );
	}
	return max( 0, (float) $value );
}

/**
 * Threshold formatted as plain-text currency (no HTML).
 *
 * @return string
 */
function vela_free_shipping_threshold_label() {
	$amount = vela_free_shipping_threshold();
	if ( function_exists( 'wc_price' ) ) {
		$decimals = floor( $amount ) == $amount ? 0 : wc_get_price_decimals(); // phpcs:ignore Universal.Operators.StrictComparisons
		return html_entity_decode( wp_strip_all_tags( wc_price( $amount, array( 'decimals' => $decimals ) ) ), ENT_QUOTES, 'UTF-8' );
	}
	return '$' . number_format_i18n( $amount );
}
