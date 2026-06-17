<?php
/**
 * Footer.
 *
 * @package torre-alpine
 */

$home    = home_url( '/' );
$phone   = torre_opt( 'phone', '+386 40 797 486' );
$email   = torre_opt( 'email', 'info@torre.si' );
$address = torre_opt( 'address', "Martinčeva ulica 13\n1000 Ljubljana, Slovenija" );
$maticna = torre_opt( 'maticna', '9389806000' );
$davcna  = torre_opt( 'davcna', 'SI91023521' );
$addr_one = trim( str_replace( ', Slovenija', '', str_replace( "\n", ', ', $address ) ) );
?>

	<!-- ======= Footer ======= -->
	<footer class="footer">
		<div class="container">
			<div class="footer-grid">
				<div class="footer-brand">
					<a href="<?php echo esc_url( is_front_page() ? '#hero' : $home ); ?>" class="logo">
						<svg class="logo-icon" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:36px;height:36px;">
							<polygon points="20,2 38,38 2,38" fill="none" stroke="#40C9B0" stroke-width="2.5"/>
							<polygon points="20,12 30,32 10,32" fill="none" stroke="rgba(255,255,255,0.4)" stroke-width="1.5"/>
							<line x1="20" y1="2" x2="20" y2="12" stroke="#40C9B0" stroke-width="1.5"/>
						</svg>
						<div class="logo-text"><span class="logo-brand">Torre <span>d.o.o.</span></span></div>
					</a>
					<p><?php esc_html_e( 'Strokovno delo na višini z garancijo varnosti. Sanacije, čiščenje, montaža in arboristika po vsej Sloveniji.', 'torre-alpine' ); ?></p>
				</div>

				<div>
					<h4><?php esc_html_e( 'Storitve', 'torre-alpine' ); ?></h4>
					<div class="footer-links">
						<a href="<?php echo esc_url( is_front_page() ? '#storitve' : $home . '#storitve' ); ?>">Sanacije</a>
						<a href="<?php echo esc_url( is_front_page() ? '#storitve' : $home . '#storitve' ); ?>">Čiščenje</a>
						<a href="<?php echo esc_url( is_front_page() ? '#storitve' : $home . '#storitve' ); ?>">Montaža</a>
						<a href="<?php echo esc_url( is_front_page() ? '#storitve' : $home . '#storitve' ); ?>">Arboristika</a>
					</div>
				</div>

				<div>
					<h4><?php esc_html_e( 'Podjetje', 'torre-alpine' ); ?></h4>
					<div class="footer-links">
						<a href="<?php echo esc_url( is_front_page() ? '#o-nas' : $home . '#o-nas' ); ?>">O nas</a>
						<a href="<?php echo esc_url( is_front_page() ? '#projekti' : $home . '#projekti' ); ?>">Projekti</a>
						<a href="<?php echo esc_url( is_front_page() ? '#kontakt' : $home . '#kontakt' ); ?>">Kontakt</a>
					</div>
				</div>

				<div>
					<h4><?php esc_html_e( 'Kontakt', 'torre-alpine' ); ?></h4>
					<div class="footer-contact-item">
						<svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
						<span><?php echo esc_html( $phone ); ?></span>
					</div>
					<div class="footer-contact-item">
						<svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
						<span><?php echo esc_html( $email ); ?></span>
					</div>
					<div class="footer-contact-item">
						<svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						<span><?php echo esc_html( $addr_one ); ?></span>
					</div>
					<?php if ( $maticna || $davcna ) : ?>
						<p class="footer-legal-id">
							<?php if ( $maticna ) : ?>Matična št.: <?php echo esc_html( $maticna ); ?><br><?php endif; ?>
							<?php if ( $davcna ) : ?>ID za DDV: <?php echo esc_html( $davcna ); ?><?php endif; ?>
						</p>
					<?php endif; ?>
				</div>
			</div>

			<div class="footer-bottom">
				<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Torre d.o.o. <?php esc_html_e( 'Vse pravice pridržane.', 'torre-alpine' ); ?></p>
				<div class="footer-bottom-links">
					<a href="<?php echo esc_url( torre_page_url( 'politika-zasebnosti' ) ); ?>">Politika zasebnosti</a>
					<a href="<?php echo esc_url( torre_page_url( 'pogoji-uporabe' ) ); ?>">Pogoji uporabe</a>
					<a href="<?php echo esc_url( torre_page_url( 'piskotki' ) ); ?>">Piškotki</a>
				</div>
			</div>
		</div>
	</footer>

	<!-- Gallery lightbox -->
	<div class="lightbox" id="lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Galerija projektov', 'torre-alpine' ); ?>">
		<button class="lightbox__close" id="lbClose" type="button" aria-label="<?php esc_attr_e( 'Zapri', 'torre-alpine' ); ?>">&times;</button>
		<button class="lightbox__nav lightbox__prev" id="lbPrev" type="button" aria-label="<?php esc_attr_e( 'Prejšnja slika', 'torre-alpine' ); ?>">&#8249;</button>
		<figure class="lightbox__figure">
			<img class="lightbox__img" id="lbImg" src="" alt="">
			<figcaption class="lightbox__caption" id="lbCaption"></figcaption>
		</figure>
		<button class="lightbox__nav lightbox__next" id="lbNext" type="button" aria-label="<?php esc_attr_e( 'Naslednja slika', 'torre-alpine' ); ?>">&#8250;</button>
		<div class="lightbox__counter" id="lbCounter"></div>
	</div>

	<?php wp_footer(); ?>
</body>
</html>
