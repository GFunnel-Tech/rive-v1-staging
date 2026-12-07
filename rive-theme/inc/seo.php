<?php
/**
 * Search and answer-engine basics: titles, meta descriptions, canonical, Open Graph, structured data,
 * and "noindex" while the staging switch is on.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function rive_home_seo() {
	return array(
		'title' => 'Dallas Video Production Company | RIVE Creative',
		'desc'  => 'Texas creative group making brand films, commercials and social video for Dallas–Fort Worth companies. See the work and book a strategy call.',
	);
}

function rive_seo_title() {
	if ( is_front_page() ) { $h = rive_home_seo(); return $h['title']; }
	if ( is_singular( 'rive_brand' ) ) {
		$t = rive_meta( get_queried_object_id(), 'seo_title' );
		return $t ? $t : 'Why ' . single_post_title( '', false ) . ' Wins Its Category | ' . rive_opt( 'business_name' );
	}
	if ( is_post_type_archive( 'rive_brand' ) ) { return 'Category Winners We Study | ' . rive_opt( 'business_name' ); }
	return '';
}

function rive_seo_desc() {
	if ( is_front_page() ) { $h = rive_home_seo(); return $h['desc']; }
	if ( is_singular( 'rive_brand' ) ) {
		$d = rive_meta( get_queried_object_id(), 'seo_desc' );
		if ( $d ) { return $d; }
		return 'Why ' . single_post_title( '', false ) . ' wins its category, as studied by RIVE Creative, a Dallas video production company. ' . single_post_title( '', false ) . ' is not a Rive client.';
	}
	if ( is_post_type_archive( 'rive_brand' ) ) {
		return 'The category winners RIVE Creative studies, and what each one teaches about brand film. These brands are not Rive clients.';
	}
	return '';
}

add_filter( 'pre_get_document_title', function ( $t ) {
	$s = rive_seo_title();
	return $s ? $s : $t;
} );

add_filter( 'wp_robots', function ( $r ) {
	if ( rive_opt( 'staging' ) ) {
		return array( 'noindex' => true, 'nofollow' => true );
	}
	$r['max-image-preview'] = 'large';
	return $r;
} );

add_filter( 'robots_txt', function ( $out ) {
	if ( rive_opt( 'staging' ) ) { return "User-agent: *\nDisallow: /\n"; }
	return $out;
}, 99 );

add_action( 'wp_head', function () {
	$desc  = rive_seo_desc();
	$title = rive_seo_title();
	$url   = is_front_page() ? home_url( '/' ) : ( is_post_type_archive( 'rive_brand' ) ? get_post_type_archive_link( 'rive_brand' ) : ( is_singular() ? get_permalink() : '' ) );
	if ( $desc ) { echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n"; }
	if ( $url && ! is_singular() ) { echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n"; }
	if ( $title ) {
		echo '<meta property="og:type" content="' . ( is_singular( 'rive_brand' ) ? 'article' : 'website' ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( rive_opt( 'business_name' ) ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}

	$org = array(
		'@type'      => 'LocalBusiness',
		'@id'        => home_url( '/#business' ),
		'name'       => rive_opt( 'business_name' ),
		'url'        => home_url( '/' ),
		'description'=> 'Video production company just south of Dallas, Texas, making brand films, commercials, social video and documentaries for Texas companies.',
		'areaServed' => array( array( '@type' => 'State', 'name' => 'Texas' ), array( '@type' => 'City', 'name' => 'Dallas' ) ),
		'founder'    => array( '@type' => 'Person', 'name' => 'Ryan Vanderburg' ),
		'sameAs'     => array( 'https://www.facebook.com/RIVEMediaGroup', 'https://www.instagram.com/rive_media' ),
	);
	if ( rive_opt( 'phone' ) ) { $org['telephone'] = rive_opt( 'phone' ); }
	$graph = array( $org );

	if ( is_front_page() ) {
		$faq = array();
		foreach ( rive_home_faq() as $q ) {
			if ( false !== strpos( $q[1], '[placeholder' ) ) { continue; } // only real answers go in structured data
			$faq[] = array( '@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => preg_replace( '/\s*\[[^\]]*\]/', '', $q[1] ) ) );
		}
		if ( $faq ) { $graph[] = array( '@type' => 'FAQPage', 'mainEntity' => $faq ); }
	}
	if ( is_singular( 'rive_brand' ) ) {
		$id      = get_queried_object_id();
		$graph[] = array(
			'@type'         => 'Article',
			'headline'      => rive_seo_title(),
			'description'   => $desc,
			'about'         => array( '@type' => 'Brand', 'name' => get_the_title( $id ) ),
			'author'        => array( '@id' => home_url( '/#business' ) ),
			'publisher'     => array( '@id' => home_url( '/#business' ) ),
			'datePublished' => get_the_date( 'c', $id ),
			'dateModified'  => get_the_modified_date( 'c', $id ),
			'mainEntityOfPage' => get_permalink( $id ),
		);
		$graph[] = array(
			'@type' => 'BreadcrumbList',
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Category winners', 'item' => get_post_type_archive_link( 'rive_brand' ) ),
				array( '@type' => 'ListItem', 'position' => 3, 'name' => get_the_title( $id ), 'item' => get_permalink( $id ) ),
			),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}, 5 );

/** No author archives or user sitemaps (they leak user names). */
add_filter( 'wp_sitemaps_add_provider', function ( $p, $name ) { return 'users' === $name ? false : $p; }, 10, 2 );
