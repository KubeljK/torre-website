<?php
/**
 * Services section — pulls from the "Storitev" CPT, with a faithful fallback.
 *
 * @package torre-alpine
 */

$services = new WP_Query( array(
	'post_type'      => 'storitev',
	'posts_per_page' => 8,
	'orderby'        => 'menu_order title',
	'order'          => 'ASC',
	'no_found_rows'  => true,
) );

$defaults = array(
	array( 'icon' => 'sanacije', 'title' => 'Sanacije', 'text' => 'Sanacija in obnova fasad, streh, dimnikov ter betonskih površin na težko dostopnih mestih z dostopom po vrvi.' ),
	array( 'icon' => 'ciscenje', 'title' => 'Čiščenje', 'text' => 'Profesionalno čiščenje oken, steklenih fasad in žlebov na višini za poslovne in stanovanjske objekte.' ),
	array( 'icon' => 'montaza', 'title' => 'Montaža', 'text' => 'Montaža in vzdrževanje opreme, konstrukcij ter elementov na višini in na težko dostopnih lokacijah.' ),
	array( 'icon' => 'arboristika', 'title' => 'Arboristika', 'text' => 'Strokovna nega in vzdrževanje dreves, obrezovanje, odstranjevanje nevarnih dreves ter celostna arboristična oskrba.' ),
);
?>
<section class="services" id="storitve">
	<div class="container">
		<div class="services-header reveal">
			<span class="section-label"><?php esc_html_e( 'Naše storitve', 'torre-alpine' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Kaj ponujamo', 'torre-alpine' ); ?></h2>
			<p class="section-subtitle"><?php esc_html_e( 'Celovite rešitve za delo na višini z najsodobnejšo opremo in usposobljeno ekipo strokovnjakov.', 'torre-alpine' ); ?></p>
		</div>

		<div class="services-grid">
			<?php if ( $services->have_posts() ) : $i = 0; ?>
				<?php while ( $services->have_posts() ) : $services->the_post(); $i++; ?>
					<?php $icon = get_post_meta( get_the_ID(), '_torre_icon', true ) ?: 'sanacije'; ?>
					<div class="service-card reveal reveal-delay-<?php echo esc_attr( ( $i - 1 ) % 4 + 1 ); ?>">
						<div class="service-icon"><?php echo torre_service_icon( $icon ); // phpcs:ignore ?></div>
						<h3><?php the_title(); ?></h3>
						<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_content() ), 34, '…' ) ); ?></p>
					</div>
				<?php endwhile; wp_reset_postdata(); ?>
			<?php else : $i = 0; ?>
				<?php foreach ( $defaults as $s ) : $i++; ?>
					<div class="service-card reveal reveal-delay-<?php echo esc_attr( $i ); ?>">
						<div class="service-icon"><?php echo torre_service_icon( $s['icon'] ); // phpcs:ignore ?></div>
						<h3><?php echo esc_html( $s['title'] ); ?></h3>
						<p><?php echo esc_html( $s['text'] ); ?></p>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
	<div class="peak-divider" style="bottom:-20px">
		<svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M0,80 L0,44 C360,16 1080,16 1440,44 L1440,80 Z" fill="#0F2440"/>
		</svg>
	</div>
</section>
