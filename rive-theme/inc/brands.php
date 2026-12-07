<?php
/**
 * Category-winner brands: one post per studied brand, at /category-winners/{brand}/.
 * Order on the opening = "Order" (menu_order, 1 first). The essay is the post content.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', 'rive_register_brand_type' );
function rive_register_brand_type() {
	register_post_type( 'rive_brand', array(
		'labels'        => array(
			'name' => 'Category winners', 'singular_name' => 'Category winner', 'add_new_item' => 'Add a studied brand',
			'edit_item' => 'Edit studied brand', 'all_items' => 'All studied brands', 'menu_name' => 'Category winners',
		),
		'public'        => true,
		'has_archive'   => 'category-winners',
		'rewrite'       => array( 'slug' => 'category-winners', 'with_front' => false ),
		'menu_icon'     => 'dashicons-awards',
		'supports'      => array( 'title', 'editor', 'page-attributes', 'revisions' ),
		'show_in_rest'  => true,
		'menu_position' => 21,
	) );
}

/** Field list: key => array( label, type ). */
function rive_brand_fields() {
	return array(
		'category'   => array( 'Category (e.g. Sportswear)', 'text' ),
		'page_type'  => array( 'Page', 'select', array( 'short' => 'Short page', 'full' => 'Full page' ) ),
		'standin'    => array( 'Stand-in name (not from Ryan\'s list yet)', 'checkbox' ),
		'in_progress'=> array( 'Essay in progress (shows "[in progress]")', 'checkbox' ),
		'shape'      => array( 'Logo shape on the opening', 'select', array( 'w' => 'Wide', 'm' => 'Medium', 's' => 'Squarish' ) ),
		'type_style' => array( 'Name style on the opening (stand-in look)', 'select', array( 'sans' => 'Heavy sans', 'wide' => 'Light, spaced', 'serif' => 'Serif italic', 'slab' => 'Slab', 'mono' => 'Mono', 'low' => 'Lowercase heavy' ) ),
		'lesson'     => array( 'The lesson (one line: what this brand does that others copy)', 'textarea' ),
		'reason1_t'  => array( 'Reason 1: heading', 'text' ),
		'reason1'    => array( 'Reason 1: text', 'textarea' ),
		'reason2_t'  => array( 'Reason 2: heading', 'text' ),
		'reason2'    => array( 'Reason 2: text', 'textarea' ),
		'reason3_t'  => array( 'Reason 3: heading', 'text' ),
		'reason3'    => array( 'Reason 3: text', 'textarea' ),
		'work_note'  => array( 'The work: note under the image spaces', 'textarea' ),
		'how'        => array( 'How we use it (one line)', 'textarea' ),
		'seo_title'  => array( 'SEO title', 'text' ),
		'seo_desc'   => array( 'Meta description', 'textarea' ),
		'logo_cleared' => array( 'Logo cleared in writing by Ryan (only then may a logo show)', 'checkbox' ),
	);
}

function rive_meta( $id, $key ) {
	return get_post_meta( $id, '_rive_' . $key, true );
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'rive_brand_box', 'Category-winner page', 'rive_brand_box', 'rive_brand', 'normal', 'high' );
} );

function rive_brand_box( $post ) {
	wp_nonce_field( 'rive_brand_save', 'rive_brand_nonce' );
	echo '<p>The essay ("The thinking behind it") is the main text above. Disclosure lines come from Appearance &gt; Customize &gt; Rive.</p><table class="form-table">';
	foreach ( rive_brand_fields() as $k => $f ) {
		$v = rive_meta( $post->ID, $k );
		echo '<tr><th><label for="rive_' . esc_attr( $k ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( 'textarea' === $f[1] ) {
			echo '<textarea class="large-text" rows="3" id="rive_' . esc_attr( $k ) . '" name="rive[' . esc_attr( $k ) . ']">' . esc_textarea( $v ) . '</textarea>';
		} elseif ( 'select' === $f[1] ) {
			echo '<select id="rive_' . esc_attr( $k ) . '" name="rive[' . esc_attr( $k ) . ']">';
			foreach ( $f[2] as $ov => $ol ) {
				echo '<option value="' . esc_attr( $ov ) . '"' . selected( $v, $ov, false ) . '>' . esc_html( $ol ) . '</option>';
			}
			echo '</select>';
		} elseif ( 'checkbox' === $f[1] ) {
			echo '<input type="checkbox" value="1" id="rive_' . esc_attr( $k ) . '" name="rive[' . esc_attr( $k ) . ']"' . checked( $v, '1', false ) . '>';
		} else {
			echo '<input class="regular-text" id="rive_' . esc_attr( $k ) . '" name="rive[' . esc_attr( $k ) . ']" value="' . esc_attr( $v ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

add_action( 'save_post_rive_brand', function ( $post_id ) {
	if ( ! isset( $_POST['rive_brand_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['rive_brand_nonce'] ), 'rive_brand_save' ) ) { return; }
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
	$in = isset( $_POST['rive'] ) ? (array) wp_unslash( $_POST['rive'] ) : array(); // phpcs:ignore
	foreach ( rive_brand_fields() as $k => $f ) {
		$v = isset( $in[ $k ] ) ? $in[ $k ] : '';
		$v = 'textarea' === $f[1] ? sanitize_textarea_field( $v ) : sanitize_text_field( $v );
		update_post_meta( $post_id, '_rive_' . $k, $v );
	}
} );

/** All brands in opening order (RIVE is not a post; it is added by the opening). */
function rive_brands() {
	static $cache = null;
	if ( null !== $cache ) { return $cache; }
	$q = get_posts( array( 'post_type' => 'rive_brand', 'post_status' => 'publish', 'numberposts' => 100, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
	$cache = array();
	foreach ( $q as $p ) {
		$cache[] = array(
			'id'    => $p->ID,
			'n'     => html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ),
			'cat'   => rive_meta( $p->ID, 'category' ),
			'a'     => rive_meta( $p->ID, 'shape' ) ? rive_meta( $p->ID, 'shape' ) : 'm',
			's'     => rive_meta( $p->ID, 'type_style' ) ? rive_meta( $p->ID, 'type_style' ) : 'sans',
			'full'  => 'full' === rive_meta( $p->ID, 'page_type' ),
			'url'   => get_permalink( $p ),
		);
	}
	return $cache;
}

/** The disclosure line under a brand's name. */
function rive_disclose_top( $name ) {
	return str_replace( '{brand}', $name, rive_opt( 'disclose_top' ) );
}
