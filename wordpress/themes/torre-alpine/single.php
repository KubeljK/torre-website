<?php
/**
 * Single post.
 *
 * @package torre-alpine
 */

get_header();

while ( have_posts() ) :
	the_post();
	$cats = get_the_category();
	$tag  = ! empty( $cats ) ? $cats[0]->name : '';
	?>
	<article <?php post_class(); ?>>
		<section class="inner-hero">
			<div class="inner-wrap">
				<?php if ( $tag ) : ?><span class="section-label"><?php echo esc_html( $tag ); ?></span><?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<p class="inner-meta"><?php echo esc_html( get_the_date() ); ?></p>
			</div>
		</section>

		<main class="site-main">
			<div class="inner-wrap entry-content">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large', array( 'class' => 'post-feimg' ) ); ?>
				<?php endif; ?>
				<?php the_content(); ?>
				<?php
				wp_link_pages( array(
					'before' => '<div class="page-links">' . esc_html__( 'Strani:', 'torre-alpine' ),
					'after'  => '</div>',
				) );
				?>
				<a class="back-link" href="<?php echo esc_url( home_url( '/#blog' ) ); ?>">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
					<?php esc_html_e( 'Nazaj na novice', 'torre-alpine' ); ?>
				</a>
			</div>
		</main>
	</article>
	<?php
endwhile;

get_footer();
