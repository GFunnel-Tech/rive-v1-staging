<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( rive_opt( 'staging' ) ? 'has-staging-bar' : '' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<?php if ( rive_opt( 'staging' ) ) : ?>
<div class="staging-bar" role="note">Staging preview, V1. Neutral stand-in look; yellow marks are open items. Not public.</div>
<?php endif; ?>
<header class="site-header" id="site-header">
	<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( rive_opt( 'business_name' ) ); ?>, home"><?php echo esc_html( rive_opt( 'main_name' ) ); ?></a>
	<nav aria-label="Main">
		<?php
		wp_nav_menu( array( 'theme_location' => 'main', 'container' => false, 'fallback_cb' => 'rive_menu_fallback', 'depth' => 1 ) );
		?>
	</nav>
	<?php if ( rive_opt( 'phone' ) ) : ?>
		<a class="tel" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', rive_opt( 'phone' ) ) ); ?>"><?php echo esc_html( rive_opt( 'phone' ) ); ?></a>
	<?php endif; ?>
	<a class="cta" href="<?php echo esc_url( rive_cta_url() ); ?>">Book a strategy call</a>
</header>
