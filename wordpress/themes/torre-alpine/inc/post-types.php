<?php
/**
 * Custom post types & taxonomies: Projekti (gallery) and Storitve (services).
 *
 * @package torre-alpine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register post types and taxonomy.
 */
function torre_register_cpts() {

	// ── Projekti (gallery items) ──
	register_post_type( 'projekt', array(
		'labels' => array(
			'name'          => __( 'Projekti', 'torre-alpine' ),
			'singular_name' => __( 'Projekt', 'torre-alpine' ),
			'add_new_item'  => __( 'Dodaj projekt', 'torre-alpine' ),
			'edit_item'     => __( 'Uredi projekt', 'torre-alpine' ),
			'menu_name'     => __( 'Projekti', 'torre-alpine' ),
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-camera',
		'menu_position' => 21,
		'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		'rewrite'      => array( 'slug' => 'projekt' ),
	) );

	// Project category (drives the gallery filters).
	register_taxonomy( 'projekt_kat', 'projekt', array(
		'labels' => array(
			'name'          => __( 'Kategorije projektov', 'torre-alpine' ),
			'singular_name' => __( 'Kategorija', 'torre-alpine' ),
			'menu_name'     => __( 'Kategorije', 'torre-alpine' ),
		),
		'public'       => true,
		'hierarchical' => true,
		'show_admin_column' => true,
		'rewrite'      => array( 'slug' => 'projekt-kategorija' ),
	) );

	// ── Storitve (services) ──
	register_post_type( 'storitev', array(
		'labels' => array(
			'name'          => __( 'Storitve', 'torre-alpine' ),
			'singular_name' => __( 'Storitev', 'torre-alpine' ),
			'add_new_item'  => __( 'Dodaj storitev', 'torre-alpine' ),
			'edit_item'     => __( 'Uredi storitev', 'torre-alpine' ),
			'menu_name'     => __( 'Storitve', 'torre-alpine' ),
		),
		'public'        => true,
		'has_archive'   => false,
		'exclude_from_search' => true,
		'publicly_queryable'  => false,
		'menu_icon'     => 'dashicons-hammer',
		'menu_position' => 22,
		'supports'      => array( 'title', 'editor', 'page-attributes' ),
	) );
}
add_action( 'init', 'torre_register_cpts' );

/**
 * Meta box: icon picker for Storitve.
 */
function torre_storitev_metabox() {
	add_meta_box( 'torre_storitev_icon', __( 'Ikona', 'torre-alpine' ), 'torre_storitev_metabox_cb', 'storitev', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'torre_storitev_metabox' );

function torre_storitev_metabox_cb( $post ) {
	wp_nonce_field( 'torre_storitev_icon', 'torre_storitev_icon_nonce' );
	$current = get_post_meta( $post->ID, '_torre_icon', true );
	echo '<select name="torre_icon" style="width:100%;">';
	foreach ( torre_icon_choices() as $key => $label ) {
		printf( '<option value="%s" %s>%s</option>', esc_attr( $key ), selected( $current, $key, false ), esc_html( $label ) );
	}
	echo '</select>';
}

function torre_save_storitev_meta( $post_id ) {
	if ( ! isset( $_POST['torre_storitev_icon_nonce'] ) || ! wp_verify_nonce( $_POST['torre_storitev_icon_nonce'], 'torre_storitev_icon' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['torre_icon'] ) ) {
		update_post_meta( $post_id, '_torre_icon', sanitize_text_field( wp_unslash( $_POST['torre_icon'] ) ) );
	}
}
add_action( 'save_post_storitev', 'torre_save_storitev_meta' );
