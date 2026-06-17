<?php
/**
 * Page (used for legal pages and any standalone page).
 *
 * @package torre-alpine
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<section class="inner-hero">
			<div class="inner-wrap">
				<span class="section-label"><?php esc_html_e( 'Torre d.o.o.', 'torre-alpine' ); ?></span>
				<h1><?php the_title(); ?></h1>
			</div>
		</section>

		<main class="site-main">
			<div class="inner-wrap entry-content">
				<?php the_content(); ?>
				<a class="back-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
					<?php esc_html_e( 'Nazaj na domačo stran', 'torre-alpine' ); ?>
				</a>
			</div>
		</main>
	</article>
	<?php
endwhile;

get_footer();
