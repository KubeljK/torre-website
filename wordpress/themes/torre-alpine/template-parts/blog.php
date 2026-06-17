<?php
/**
 * Blog section - latest 3 posts (native WordPress posts).
 *
 * @package torre-alpine
 */

$latest = new WP_Query( array(
	'post_type'      => 'post',
	'posts_per_page' => 3,
	'ignore_sticky_posts' => true,
	'no_found_rows'  => true,
) );

$posts_page = get_option( 'page_for_posts' );
$all_url    = $posts_page ? get_permalink( $posts_page ) : home_url( '/' );
$ph_img     = TORRE_URI . '/assets/img/gallery/2.jpg';

$arrow = '<svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';
?>
<section class="blog" id="blog">
	<div class="container">
		<div class="blog-header reveal">
			<span class="section-label"><?php esc_html_e( 'Blog', 'torre-alpine' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Zadnje novice', 'torre-alpine' ); ?></h2>
			<p class="section-subtitle"><?php esc_html_e( 'Nasveti, novosti in zanimivosti iz sveta dela na višini.', 'torre-alpine' ); ?></p>
		</div>

		<div class="blog-grid">
			<?php if ( $latest->have_posts() ) : $i = 0; ?>
				<?php while ( $latest->have_posts() ) : $latest->the_post(); $i++; ?>
					<?php
					$img  = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : $ph_img;
					$cats = get_the_category();
					$tag  = ! empty( $cats ) ? $cats[0]->name : '';
					?>
					<div class="blog-card reveal reveal-delay-<?php echo esc_attr( ( $i - 1 ) % 3 + 1 ); ?>">
						<a href="<?php the_permalink(); ?>" class="blog-card-image">
							<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
						</a>
						<div class="blog-card-body">
							<div class="blog-card-meta">
								<?php if ( $tag ) : ?><span class="blog-card-tag"><?php echo esc_html( $tag ); ?></span><?php endif; ?>
								<span class="blog-card-date"><?php echo esc_html( torre_card_date() ); ?></span>
							</div>
							<h3><a href="<?php the_permalink(); ?>" style="color:inherit;"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28, '…' ) ); ?></p>
							<a href="<?php the_permalink(); ?>" class="blog-card-link"><?php esc_html_e( 'Preberi več', 'torre-alpine' ); ?> <?php echo $arrow; // phpcs:ignore ?></a>
						</div>
					</div>
				<?php endwhile; wp_reset_postdata(); ?>
			<?php else : ?>
				<p style="text-align:center;grid-column:1/-1;color:var(--text-muted);"><?php esc_html_e( 'Kmalu objavljamo prve novice.', 'torre-alpine' ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $latest->have_posts() || $posts_page ) : ?>
			<div class="blog-cta reveal">
				<a href="<?php echo esc_url( $all_url ); ?>" class="btn btn-dark">
					<?php esc_html_e( 'Vse objave', 'torre-alpine' ); ?>
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
				</a>
			</div>
		<?php endif; ?>
	</div>
	<div class="peak-divider" style="bottom:-20px">
		<svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M0,80 L0,44 C360,16 1080,16 1440,44 L1440,80 Z" fill="#091A30"/>
		</svg>
	</div>
</section>
