<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero' );
	?>
	<div class="section"><div class="wrap content-narrow"><article class="prose"><?php the_content(); ?></article></div></div>
	<?php
endwhile;
get_footer();
