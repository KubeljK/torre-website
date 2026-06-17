<?php
/**
 * Front page — assembles the one-page design from template parts.
 *
 * @package torre-alpine
 */

get_header();

get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/services' );
get_template_part( 'template-parts/cta' );
get_template_part( 'template-parts/about' );
get_template_part( 'template-parts/gallery' );
get_template_part( 'template-parts/blog' );
get_template_part( 'template-parts/contact' );

get_footer();
