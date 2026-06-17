<?php
/**
 * Contact section - real form (admin-post handler) + editable contact details.
 *
 * @package torre-alpine
 */

$phone   = torre_opt( 'phone', '+386 40 797 486' );
$email   = torre_opt( 'email', 'info@torre.si' );
$address = torre_opt( 'address', "Martinčeva ulica 13\n1000 Ljubljana, Slovenija" );
$msg     = isset( $_GET['torre_msg'] ) ? sanitize_key( $_GET['torre_msg'] ) : '';
?>
<section class="contact" id="kontakt">
	<div class="container">
		<div class="contact-header reveal">
			<span class="section-label"><?php esc_html_e( 'Pišite nam', 'torre-alpine' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Kontakt', 'torre-alpine' ); ?></h2>
			<p class="section-subtitle"><?php esc_html_e( 'Potrebujete storitev ali imate vprašanje? Pišite nam in odgovorili vam bomo v najkrajšem možnem času.', 'torre-alpine' ); ?></p>
		</div>

		<div class="contact-wrapper">
			<div class="contact-form-card reveal">
				<?php if ( 'sent' === $msg ) : ?>
					<p class="contact-notice contact-notice--ok" style="background:rgba(64,201,176,0.15);border:1px solid var(--accent);color:#0F2440;padding:14px 18px;border-radius:var(--radius);margin-bottom:20px;"><?php esc_html_e( 'Hvala! Vaše sporočilo je bilo poslano. Odgovorili vam bomo v najkrajšem možnem času.', 'torre-alpine' ); ?></p>
				<?php elseif ( 'error' === $msg ) : ?>
					<p class="contact-notice contact-notice--err" style="background:rgba(237,60,13,0.1);border:1px solid #ed3c0d;color:#ed3c0d;padding:14px 18px;border-radius:var(--radius);margin-bottom:20px;"><?php esc_html_e( 'Pri pošiljanju je prišlo do napake. Preverite polja in poskusite znova.', 'torre-alpine' ); ?></p>
				<?php endif; ?>

				<form id="contactForm" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
					<input type="hidden" name="action" value="torre_contact">
					<?php wp_nonce_field( 'torre_contact', 'torre_contact_nonce' ); ?>
					<div class="form-group">
						<label for="name"><?php esc_html_e( 'Ime in priimek', 'torre-alpine' ); ?></label>
						<input type="text" id="name" name="name" placeholder="<?php esc_attr_e( 'Vaše ime', 'torre-alpine' ); ?>" required>
					</div>
					<div class="form-group">
						<label for="email"><?php esc_html_e( 'E-pošta', 'torre-alpine' ); ?></label>
						<input type="email" id="email" name="email" placeholder="vas@email.si" required>
					</div>
					<div class="form-group">
						<label for="phone"><?php esc_html_e( 'Telefon', 'torre-alpine' ); ?></label>
						<input type="tel" id="phone" name="phone" placeholder="+386 XX XXX XXX">
					</div>
					<div class="form-group">
						<label for="message"><?php esc_html_e( 'Sporočilo', 'torre-alpine' ); ?></label>
						<textarea id="message" name="message" placeholder="<?php esc_attr_e( 'Opišite vaš projekt ali vprašanje...', 'torre-alpine' ); ?>" required></textarea>
					</div>
					<div class="form-group form-consent">
						<label class="consent-label" for="consent">
							<input type="checkbox" id="consent" name="consent" value="1" required>
							<span><?php
								printf(
									/* translators: %s: link to the privacy policy page */
									esc_html__( 'Strinjam se z obdelavo osebnih podatkov v skladu s %s.', 'torre-alpine' ),
									'<a href="' . esc_url( torre_page_url( 'politika-zasebnosti' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Politiko zasebnosti', 'torre-alpine' ) . '</a>'
								);
							?></span>
						</label>
					</div>
					<button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
						<?php esc_html_e( 'Pošlji povpraševanje', 'torre-alpine' ); ?>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
					</button>
				</form>
			</div>

			<div class="contact-sidebar reveal reveal-delay-2">
				<div class="contact-info-item">
					<div class="contact-info-icon">
						<svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
					</div>
					<div class="contact-info-text">
						<h4><?php esc_html_e( 'Telefon', 'torre-alpine' ); ?></h4>
						<p><a href="tel:<?php echo esc_attr( torre_tel( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
					</div>
				</div>

				<div class="contact-info-item">
					<div class="contact-info-icon">
						<svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
					</div>
					<div class="contact-info-text">
						<h4><?php esc_html_e( 'E-pošta', 'torre-alpine' ); ?></h4>
						<p><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
					</div>
				</div>

				<div class="contact-info-item">
					<div class="contact-info-icon">
						<svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
					</div>
					<div class="contact-info-text">
						<h4><?php esc_html_e( 'Naslov', 'torre-alpine' ); ?></h4>
						<p><?php echo nl2br( esc_html( $address ) ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="peak-divider" style="bottom:-20px">
		<svg viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M0,60 L0,33 C360,12 1080,12 1440,33 L1440,60 Z" fill="#060E1A"/>
		</svg>
	</div>
</section>
