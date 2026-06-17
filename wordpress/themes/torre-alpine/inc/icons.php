<?php
/**
 * Inline SVG icons for service cards.
 *
 * @package torre-alpine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the list of available service icons (key => label).
 */
function torre_icon_choices() {
	return array(
		'sanacije'    => __( 'Valjček (sanacije)', 'torre-alpine' ),
		'ciscenje'    => __( 'Okno (čiščenje)', 'torre-alpine' ),
		'montaza'     => __( 'Ključ (montaža)', 'torre-alpine' ),
		'arboristika' => __( 'Drevo (arboristika)', 'torre-alpine' ),
		'droplet'     => __( 'Kapljica', 'torre-alpine' ),
		'sun'         => __( 'Sonce', 'torre-alpine' ),
		'shield'      => __( 'Ščit (varnost)', 'torre-alpine' ),
		'tools'       => __( 'Orodje', 'torre-alpine' ),
	);
}

/**
 * Output an inline SVG for the given icon key.
 */
function torre_service_icon( $key ) {
	$paths = array(
		'sanacije'    => '<rect x="3" y="3" width="14" height="6" rx="1"/><path d="M17 6h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-8"/><path d="M10 11v3a1 1 0 0 1-1 1H8a1 1 0 0 0-1 1v5"/>',
		'ciscenje'    => '<rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="12" y1="3" x2="12" y2="21"/>',
		'montaza'     => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
		'arboristika' => '<path d="M12 2L6 11h3l-4 6h6v5h2v-5h6l-4-6h3z"/>',
		'droplet'     => '<path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>',
		'sun'         => '<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>',
		'shield'      => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
		'tools'       => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
	);

	$inner = isset( $paths[ $key ] ) ? $paths[ $key ] : $paths['sanacije'];
	return '<svg viewBox="0 0 24 24">' . $inner . '</svg>';
}
