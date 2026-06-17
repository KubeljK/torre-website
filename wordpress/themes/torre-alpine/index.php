<?php
/**
 * Posts index / fallback - lists posts in a card grid.
 *
 * @package torre-alpine
 */

get_header();

$page_obj   = get_option( 'page_for_posts' ) ? get_post( get_option( 'page_for_posts' ) ) : null;
$title      = $page_obj ? get_the_title( $page_obj ) : __( 'Novice', 'torre-alpine' );
?>
<section class="inner-hero">
	<div class="inner-wrap">
		<span class="section-label"><?php esc_html_e( 'Blog', 'torre-alpine' ); ?></span>
		<h1><?php echo esc_html( $title ); ?></h1>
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
			<div class="pagination">
				<?php echo paginate_links(); // phpcs:ignore ?>
			</div>
		<?php else : ?>
			<p style="text-align:center;color:var(--text-muted);"><?php esc_html_e( 'Trenutno ni objav.', 'torre-alpine' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
