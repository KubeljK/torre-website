<?php
/**
 * CTA banner.
 *
 * @package torre-alpine
 */

$kontakt = is_front_page() ? '#kontakt' : home_url( '/#kontakt' );
?>
<section class="cta-banner">
	<div class="container reveal">
		<span class="section-label" style="color: var(--accent);"><?php esc_html_e( 'Zakaj mi?', 'torre-alpine' ); ?></span>
		<h2><?php esc_html_e( 'Zaupajte strokovnjakom', 'torre-alpine' ); ?><br><?php esc_html_e( 'za delo na višini', 'torre-alpine' ); ?></h2>
		<p><?php esc_html_e( 'S certificirano opremo in dolgoletnimi izkušnjami zagotavljamo varno ter učinkovito izvedbo vseh del na višini.', 'torre-alpine' ); ?></p>
		<a href="<?php echo esc_url( $kontakt ); ?>" class="btn btn-primary">
			<?php esc_html_e( 'Pošljite povpraševanje', 'torre-alpine' ); ?>
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
		</a>
	</div>
	<div class="peak-divider" style="bottom:-20px">
		<svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M0,80 L0,44 C360,16 1080,16 1440,44 L1440,80 Z" fill="#F0F8FF"/>
		</svg>
	</div>
</section>
