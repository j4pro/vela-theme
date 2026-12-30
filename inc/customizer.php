<?php
/**
 * Customizer: every storefront string and image is editable under "Vela Storefront".
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp_customize ) {
		$wp_customize->add_panel(
			'vela',
			array(
				'title'    => __( 'Vela Storefront', 'vela' ),
				'priority' => 30,
			)
		);

		$sections = array(
			'vela_announce' => array(
				'title'  => __( 'Announcement bar', 'vela' ),
				'fields' => array(
					'announce_enabled'   => array( 'checkbox', __( 'Show announcement bar', 'vela' ) ),
					'announce_label'     => array( 'text', __( 'Label', 'vela' ) ),
					'announce_highlight' => array( 'text', __( 'Highlight', 'vela' ) ),
					'announce_extra'     => array( 'text', __( 'Extra message ({threshold} = free shipping amount)', 'vela' ) ),
					'announce_code'      => array( 'text', __( 'Promo code', 'vela' ) ),
					'announce_link_text' => array( 'text', __( 'Link text', 'vela' ) ),
					'announce_link_url'  => array( 'url', __( 'Link URL', 'vela' ) ),
				),
			),
			'vela_brand'    => array(
				'title'  => __( 'Brand & footer', 'vela' ),
				'fields' => array(
					'brand_tagline'    => array( 'text', __( 'Logo tagline', 'vela' ) ),
					'footer_about'     => array( 'textarea', __( 'Footer description', 'vela' ) ),
					'footer_copyright' => array( 'text', __( 'Copyright ({year}, {site})', 'vela' ) ),
				),
			),
			'vela_promises' => array(
				'title'  => __( 'Store promises', 'vela' ),
				'fields' => array(
					'free_shipping_threshold' => array( 'number', __( 'Free shipping threshold (used when Vela Store Setup is not active)', 'vela' ) ),
					'trust_1_title'     => array( 'text', __( 'Promise 1 title', 'vela' ) ),
					'trust_1_text'      => array( 'text', __( 'Promise 1 text', 'vela' ) ),
					'trust_2_title'     => array( 'text', __( 'Promise 2 title', 'vela' ) ),
					'trust_2_text'      => array( 'text', __( 'Promise 2 text', 'vela' ) ),
					'trust_3_title'     => array( 'text', __( 'Promise 3 title', 'vela' ) ),
					'trust_3_text'      => array( 'text', __( 'Promise 3 text', 'vela' ) ),
					'trust_4_title'     => array( 'text', __( 'Promise 4 title', 'vela' ) ),
					'trust_4_text'      => array( 'text', __( 'Promise 4 text', 'vela' ) ),
					'pdp_guarantee_1'   => array( 'text', __( 'Product page guarantee 1', 'vela' ) ),
					'pdp_guarantee_2'   => array( 'text', __( 'Product page guarantee 2', 'vela' ) ),
					'pdp_shipping_text' => array( 'textarea', __( 'Shipping & warranty tab', 'vela' ) ),
				),
			),
			'vela_hero'     => array(
				'title'  => __( 'Home: hero slider', 'vela' ),
				'fields' => array(),
			),
			'vela_home'     => array(
				'title'  => __( 'Home: sections', 'vela' ),
				'fields' => array(
					'promo_a_kicker' => array( 'text', __( 'Quick card A kicker', 'vela' ) ),
					'promo_a_title'  => array( 'text', __( 'Quick card A title', 'vela' ) ),
					'promo_a_url'    => array( 'url', __( 'Quick card A link', 'vela' ) ),
					'promo_b_kicker' => array( 'text', __( 'Quick card B kicker', 'vela' ) ),
					'promo_b_title'  => array( 'text', __( 'Quick card B title', 'vela' ) ),
					'promo_b_url'    => array( 'url', __( 'Quick card B link', 'vela' ) ),
					'home_categories_title'    => array( 'text', __( 'Categories title', 'vela' ) ),
					'home_categories_subtitle' => array( 'text', __( 'Categories subtitle', 'vela' ) ),
					'home_deals_title'         => array( 'text', __( 'Deals title', 'vela' ) ),
					'home_trending_title'      => array( 'text', __( 'Trending title', 'vela' ) ),
					'home_trending_subtitle'   => array( 'text', __( 'Trending subtitle', 'vela' ) ),
					'bundle_badge'   => array( 'text', __( 'Bundle banner badge', 'vela' ) ),
					'bundle_title'   => array( 'text', __( 'Bundle banner title', 'vela' ) ),
					'bundle_text'    => array( 'textarea', __( 'Bundle banner text', 'vela' ) ),
					'bundle_button'  => array( 'text', __( 'Bundle banner button', 'vela' ) ),
					'bundle_url'     => array( 'url', __( 'Bundle banner link (blank = shop)', 'vela' ) ),
					'bundle_image'   => array( 'image', __( 'Bundle banner image', 'vela' ) ),
					'member_badge'   => array( 'text', __( 'Member banner badge', 'vela' ) ),
					'member_title'   => array( 'text', __( 'Member banner title', 'vela' ) ),
					'member_text'    => array( 'textarea', __( 'Member banner text', 'vela' ) ),
					'member_code'    => array( 'text', __( 'Member promo code', 'vela' ) ),
					'member_button'  => array( 'text', __( 'Member banner button', 'vela' ) ),
					'member_url'     => array( 'url', __( 'Member banner link (blank = sign up)', 'vela' ) ),
					'home_reviews_title' => array( 'text', __( 'Reviews title', 'vela' ) ),
				),
			),
			'vela_faq'      => array(
				'title'  => __( 'Home: FAQ', 'vela' ),
				'fields' => array(
					'home_faq_title'    => array( 'text', __( 'FAQ title', 'vela' ) ),
					'home_faq_subtitle' => array( 'text', __( 'FAQ subtitle', 'vela' ) ),
				),
			),
			'vela_auth'     => array(
				'title'  => __( 'Sign-in screen', 'vela' ),
				'fields' => array(
					'auth_kicker' => array( 'text', __( 'Kicker', 'vela' ) ),
					'auth_title'  => array( 'text', __( 'Headline', 'vela' ) ),
					'auth_accent' => array( 'text', __( 'Headline accent', 'vela' ) ),
					'auth_text'   => array( 'textarea', __( 'Supporting text', 'vela' ) ),
				),
			),
		);

		for ( $i = 1; $i <= 3; $i++ ) {
			/* translators: %d slide number */
			$p = sprintf( __( 'Slide %d', 'vela' ), $i );
			$sections['vela_hero']['fields'][ "hero_{$i}_badge" ]  = array( 'text', $p . ' — ' . __( 'badge', 'vela' ) );
			$sections['vela_hero']['fields'][ "hero_{$i}_title" ]  = array( 'text', $p . ' — ' . __( 'title', 'vela' ) );
			$sections['vela_hero']['fields'][ "hero_{$i}_text" ]   = array( 'textarea', $p . ' — ' . __( 'text', 'vela' ) );
			$sections['vela_hero']['fields'][ "hero_{$i}_button" ] = array( 'text', $p . ' — ' . __( 'button label', 'vela' ) );
			$sections['vela_hero']['fields'][ "hero_{$i}_url" ]    = array( 'url', $p . ' — ' . __( 'button link', 'vela' ) );
			$sections['vela_hero']['fields'][ "hero_{$i}_image" ]  = array( 'image', $p . ' — ' . __( 'image', 'vela' ) );
		}
		for ( $i = 1; $i <= 4; $i++ ) {
			/* translators: %d question number */
			$sections['vela_faq']['fields'][ "faq_{$i}_q" ] = array( 'text', sprintf( __( 'Question %d', 'vela' ), $i ) );
			/* translators: %d answer number */
			$sections['vela_faq']['fields'][ "faq_{$i}_a" ] = array( 'textarea', sprintf( __( 'Answer %d', 'vela' ), $i ) );
		}

		$defaults = vela_defaults();
		foreach ( $sections as $section_id => $section ) {
			$wp_customize->add_section(
				$section_id,
				array(
					'title' => $section['title'],
					'panel' => 'vela',
				)
			);
			foreach ( $section['fields'] as $key => $field ) {
				list( $type, $label ) = $field;
				$setting              = 'vela_' . $key;
				$sanitize             = array(
					'checkbox' => 'wp_validate_boolean',
					'url'      => 'vela_sanitize_link',
					'number'   => 'vela_sanitize_number',
					'image'    => 'absint',
					'textarea' => 'sanitize_textarea_field',
				)[ $type ] ?? 'sanitize_text_field';

				$wp_customize->add_setting(
					$setting,
					array(
						'default'           => $defaults[ $key ] ?? '',
						'sanitize_callback' => $sanitize,
						'transport'         => 'refresh',
					)
				);
				if ( 'image' === $type ) {
					$wp_customize->add_control(
						new WP_Customize_Media_Control(
							$wp_customize,
							$setting,
							array(
								'label'     => $label,
								'section'   => $section_id,
								'mime_type' => 'image',
							)
						)
					);
				} else {
					$wp_customize->add_control(
						$setting,
						array(
							'label'   => $label,
							'section' => $section_id,
							'type'    => 'url' === $type ? 'text' : $type,
						)
					);
				}
			}
		}
	}
);

/**
 * Allow absolute URLs, root-relative paths and #anchors.
 *
 * @param string $value Raw.
 * @return string
 */
function vela_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( str_starts_with( $value, '#' ) ) {
		return '#' . sanitize_title( substr( $value, 1 ) );
	}
	return esc_url_raw( $value );
}

/**
 * Non-negative number.
 *
 * @param mixed $value Raw.
 * @return float
 */
function vela_sanitize_number( $value ) {
	return max( 0, (float) $value );
}

/**
 * Resolve a stored link: "#anchor" → home page anchor when not on the home page.
 *
 * @param string $value    Stored link.
 * @param string $fallback Fallback URL.
 * @return string
 */
function vela_link( $value, $fallback = '' ) {
	$value = (string) $value;
	if ( '' === $value ) {
		return $fallback ? $fallback : home_url( '/' );
	}
	if ( str_starts_with( $value, '#' ) && ! is_front_page() ) {
		return home_url( '/' . $value );
	}
	return $value;
}
