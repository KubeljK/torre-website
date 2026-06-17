<?php
/**
 * Torre Alpine - theme functions
 *
 * @package torre-alpine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TORRE_VERSION', '1.0.0' );
define( 'TORRE_DIR', get_template_directory() );
define( 'TORRE_URI', get_template_directory_uri() );

/**
 * Helper: read a theme option (Customizer setting) with a default.
 */
function torre_opt( $key, $default = '' ) {
	return get_theme_mod( 'torre_' . $key, $default );
}

/**
 * Helper: echo an escaped theme option.
 */
function torre_field( $key, $default = '' ) {
	echo esc_html( torre_opt( $key, $default ) );
}

/**
 * Theme setup.
 */
function torre_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array(
		'height'    => 48,
		'width'     => 48,
		'flex-width' => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );

	register_nav_menus( array(
		'primary' => __( 'Glavni meni', 'torre-alpine' ),
	) );

	load_theme_textdomain( 'torre-alpine', TORRE_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'torre_setup' );

/**
 * Enqueue styles and scripts.
 */
function torre_assets() {
	// Fonts (same families as the design).
	wp_enqueue_style(
		'torre-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Zilla+Slab:wght@400;500;600;700&family=Source+Sans+3:wght@300;400;500;600;700&display=swap',
		array(),
		null
	);

	// Main stylesheet (extracted from the design).
	$css_path = TORRE_DIR . '/assets/css/main.css';
	wp_enqueue_style(
		'torre-main',
		TORRE_URI . '/assets/css/main.css',
		array( 'torre-fonts' ),
		file_exists( $css_path ) ? filemtime( $css_path ) : TORRE_VERSION
	);

	// Main script (nav, reveal, gallery filters, lightbox, video toggle).
	$js_path = TORRE_DIR . '/assets/js/main.js';
	wp_enqueue_script(
		'torre-main',
		TORRE_URI . '/assets/js/main.js',
		array(),
		file_exists( $js_path ) ? filemtime( $js_path ) : TORRE_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'torre_assets' );

/**
 * Includes.
 */
require TORRE_DIR . '/inc/icons.php';
require TORRE_DIR . '/inc/post-types.php';
require TORRE_DIR . '/inc/customizer.php';
require TORRE_DIR . '/inc/contact-form.php';

/**
 * Excerpt tweaks.
 */
function torre_excerpt_length( $length ) {
	return 26;
}
add_filter( 'excerpt_length', 'torre_excerpt_length' );

function torre_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'torre_excerpt_more' );

/**
 * Fallback nav (anchor links) used in header/footer when no menu is set.
 */
function torre_nav_links( $class = 'header__link' ) {
	$items = array(
		'#storitve' => __( 'Storitve', 'torre-alpine' ),
		'#o-nas'    => __( 'O nas', 'torre-alpine' ),
		'#projekti' => __( 'Projekti', 'torre-alpine' ),
		'#blog'     => __( 'Blog', 'torre-alpine' ),
		'#kontakt'  => __( 'Kontakt', 'torre-alpine' ),
	);
	$home = home_url( '/' );
	foreach ( $items as $anchor => $label ) {
		// On inner pages, send anchors back to the front page.
		$href = is_front_page() ? $anchor : $home . $anchor;
		printf( '<a href="%s" class="%s">%s</a>', esc_url( $href ), esc_attr( $class ), esc_html( $label ) );
	}
}

/**
 * Get the permalink of a legal page by slug, or '#'.
 */
function torre_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : '#';
}

/**
 * Document title. Built here (via pre_get_document_title) so it uses a plain
 * hyphen everywhere — WordPress's wptexturize would otherwise turn the " - "
 * separator into an en dash on inner pages.
 */
function torre_document_title( $title ) {
	if ( is_front_page() ) {
		return 'Torre d.o.o. - Delo na višini';
	}
	$name = get_bloginfo( 'name', 'display' );
	$head = '';
	if ( is_home() ) {
		$head = get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Novice', 'torre-alpine' );
	} elseif ( is_singular() ) {
		$head = single_post_title( '', false );
	} elseif ( is_archive() ) {
		$head = wp_strip_all_tags( get_the_archive_title() );
	} elseif ( is_search() ) {
		$head = sprintf( __( 'Rezultati iskanja: %s', 'torre-alpine' ), get_search_query() );
	} elseif ( is_404() ) {
		$head = __( 'Strani ni mogoče najti', 'torre-alpine' );
	}
	return $head ? $head . ' - ' . $name : $name;
}
add_filter( 'pre_get_document_title', 'torre_document_title' );

/**
 * Slovenian short-month date used by the blog cards (e.g. "15. jan. 2025").
 */
function torre_card_date() {
	$months = array( 1 => 'jan.', 'feb.', 'mar.', 'apr.', 'maj', 'jun.', 'jul.', 'avg.', 'sep.', 'okt.', 'nov.', 'dec.' );
	$day    = (int) get_the_date( 'j' );
	$month  = (int) get_the_date( 'n' );
	$year   = get_the_date( 'Y' );
	$abbr   = isset( $months[ $month ] ) ? $months[ $month ] : get_the_date( 'M' );
	return $day . '. ' . $abbr . ' ' . $year;
}

/**
 * Favicon / site icons. Defers to the WordPress Site Icon (Customizer →
 * Site Identity) if one is set; otherwise outputs the bundled theme favicon.
 */
function torre_favicon() {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	$img = TORRE_URI . '/assets/img';
	echo '<link rel="icon" href="' . esc_url( $img . '/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $img . '/favicon-32.png' ) . '" sizes="32x32" type="image/png">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $img . '/apple-touch-icon.png' ) . '">' . "\n";
}
add_action( 'wp_head', 'torre_favicon', 5 );
