<?php
/**
 * First-run content: the V1 brands. Runs once when the theme is switched on, and only if there are no brands yet,
 * so it never overwrites edits. Copy: "Rive website - V1 copy.md", section 1a (Hyperion, 4 Dec 2026).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function rive_seed_brands() {
	$nike_essay = file_get_contents( RIVE_DIR . '/seed/nike-essay.html' ); // phpcs:ignore
	$pending    = '<!-- wp:paragraph --><p>[in progress] The essay for this brand (600 to 900 words) is written by Hyperion once Ryan names the brand.</p><!-- /wp:paragraph -->';
	$brands     = array(
		array(
			'title' => 'Nike', 'slug' => 'nike', 'content' => $nike_essay,
			'meta'  => array(
				'category' => 'Sportswear', 'page_type' => 'full', 'shape' => 'w', 'type_style' => 'wide',
				'lesson'   => 'Nike sells the person you want to become, and the shoe comes with it.',
				'reason1_t' => 'It sells the athlete, not the shoe.',
				'reason1'  => "Nike's best-known films barely show the product. They show someone pushing past what they thought they could do, so the viewer sees themselves in it.",
				'reason2_t' => 'One promise, kept for decades.',
				'reason2'  => 'The Swoosh since 1971, "Just Do It" since 1988, and a mission built on one line from its cofounder: "If you have a body, you are an athlete." Every campaign adds weight to the same idea.',
				'reason3_t' => 'It is willing to be disliked.',
				'reason3'  => 'Nike picks the people it is talking to and speaks to them plainly, even when others walk away. A message that tries to please everyone gets remembered by no one.',
				'work_note' => '[placeholder: Q6 images Rive may use, credited and linked to the original. Empty until cleared.]',
				'how'      => 'We make the customer the hero of your film, find the one line you can keep for years, and write for the people you want, not for everyone. [confirm: Ryan]',
				'seo_title' => 'Why Nike Wins Its Category | RIVE Creative',
				'seo_desc' => 'Why Nike wins sportswear, as studied by a Dallas video production company: sell the athlete, keep one promise for decades, and be willing to be disliked.',
			),
		),
		array(
			'title' => "Ryan's pick 2", 'slug' => 'pick-2', 'content' => $pending,
			'meta'  => array( 'category' => '[placeholder: Q6 category]', 'page_type' => 'full', 'standin' => '1', 'in_progress' => '1', 'shape' => 'm', 'type_style' => 'serif',
				'lesson' => '[placeholder: Q6 one line, what this brand does that others copy]', 'reason1_t' => '[in progress]', 'reason2_t' => '[in progress]', 'reason3_t' => '[in progress]',
				'work_note' => '[placeholder: Q6 images Rive may use, credited and linked to the original. Empty until cleared.]', 'how' => '[placeholder: Q6 one line]' ),
		),
		array(
			'title' => "Ryan's pick 3", 'slug' => 'pick-3', 'content' => $pending,
			'meta'  => array( 'category' => '[placeholder: Q6 category]', 'page_type' => 'full', 'standin' => '1', 'in_progress' => '1', 'shape' => 'w', 'type_style' => 'sans',
				'lesson' => '[placeholder: Q6 one line, what this brand does that others copy]', 'reason1_t' => '[in progress]', 'reason2_t' => '[in progress]', 'reason3_t' => '[in progress]',
				'work_note' => '[placeholder: Q6 images Rive may use, credited and linked to the original. Empty until cleared.]', 'how' => '[placeholder: Q6 one line]' ),
		),
	);
	// Stand-in names (the design sample's invented brands) until Ryan sends his ranked list of 20.
	$standins = array(
		array( 'vela', 'Electric bikes', 's', 'low' ), array( 'MONOLITH', 'Smartphones', 'w', 'slab' ), array( 'Oak & Iron', 'Furniture', 'w', 'serif' ),
		array( 'fennel', 'Meal kits', 'm', 'mono' ), array( 'ORBIT', 'Airlines', 's', 'sans' ), array( 'Arcadia', 'Theme parks', 'm', 'serif' ),
		array( 'LUMEN', 'Lighting', 'm', 'wide' ), array( 'Saffron', 'Coffee shops', 'm', 'serif' ), array( 'PARAGON', 'Watches', 'w', 'slab' ),
		array( 'Tidewell', 'Swimwear', 'm', 'low' ), array( 'quill', 'Notebooks', 's', 'mono' ), array( 'Cedar Row', 'Bourbon', 'w', 'serif' ),
		array( 'Ironside', 'Pickup trucks', 'w', 'sans' ), array( 'BEACON', 'Insurance', 'm', 'wide' ), array( 'Marlowe', 'Fashion', 'm', 'serif' ),
		array( 'juniper', 'Skincare', 'm', 'low' ), array( 'WILDROOT', 'Energy drinks', 'w', 'slab' ),
	);
	foreach ( $standins as $s ) {
		$brands[] = array( 'title' => $s[0], 'slug' => sanitize_title( $s[0] ), 'content' => '',
			'meta' => array( 'category' => $s[1], 'page_type' => 'short', 'standin' => '1', 'shape' => $s[2], 'type_style' => $s[3],
				'lesson' => '[placeholder: Q6 one line, what this brand does that others copy]', 'how' => '[placeholder: Q6 one line]' ) );
	}
	$order = 1;
	foreach ( $brands as $b ) {
		$id = wp_insert_post( array( 'post_type' => 'rive_brand', 'post_status' => 'publish', 'post_title' => $b['title'], 'post_name' => $b['slug'], 'post_content' => $b['content'], 'menu_order' => $order++ ) );
		if ( $id && ! is_wp_error( $id ) ) {
			foreach ( $b['meta'] as $k => $v ) { update_post_meta( $id, '_rive_' . $k, $v ); }
		}
	}
}

function rive_maybe_seed() {
	if ( get_option( 'rive_seeded' ) ) { return; }
	$have = get_posts( array( 'post_type' => 'rive_brand', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( ! $have ) { rive_seed_brands(); }
	update_option( 'rive_seeded', 1 );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', function () {
	// The post type is registered on init; make sure it exists before seeding.
	if ( ! post_type_exists( 'rive_brand' ) ) { rive_register_brand_type(); }
	rive_maybe_seed();
} );
