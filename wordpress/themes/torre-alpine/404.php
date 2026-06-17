<?php
/**
 * 404.
 *
 * @package torre-alpine
 */

get_header();
?>
<main class="site-main">
	<div class="notfound">
		<h1>404</h1>
		<p style="color:var(--text-muted);margin-bottom:24px;"><?php esc_html_e( 'Strani žal ni mogoče najti.', 'torre-alpine' ); ?></p>
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Nazaj na domačo stran', 'torre-alpine' ); ?></a>
	</div>
</main>
<?php
get_footer();
