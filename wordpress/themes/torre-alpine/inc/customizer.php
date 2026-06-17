<?php
/**
 * Customizer settings — editable hero, about/stats and contact details.
 *
 * @package torre-alpine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function torre_customize_register( $wp_customize ) {

	$panel = 'torre_panel';
	$wp_customize->add_panel( $panel, array(
		'title'    => __( 'Torre — vsebina strani', 'torre-alpine' ),
		'priority' => 20,
	) );

	/**
	 * Small helper to register a text setting + control.
	 */
	$add = function ( $id, $label, $section, $default = '', $type = 'text' ) use ( $wp_customize ) {
		$sanitize = 'sanitize_text_field';
		if ( 'url' === $type ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'textarea' === $type ) {
			$sanitize = 'sanitize_textarea_field';
		}
		$wp_customize->add_setting( 'torre_' . $id, array(
			'default'           => $default,
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( 'torre_' . $id, array(
			'label'   => $label,
			'section' => $section,
			'type'    => ( 'textarea' === $type ) ? 'textarea' : ( 'url' === $type ? 'url' : 'text' ),
		) );
	};

	// ── Hero ──
	$wp_customize->add_section( 'torre_hero', array( 'title' => __( 'Hero (naslovna)', 'torre-alpine' ), 'panel' => $panel ) );
	$add( 'hero_eyebrow', __( 'Nadnaslov', 'torre-alpine' ), 'torre_hero', 'Torre d.o.o. — Specialisti za višinska dela' );
	$add( 'hero_title', __( 'Naslov', 'torre-alpine' ), 'torre_hero', 'Delo na višini' );
	$add( 'hero_subtitle', __( 'Podnaslov', 'torre-alpine' ), 'torre_hero', 'Varno. Zanesljivo. Strokovno.' );
	$add( 'hero_cta1_text', __( 'Gumb 1 — besedilo', 'torre-alpine' ), 'torre_hero', 'Kontakt' );
	$add( 'hero_cta1_url', __( 'Gumb 1 — povezava', 'torre-alpine' ), 'torre_hero', '#kontakt', 'url' );
	$add( 'hero_cta2_text', __( 'Gumb 2 — besedilo', 'torre-alpine' ), 'torre_hero', 'Naše storitve' );
	$add( 'hero_cta2_url', __( 'Gumb 2 — povezava', 'torre-alpine' ), 'torre_hero', '#storitve', 'url' );
	// Video + poster via the media library (prazno = privzeti datoteki teme).
	$wp_customize->add_setting( 'torre_hero_video', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'torre_hero_video', array(
		'label'       => __( 'Video ozadja', 'torre-alpine' ),
		'description' => __( 'Prazno = privzeti video teme.', 'torre-alpine' ),
		'section'     => 'torre_hero',
		'mime_type'   => 'video',
	) ) );
	$wp_customize->add_setting( 'torre_hero_poster', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'torre_hero_poster', array(
		'label'       => __( 'Plakat / sličica videa', 'torre-alpine' ),
		'description' => __( 'Prazno = privzeta sličica teme.', 'torre-alpine' ),
		'section'     => 'torre_hero',
		'mime_type'   => 'image',
	) ) );

	// ── About / stats ──
	$wp_customize->add_section( 'torre_about', array( 'title' => __( 'O nas & statistika', 'torre-alpine' ), 'panel' => $panel ) );
	$add( 'about_text', __( 'Opis podjetja', 'torre-alpine' ), 'torre_about', 'Torre d.o.o. je slovensko podjetje, specializirano za strokovno delo na višini. Z ekipo z več kot 15 leti izkušenj zagotavljamo varno, zanesljivo in učinkovito izvedbo najzahtevnejših projektov.', 'textarea' );
	$add( 'feature1_title', __( 'Lastnost 1 — naslov', 'torre-alpine' ), 'torre_about', 'Certificirana oprema' );
	$add( 'feature1_text', __( 'Lastnost 1 — besedilo', 'torre-alpine' ), 'torre_about', 'Delamo izključno s certificirano opremo in v skladu z najstrožjimi varnostnimi standardi.', 'textarea' );
	$add( 'feature2_title', __( 'Lastnost 2 — naslov', 'torre-alpine' ), 'torre_about', 'Strokovna ekipa' );
	$add( 'feature2_text', __( 'Lastnost 2 — besedilo', 'torre-alpine' ), 'torre_about', 'Naši delavci so usposobljeni za delo na višini in redno izpopolnjujejo svoja znanja.', 'textarea' );
	$add( 'feature3_title', __( 'Lastnost 3 — naslov', 'torre-alpine' ), 'torre_about', 'Popolna varnost' );
	$add( 'feature3_text', __( 'Lastnost 3 — besedilo', 'torre-alpine' ), 'torre_about', 'Varnost je na prvem mestu pri vsakem projektu, ne glede na zahtevnost ali lokacijo.', 'textarea' );
	$add( 'stat1_num', __( 'Statistika 1 — število', 'torre-alpine' ), 'torre_about', '15' );
	$add( 'stat1_label', __( 'Statistika 1 — oznaka', 'torre-alpine' ), 'torre_about', 'Let izkušenj ekipe' );
	$add( 'stat2_num', __( 'Statistika 2 — število', 'torre-alpine' ), 'torre_about', '500' );
	$add( 'stat2_label', __( 'Statistika 2 — oznaka', 'torre-alpine' ), 'torre_about', 'Zaključenih projektov' );
	$add( 'stat3_num', __( 'Statistika 3 — število', 'torre-alpine' ), 'torre_about', '100' );
	$add( 'stat3_label', __( 'Statistika 3 — oznaka', 'torre-alpine' ), 'torre_about', 'Varnost (%)' );
	$add( 'stat4_num', __( 'Statistika 4 — število', 'torre-alpine' ), 'torre_about', '24' );
	$add( 'stat4_label', __( 'Statistika 4 — oznaka', 'torre-alpine' ), 'torre_about', 'Urni odzivni čas' );

	// ── Contact ──
	$wp_customize->add_section( 'torre_contact', array( 'title' => __( 'Kontaktni podatki', 'torre-alpine' ), 'panel' => $panel ) );
	$add( 'phone', __( 'Telefon', 'torre-alpine' ), 'torre_contact', '+386 40 797 486' );
	$add( 'email', __( 'E-pošta', 'torre-alpine' ), 'torre_contact', 'info@torre.si' );
	$add( 'address', __( 'Naslov', 'torre-alpine' ), 'torre_contact', "Martinčeva ulica 13\n1000 Ljubljana, Slovenija", 'textarea' );
	$add( 'maticna', __( 'Matična številka', 'torre-alpine' ), 'torre_contact', '9389806000' );
	$add( 'davcna', __( 'ID za DDV', 'torre-alpine' ), 'torre_contact', 'SI91023521' );
}
add_action( 'customize_register', 'torre_customize_register' );

/**
 * Helper: digits-only phone for tel: links.
 */
function torre_tel( $phone ) {
	return preg_replace( '/[^0-9+]/', '', $phone );
}
