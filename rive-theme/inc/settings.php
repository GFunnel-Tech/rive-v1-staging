<?php
/**
 * Theme settings (Appearance > Customize). Every timing of the opening is a setting here, in one place,
 * never a hard-coded value (client rule). Defaults are spec v9 (v8 timing), "Rive brand lens - design spec.md".
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function rive_defaults() {
	return array(
		// Opening: general
		'opening_polish'     => 'full',   // full = come-out, rush, dive. simple = brands appear in place, no dive (the cut-first version).
		'opening_once'       => 1,        // play once per visit; later visits show the finished screen
		'auto_dive'          => 1,        // dive into RIVE when the screen is full
		'main_grow'          => 200,      // ms, RIVE comes out
		'auto_hold'          => 300,      // ms, full screen holds before the dive
		'dive_desktop'       => 450,      // ms
		'dive_phone'         => 350,      // ms
		'depth_blur'         => 8,        // px, blur when a brand is far away (set 0 if a mid-range phone drops frames)
		'simple_stagger'     => 40,       // ms between brands in the simple version
		// Opening: desktop
		'd_count'            => 20,
		'd_start'            => 100,
		'd_readable'         => 4,
		'd_rg'               => 120,      // readable: grow
		'd_rh'               => 300,      // readable: hold
		'd_rf'               => 100,      // readable: fly
		'd_h0'               => 120,      // rush: first hold
		'd_hK'               => 0.75,     // rush: hold shrinks to this share per brand
		'd_hMin'             => 40,       // rush: hold floor
		'd_g0'               => 90,       // rush: first grow and fly
		'd_gK'               => 0.85,     // rush: grow and fly shrink to this share per brand
		'd_gMin'             => 55,       // rush: grow and fly floor
		// Opening: phone
		'p_count'            => 13,
		'p_start'            => 100,
		'p_readable'         => 3,
		'p_rg'               => 110,
		'p_rh'               => 300,
		'p_rf'               => 90,
		'p_h0'               => 100,
		'p_hK'               => 0.75,
		'p_hMin'             => 35,
		'p_g0'               => 90,
		'p_gK'               => 0.85,
		'p_gMin'             => 50,
		// Words
		'main_name'          => 'RIVE',
		'rive_line'          => 'Texas-based creative group helping great companies win their category with striking visuals and compelling narratives',
		'disclose_top'       => 'Studied by Rive. {brand} is not a Rive client.',
		'disclose_brandfoot' => 'Brands shown here are brands Rive studies. They are not Rive clients and are not affiliated with Rive.',
		'disclose_footer'    => 'Brands named on this site are category winners Rive studies. They are not Rive clients, partners or affiliates, and they do not endorse Rive. Brand names and trademarks belong to their owners.',
		'brand_intro'        => "The brands everyone remembers didn't get there by accident. They told one story, the same way, for years. We study how they did it, then apply it to your brand at your scale.",
		'business_name'      => 'RIVE Creative',
		'address'            => '[placeholder: Q5 street address or town, TX, ZIP]',
		'phone'              => '',
		'email'              => '',
		'cta_url'            => '',       // booking calendar address once question 11 is settled
		'form_to'            => '',       // where form leads go; empty = the site admin email
		'staging'            => 1,        // staging: noindex everywhere and a yellow bar. Turn off at launch.
	);
}

function rive_opt( $key ) {
	$d = rive_defaults();
	$v = get_theme_mod( 'rive_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
	return $v;
}

/** The opening's settings as sent to the browser. */
function rive_opening_config() {
	$keys = array( 'd_start', 'd_readable', 'd_rg', 'd_rh', 'd_rf', 'd_h0', 'd_hK', 'd_hMin', 'd_g0', 'd_gK', 'd_gMin' );
	$wide = array(); $phone = array();
	foreach ( $keys as $k ) {
		$n = substr( $k, 2 );
		$wide[ $n ]  = (float) rive_opt( $k );
		$phone[ $n ] = (float) rive_opt( 'p_' . $n );
	}
	return array(
		'polish'      => rive_opt( 'opening_polish' ) === 'simple' ? 'simple' : 'full',
		'once'        => (bool) rive_opt( 'opening_once' ),
		'autoDive'    => (bool) rive_opt( 'auto_dive' ),
		'count'       => array( 'wide' => (int) rive_opt( 'd_count' ), 'phone' => (int) rive_opt( 'p_count' ) ),
		'wide'        => $wide,
		'phone'       => $phone,
		'mainGrow'    => (int) rive_opt( 'main_grow' ),
		'autoHold'    => (int) rive_opt( 'auto_hold' ),
		'dive'        => (int) rive_opt( 'dive_desktop' ),
		'divePhone'   => (int) rive_opt( 'dive_phone' ),
		'depth'       => (float) rive_opt( 'depth_blur' ),
		'stagger'     => (int) rive_opt( 'simple_stagger' ),
	);
}

