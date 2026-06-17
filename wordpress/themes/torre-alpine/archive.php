<?php
/**
 * Archive (category, tag, date).
 *
 * @package torre-alpine
 */

get_header();
?>
<section class="inner-hero">
	<div class="inner-wrap">
		<span class="section-label"><?php esc_html_e( 'Arhiv', 'torre-alpine' ); ?></span>
		<h1><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
	</div>
</section>

<main class="site-main">
	<div class="container archive-section">
		<?php if ( have_posts() ) : ?>
			<div class="archive-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/post-card' ); ?>
				<?php endwhile; ?>
			</div>
			<div class="pagination"><?php echo paginate_links(); // phpcs:ignore ?></div>
		<?php else : ?>
			<p style="text-align:center;color:var(--text-muted);"><?php esc_html_e( 'Ni najdenih objav.', 'torre-alpine' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
