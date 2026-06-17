<?php
/**
 * Header.
 *
 * @package torre-alpine
 */

$home_hero = is_front_page() ? '#hero' : home_url( '/' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<!-- ======= Header ======= -->
	<header class="header<?php echo is_front_page() ? '' : ' is-inner'; ?>" id="header">
		<div class="container">
			<a href="<?php echo esc_url( $home_hero ); ?>" class="logo">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<svg class="logo-icon" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
						<polygon points="20,2 38,38 2,38" fill="none" stroke="#40C9B0" stroke-width="2.5"/>
						<polygon points="20,12 30,32 10,32" fill="none" stroke="rgba(255,255,255,0.4)" stroke-width="1.5"/>
						<line x1="20" y1="2" x2="20" y2="12" stroke="#40C9B0" stroke-width="1.5"/>
					</svg>
				<?php endif; ?>
				<div class="logo-text">
					<span class="logo-brand">Torre <span>d.o.o.</span></span>
					<small class="logo-tagline"><?php esc_html_e( 'Dela na višini', 'torre-alpine' ); ?></small>
				</div>
			</a>

			<nav class="nav-links">
				<?php torre_nav_links( '' ); ?>
				<a href="<?php echo esc_url( is_front_page() ? '#kontakt' : home_url( '/#kontakt' ) ); ?>" class="btn btn-primary nav-cta"><?php esc_html_e( 'Kontakt', 'torre-alpine' ); ?></a>
			</nav>

			<button class="hamburger" id="hamburger" aria-label="<?php esc_attr_e( 'Meni', 'torre-alpine' ); ?>">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>
	</header>

	<!-- Mobile Navigation -->
	<div class="mobile-nav" id="mobileNav">
		<?php torre_nav_links( 'mobile-nav-link' ); ?>
		<a href="<?php echo esc_url( is_front_page() ? '#kontakt' : home_url( '/#kontakt' ) ); ?>" class="btn btn-primary" style="margin-top: 16px;"><?php esc_html_e( 'Kontakt', 'torre-alpine' ); ?></a>
	</div>
