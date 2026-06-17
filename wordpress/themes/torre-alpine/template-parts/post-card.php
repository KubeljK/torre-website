<?php
/**
 * A single post card (used in archives / index).
 *
 * @package torre-alpine
 */

$img  = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : TORRE_URI . '/assets/img/gallery/2.jpg';
$cats = get_the_category();
$tag  = ! empty( $cats ) ? $cats[0]->name : '';
?>
<div class="blog-card">
	<a href="<?php the_permalink(); ?>" class="blog-card-image">
		<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
	</a>
	<div class="blog-card-body">
		<div class="blog-card-meta">
			<?php if ( $tag ) : ?><span class="blog-card-tag"><?php echo esc_html( $tag ); ?></span><?php endif; ?>
			<span class="blog-card-date"><?php echo esc_html( torre_card_date() ); ?></span>
		</div>
		<h3><a href="<?php the_permalink(); ?>" style="color:inherit;"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26, '…' ) ); ?></p>
		<a href="<?php the_permalink(); ?>" class="blog-card-link"><?php esc_html_e( 'Preberi več', 'torre-alpine' ); ?>
			<svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
		</a>
	</div>
</div>
