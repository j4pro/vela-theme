<?php
/**
 * Template helpers.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

/**
 * URL of the SVG icon sprite (cached by the browser across pages).
 *
 * @return string
 */
function vela_sprite_url() {
	return VELA_URI . '/assets/icons/sprite.svg?ver=' . rawurlencode( vela_asset_ver( 'assets/icons/sprite.svg' ) );
}

/**
 * Return an inline SVG icon referencing the sprite.
 *
 * @param string $name  Material Symbols name (append -fill for filled variants).
 * @param int    $size  Pixel size.
 * @param string $class Extra classes.
 * @param string $label Accessible label; empty = decorative.
 * @return string
 */
function vela_get_icon( $name, $size = 20, $class = '', $label = '' ) {
	$a11y = $label
		? sprintf( 'role="img" aria-label="%s"', esc_attr( $label ) )
		: 'aria-hidden="true" focusable="false"';
	return sprintf(
		'<svg class="v-icon %1$s" width="%2$d" height="%2$d" %3$s><use href="%4$s#i-%5$s"></use></svg>',
		esc_attr( $class ),
		(int) $size,
		$a11y,
		esc_url( vela_sprite_url() ),
		esc_attr( $name )
	);
}

/**
 * Echo an icon.
 *
 * @param string $name  Icon.
 * @param int    $size  Size.
 * @param string $class Classes.
 * @param string $label Label.
 */
function vela_icon( $name, $size = 20, $class = '', $label = '' ) {
	echo vela_get_icon( $name, $size, $class, $label ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * The geometric Vela brand mark.
 *
 * @param int $size Pixel size.
 */
function vela_brand_mark( $size = 36 ) {
	static $n = 0;
	$n++;
	$g1 = 'velaLogoGrad' . $n;
	$g2 = 'velaSailGrad' . $n;
	?>
	<svg width="<?php echo (int) $size; ?>" height="<?php echo (int) $size; ?>" viewBox="0 0 40 40" fill="none" aria-hidden="true" focusable="false" class="shrink-0">
		<defs>
			<linearGradient id="<?php echo esc_attr( $g1 ); ?>" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#0037B0"/><stop offset=".55" stop-color="#436CF5"/><stop offset="1" stop-color="#FD651E"/></linearGradient>
			<linearGradient id="<?php echo esc_attr( $g2 ); ?>" x1="10" y1="8" x2="30" y2="32" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#FFF"/><stop offset="1" stop-color="#CAD3FF"/></linearGradient>
		</defs>
		<rect width="40" height="40" rx="10" fill="url(#<?php echo esc_attr( $g1 ); ?>)"/>
		<path d="M11 11L20 29L29 11H23.8L20 19.2L16.2 11H11Z" fill="url(#<?php echo esc_attr( $g2 ); ?>)"/>
		<circle cx="20" cy="11" r="2.2" fill="#FD651E"/>
	</svg>
	<?php
}

/**
 * Site logo: custom logo when set, otherwise the Vela mark + site name.
 *
 * @param bool $show_tagline Show the small tagline under the name.
 */
function vela_logo( $show_tagline = true ) {
	$home = esc_url( home_url( '/' ) );
	$name = get_bloginfo( 'name' );
	echo '<a href="' . $home . '" class="flex items-center gap-3 shrink-0 rounded v-focus" rel="home">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	if ( has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		echo wp_get_attachment_image(
			$logo_id,
			'full',
			false,
			array(
				'class'   => 'h-9 w-auto',
				'alt'     => $name,
				'loading' => 'eager',
			)
		);
	} else {
		vela_brand_mark( 36 );
	}
	echo '<span class="flex flex-col leading-none">';
	echo '<span class="font-display text-title-lg text-light-on-surface tracking-tight uppercase">' . esc_html( $name ) . '</span>';
	$tagline = vela_mod( 'brand_tagline' );
	if ( $show_tagline && $tagline ) {
		echo '<span class="font-label text-label-sm text-light-primary-container tracking-wider uppercase mt-0.5">' . esc_html( $tagline ) . '</span>';
	}
	echo '</span></a>';
}

/**
 * Star rating row with accessible text.
 *
 * @param float $rating 0–5.
 * @param int   $size   Icon size.
 * @return string
 */
function vela_get_stars( $rating, $size = 16 ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$full   = (int) round( $rating );
	$out    = '<span class="inline-flex items-center gap-0.5 text-secondary-bright" role="img" aria-label="' . esc_attr( sprintf( /* translators: %s rating */ __( 'Rated %s out of 5', 'vela' ), number_format_i18n( $rating, 1 ) ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= vela_get_icon( $i <= $full ? 'star-fill' : 'star', $size, $i <= $full ? '' : 'text-light-outline-variant' );
	}
	return $out . '</span>';
}

/**
 * Container classes used everywhere for the 1280px fixed grid.
 *
 * @return string
 */
function vela_container() {
	return 'max-w-[1280px] mx-auto px-4 sm:px-page-margin';
}

/**
 * Pagination for blog/search archives.
 */
function vela_pagination() {
	$links = paginate_links(
		array(
			'type'      => 'array',
			'prev_text' => vela_get_icon( 'chevron_left', 18 ) . '<span class="sr-only">' . esc_html__( 'Previous page', 'vela' ) . '</span>',
			'next_text' => '<span class="sr-only">' . esc_html__( 'Next page', 'vela' ) . '</span>' . vela_get_icon( 'chevron_right', 18 ),
		)
	);
	if ( ! $links ) {
		return;
	}
	echo '<nav class="v-pagination" aria-label="' . esc_attr__( 'Pagination', 'vela' ) . '"><ul>';
	foreach ( $links as $link ) {
		echo '<li>' . wp_kses_post( $link ) . '</li>';
	}
	echo '</ul></nav>';
}

/**
 * Section heading block used by home + catalog sections.
 *
 * @param string $id       Heading id.
 * @param string $title    Title.
 * @param string $subtitle Subtitle.
 * @param string $tag      Heading tag.
 */
function vela_section_heading( $id, $title, $subtitle = '', $tag = 'h2' ) {
	$tag = in_array( $tag, array( 'h1', 'h2', 'h3' ), true ) ? $tag : 'h2';
	echo '<div class="flex flex-col gap-1">';
	printf( '<%1$s id="%2$s" class="font-headline text-headline-md text-light-on-surface">%3$s</%1$s>', $tag, esc_attr( $id ), esc_html( $title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	if ( $subtitle ) {
		echo '<p class="font-body text-body-md text-light-on-surface-variant">' . esc_html( $subtitle ) . '</p>';
	}
	echo '</div>';
}

/**
 * Initials for an avatar fallback.
 *
 * @param string $name Display name.
 * @return string
 */
function vela_initials( $name ) {
	$parts    = preg_split( '/\s+/', trim( (string) $name ) );
	$initials = '';
	foreach ( array_slice( $parts, 0, 2 ) as $part ) {
		$initials .= function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $part, 0, 1 ) ) : strtoupper( substr( $part, 0, 1 ) );
	}
	return $initials ? $initials : '?';
}

/**
 * Is a Vela Store Setup feature available?
 *
 * @param string $feature wishlist|newsletter.
 * @return bool
 */
function vela_has_feature( $feature ) {
	switch ( $feature ) {
		case 'wishlist':
			return function_exists( 'vela_wishlist_enabled' ) && vela_wishlist_enabled();
		case 'newsletter':
			return function_exists( 'vela_newsletter_enabled' ) && vela_newsletter_enabled();
	}
	return false;
}
