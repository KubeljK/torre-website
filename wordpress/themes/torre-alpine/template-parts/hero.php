<?php
/**
 * Hero section (video background).
 *
 * @package torre-alpine
 */

$eyebrow   = torre_opt( 'hero_eyebrow', 'Torre d.o.o. — Specialisti za višinska dela' );
$title     = torre_opt( 'hero_title', 'Delo na višini' );
$subtitle  = torre_opt( 'hero_subtitle', 'Varno. Zanesljivo. Strokovno.' );
$cta1_text = torre_opt( 'hero_cta1_text', 'Kontakt' );
$cta1_url  = torre_opt( 'hero_cta1_url', '#kontakt' );
$cta2_text = torre_opt( 'hero_cta2_text', 'Naše storitve' );
$cta2_url  = torre_opt( 'hero_cta2_url', '#storitve' );
$video_id  = absint( torre_opt( 'hero_video' ) );
$poster_id = absint( torre_opt( 'hero_poster' ) );
$video     = $video_id && wp_get_attachment_url( $video_id ) ? wp_get_attachment_url( $video_id ) : TORRE_URI . '/assets/video/torre-hero.mp4';
$poster    = $poster_id && wp_get_attachment_url( $poster_id ) ? wp_get_attachment_url( $poster_id ) : TORRE_URI . '/assets/video/torre-hero-poster.jpg';
?>
<section class="hero" id="hero">
	<!-- Background video -->
	<video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url( $poster ); ?>">
		<source src="<?php echo esc_url( $video ); ?>" type="video/mp4" />
	</video>
	<div class="hero-overlay"></div>
	<button class="hero-video-toggle" id="heroVideoToggle" type="button" aria-label="<?php esc_attr_e( 'Zaustavi video', 'torre-alpine' ); ?>">
		<svg class="icon-pause" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
		<svg class="icon-play" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
	</button>

	<div class="hero-content">
		<div class="hero-label"><?php echo esc_html( $eyebrow ); ?></div>
		<h1 class="hero-title"><?php echo esc_html( $title ); ?><em>.</em></h1>
		<p class="hero-subtitle"><?php echo esc_html( $subtitle ); ?></p>
		<div class="hero-buttons">
			<a href="<?php echo esc_url( $cta1_url ); ?>" class="btn btn-primary">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
				<?php echo esc_html( $cta1_text ); ?>
			</a>
			<a href="<?php echo esc_url( $cta2_url ); ?>" class="btn btn-outline">
				<?php echo esc_html( $cta2_text ); ?>
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
			</a>
		</div>
	</div>

	<div class="scroll-indicator">
		<span><?php esc_html_e( 'Odkrijte več', 'torre-alpine' ); ?></span>
		<div class="scroll-line"></div>
	</div>

	<div class="ridge-divider">
		<svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M0,80 L0,44 C360,14 1080,14 1440,44 L1440,80 Z" fill="#F0F8FF"/>
		</svg>
	</div>
</section>
