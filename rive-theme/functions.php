<?php
/**
 * Rive theme: setup, assets and includes.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'RIVE_VER', '1.0.0' );
define( 'RIVE_DIR', get_template_directory() );
define( 'RIVE_URI', get_template_directory_uri() );

require RIVE_DIR . '/inc/settings.php';
require RIVE_DIR . '/inc/brands.php';
require RIVE_DIR . '/inc/home.php';
require RIVE_DIR . '/inc/seo.php';
require RIVE_DIR . '/inc/security.php';
require RIVE_DIR . '/inc/form.php';
require RIVE_DIR . '/inc/seed.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	register_nav_menus( array( 'main' => 'Main menu' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'rive', get_stylesheet_uri(), array(), RIVE_VER );
	wp_enqueue_script( 'rive-site', RIVE_URI . '/assets/site.js', array(), RIVE_VER, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_register_script( 'rive-layout', RIVE_URI . '/assets/layout.js', array(), RIVE_VER, array( 'strategy' => 'defer', 'in_footer' => true ) );
	if ( is_front_page() ) {
		wp_enqueue_script( 'rive-opening', RIVE_URI . '/assets/opening.js', array( 'rive-layout' ), RIVE_VER, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
	if ( is_singular( 'rive_brand' ) ) {
		wp_enqueue_script( 'rive-brand', RIVE_URI . '/assets/brand.js', array( 'rive-layout' ), RIVE_VER, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
	// No block library CSS on the front end: the theme has its own styles. Keeps the page light.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}, 20 );

/** Mark the page as having JavaScript before anything paints, so the opening does not flash. */
add_action( 'wp_head', function () {
	echo "<script>document.documentElement.className=document.documentElement.className.replace('no-js','js');</script>\n";
}, 1 );

/** Main menu fallback, used until someone builds a menu in Appearance > Menus. */
function rive_menu_fallback() {
	$home  = home_url( '/' );
	$items = array(
		array( 'Work', $home . '#work' ),
		array( 'Services', $home . '#services' ),
		array( 'Category winners', get_post_type_archive_link( 'rive_brand' ) ),
		array( 'About', $home . '#team' ),
		array( 'FAQ', $home . '#faq' ),
	);
	echo '<ul>';
	foreach ( $items as $i ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $i[1] ), esc_html( $i[0] ) );
	}
	echo '</ul>';
}

/** Where every "Book a strategy call" button goes: the booking calendar once set, else the form on the home page. */
function rive_cta_url() {
	$u = rive_opt( 'cta_url' );
	return $u ? $u : home_url( '/#contact' );
}

/**
 * Prints copy, turning [placeholder: ...] and [confirm: ...] marks into highlighted spans,
 * so open items are easy to spot on staging. Text is escaped first.
 */
function rive_copy( $text ) {
	$t = esc_html( $text );
	$t = preg_replace( '/\[(placeholder|to confirm|confirm|in progress)([^\]]*)\]/i', '<span class="ph">[$1$2]</span>', $t );
	return $t;
}
function rive_e( $text ) { echo rive_copy( $text ); } // phpcs:ignore
