<?php
/**
 * Projects gallery - pulls from the "Projekt" CPT (+ category taxonomy for the
 * filters), with a faithful fallback to the theme's bundled images.
 *
 * @package torre-alpine
 */

$projects = new WP_Query( array(
	'post_type'      => 'projekt',
	'posts_per_page' => 24,
	'orderby'        => 'menu_order date',
	'order'          => 'ASC',
	'no_found_rows'  => true,
) );

$terms = get_terms( array( 'taxonomy' => 'projekt_kat', 'hide_empty' => true, 'orderby' => 'id', 'order' => 'ASC' ) );
$gallery_uri = TORRE_URI . '/assets/img/gallery';

$fallback = array(
	array( 'img' => $gallery_uri . '/1.jpg', 'cat' => 'sanacije', 'caption' => 'Sanacija skalne brežine', 'alt' => 'Sanacija skalne brežine - dostop po vrvi' ),
	array( 'img' => $gallery_uri . '/2.jpg', 'cat' => 'sanacije', 'caption' => 'Sanacija fasade', 'alt' => 'Sanacija fasade - delo na višini z dostopom po vrvi' ),
	array( 'img' => $gallery_uri . '/3.jpg', 'cat' => 'ciscenje', 'caption' => 'Čiščenje steklene fasade', 'alt' => 'Čiščenje steklene fasade poslovne stavbe' ),
	array( 'img' => $gallery_uri . '/4.jpg', 'cat' => 'ciscenje', 'caption' => 'Čiščenje oken na višini', 'alt' => 'Čiščenje oken na višini - pogled z višine' ),
);
$img_style = 'width:100%;height:100%;object-fit:cover;';
?>
<section class="gallery" id="projekti">
	<div class="container">
		<div class="gallery-header reveal">
			<span class="section-label"><?php esc_html_e( 'Portfolio', 'torre-alpine' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Naši projekti', 'torre-alpine' ); ?></h2>
			<p class="section-subtitle"><?php esc_html_e( 'Oglejte si izbor naših uspešno izvedenih projektov po vsej Sloveniji.', 'torre-alpine' ); ?></p>
		</div>

		<div class="gallery-filters reveal">
			<button class="filter-btn active" data-filter="vse"><?php esc_html_e( 'Vse', 'torre-alpine' ); ?></button>
			<?php if ( $projects->have_posts() && ! is_wp_error( $terms ) && ! empty( $terms ) ) : ?>
				<?php foreach ( $terms as $term ) : ?>
					<button class="filter-btn" data-filter="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></button>
				<?php endforeach; ?>
			<?php else : ?>
				<button class="filter-btn" data-filter="sanacije"><?php esc_html_e( 'Sanacije', 'torre-alpine' ); ?></button>
				<button class="filter-btn" data-filter="ciscenje"><?php esc_html_e( 'Čiščenje', 'torre-alpine' ); ?></button>
			<?php endif; ?>
		</div>

		<div class="gallery-grid">
			<?php if ( $projects->have_posts() ) : $i = 0; ?>
				<?php while ( $projects->have_posts() ) : $projects->the_post(); $i++; ?>
					<?php
					$cats = wp_get_post_terms( get_the_ID(), 'projekt_kat', array( 'fields' => 'slugs' ) );
					$cat  = ! empty( $cats ) ? implode( ' ', $cats ) : 'vse';
					?>
					<div class="gallery-item reveal reveal-delay-<?php echo esc_attr( ( $i - 1 ) % 4 + 1 ); ?>" data-category="<?php echo esc_attr( $cat ); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'style' => $img_style ) ); ?>
						<?php endif; ?>
						<div class="gallery-overlay">
							<div class="gallery-overlay-content">
								<p><?php the_title(); ?></p>
							</div>
						</div>
					</div>
				<?php endwhile; wp_reset_postdata(); ?>
			<?php else : $i = 0; ?>
				<?php foreach ( $fallback as $g ) : $i++; ?>
					<div class="gallery-item reveal reveal-delay-<?php echo esc_attr( $i ); ?>" data-category="<?php echo esc_attr( $g['cat'] ); ?>">
						<img src="<?php echo esc_url( $g['img'] ); ?>" alt="<?php echo esc_attr( $g['alt'] ); ?>" loading="lazy" style="<?php echo esc_attr( $img_style ); ?>">
						<div class="gallery-overlay">
							<div class="gallery-overlay-content">
								<p><?php echo esc_html( $g['caption'] ); ?></p>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
	<div class="peak-divider" style="bottom:-20px">
		<svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M0,80 L0,44 C360,16 1080,16 1440,44 L1440,80 Z" fill="#F0F8FF"/>
		</svg>
	</div>
</section>
