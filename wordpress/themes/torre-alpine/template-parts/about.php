<?php
/**
 * About + stats section.
 *
 * @package torre-alpine
 */

$about = torre_opt( 'about_text', 'Torre d.o.o. je slovensko podjetje, specializirano za strokovno delo na višini. Z ekipo z več kot 15 leti izkušenj zagotavljamo varno, zanesljivo in učinkovito izvedbo najzahtevnejših projektov.' );

$features = array(
	array(
		'icon'  => '<svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
		'title' => torre_opt( 'feature1_title', 'Certificirana oprema' ),
		'text'  => torre_opt( 'feature1_text', 'Delamo izključno s certificirano opremo in v skladu z najstrožjimi varnostnimi standardi.' ),
	),
	array(
		'icon'  => '<svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
		'title' => torre_opt( 'feature2_title', 'Strokovna ekipa' ),
		'text'  => torre_opt( 'feature2_text', 'Naši delavci so usposobljeni za delo na višini in redno izpopolnjujejo svoja znanja.' ),
	),
	array(
		'icon'  => '<svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
		'title' => torre_opt( 'feature3_title', 'Popolna varnost' ),
		'text'  => torre_opt( 'feature3_text', 'Varnost je na prvem mestu pri vsakem projektu, ne glede na zahtevnost ali lokacijo.' ),
	),
);

$stats = array(
	array( 'num' => torre_opt( 'stat1_num', '15' ), 'label' => torre_opt( 'stat1_label', 'Let izkušenj ekipe' ), 'suffix' => '+' ),
	array( 'num' => torre_opt( 'stat2_num', '100' ), 'label' => torre_opt( 'stat2_label', 'Zaključenih projektov' ), 'suffix' => '+' ),
	array( 'num' => torre_opt( 'stat3_num', '100' ), 'label' => torre_opt( 'stat3_label', 'Varnost' ), 'suffix' => '%' ),
	array( 'num' => torre_opt( 'stat4_num', '24' ), 'label' => torre_opt( 'stat4_label', 'Urni odzivni čas' ), 'suffix' => 'h' ),
);
?>
<section class="about" id="o-nas">
	<div class="topo-pattern"></div>
	<div class="container">
		<div class="about-grid">
			<div class="about-content reveal">
				<span class="section-label"><?php esc_html_e( 'O podjetju', 'torre-alpine' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'O nas', 'torre-alpine' ); ?></h2>
				<p class="section-subtitle"><?php echo esc_html( $about ); ?></p>

				<div class="about-features">
					<?php foreach ( $features as $f ) : ?>
						<div class="about-feature">
							<div class="about-feature-icon"><?php echo $f['icon']; // phpcs:ignore ?></div>
							<p><strong><?php echo esc_html( $f['title'] ); ?></strong> - <?php echo esc_html( $f['text'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="stats-grid reveal">
				<?php foreach ( $stats as $s ) : ?>
					<div class="stat-card">
						<div class="stat-number" data-target="<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $s['num'] ) ); ?>" data-suffix="<?php echo esc_attr( $s['suffix'] ); ?>">0</div>
						<div class="stat-label"><?php echo esc_html( $s['label'] ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<div class="peak-divider" style="bottom:-20px">
		<svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M0,80 L0,44 C360,16 1080,16 1440,44 L1440,80 Z" fill="#0F2440"/>
		</svg>
	</div>
</section>