add_action( 'customize_register', function ( $wp ) {
	$d = rive_defaults();
	$wp->add_panel( 'rive', array( 'title' => 'Rive', 'priority' => 20 ) );
	$sections = array(
		'rive_open'  => 'Opening: general',
		'rive_wide'  => 'Opening: desktop timings (ms)',
		'rive_phone' => 'Opening: phone timings (ms)',
		'rive_words' => 'Words and disclosure',
		'rive_biz'   => 'Business details and launch',
	);
	foreach ( $sections as $id => $title ) {
		$wp->add_section( $id, array( 'title' => $title, 'panel' => 'rive' ) );
	}
	$labels = array(
		'opening_polish' => array( 'rive_open', 'select', 'Opening version', array( 'full' => 'Full (come out, rush, dive)', 'simple' => 'Simple (brands appear in place)' ) ),
		'opening_once'   => array( 'rive_open', 'checkbox', 'Play once per visit' ),
		'auto_dive'      => array( 'rive_open', 'checkbox', 'Dive into RIVE at the end' ),
		'main_grow'      => array( 'rive_open', 'number', 'RIVE comes out (ms)' ),
		'auto_hold'      => array( 'rive_open', 'number', 'Full screen hold before the dive (ms)' ),
		'dive_desktop'   => array( 'rive_open', 'number', 'Dive, desktop (ms)' ),
		'dive_phone'     => array( 'rive_open', 'number', 'Dive, phone (ms)' ),
		'depth_blur'     => array( 'rive_open', 'number', 'Far-away blur (px, 0 = off)' ),
		'simple_stagger' => array( 'rive_open', 'number', 'Simple version: gap between brands (ms)' ),
		'rive_line'      => array( 'rive_words', 'textarea', "Line under RIVE (the home page H1)" ),
		'main_name'      => array( 'rive_words', 'text', 'Main brand in the centre' ),
		'disclose_top'   => array( 'rive_words', 'text', 'Brand page, under the name ({brand} = the brand)' ),
		'disclose_brandfoot' => array( 'rive_words', 'textarea', 'Brand page, last line' ),
		'disclose_footer'    => array( 'rive_words', 'textarea', 'Footer of every page' ),
		'brand_intro'    => array( 'rive_words', 'textarea', 'Brand pages: "Why brands like this win"' ),
		'business_name'  => array( 'rive_biz', 'text', 'Business name' ),
		'address'        => array( 'rive_biz', 'text', 'Address' ),
		'phone'          => array( 'rive_biz', 'text', 'Phone' ),
		'email'          => array( 'rive_biz', 'text', 'Public email' ),
		'cta_url'        => array( 'rive_biz', 'url', '"Book a strategy call" goes to (booking calendar; empty = the form)' ),
		'form_to'        => array( 'rive_biz', 'text', 'Send form leads to (email; empty = site admin)' ),
		'staging'        => array( 'rive_biz', 'checkbox', 'Staging: hide from search engines and show the staging bar' ),
	);
	$tl = array( 'count' => 'Brands on screen', 'start' => 'First brand starts', 'readable' => 'Readable brands', 'rg' => 'Readable: grow', 'rh' => 'Readable: hold', 'rf' => 'Readable: fly', 'h0' => 'Rush: first hold', 'hK' => 'Rush: hold shrink factor (0.75 = 25% less each)', 'hMin' => 'Rush: hold floor', 'g0' => 'Rush: first grow and fly', 'gK' => 'Rush: grow and fly shrink factor', 'gMin' => 'Rush: grow and fly floor' );
	foreach ( $tl as $k => $lab ) {
		$labels[ 'd_' . $k ] = array( 'rive_wide', 'number', $lab );
		$labels[ 'p_' . $k ] = array( 'rive_phone', 'number', $lab );
	}
	foreach ( $labels as $key => $l ) {
		$type = $l[1];
		$san  = 'sanitize_text_field';
		if ( 'number' === $type ) { $san = function ( $v ) { return is_numeric( $v ) ? 0 + $v : 0; }; }
		if ( 'checkbox' === $type ) { $san = function ( $v ) { return $v ? 1 : 0; }; }
		if ( 'textarea' === $type ) { $san = 'sanitize_textarea_field'; }
		if ( 'url' === $type ) { $san = 'esc_url_raw'; }
		$wp->add_setting( 'rive_' . $key, array( 'default' => $d[ $key ], 'sanitize_callback' => $san ) );
		$args = array( 'section' => $l[0], 'label' => $l[2], 'type' => $type );
		if ( 'number' === $type ) { $args['input_attrs'] = array( 'step' => 'any', 'min' => 0 ); }
		if ( isset( $l[3] ) ) { $args['choices'] = $l[3]; }
		$wp->add_control( 'rive_' . $key, $args );
	}
} );
