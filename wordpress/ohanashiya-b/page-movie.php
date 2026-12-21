<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'en' => 'NOW SHOWING', 'sub' => '手づくりの舞台のようすを、動画でご覧ください。' ) );
	get_template_part( 'template-parts/section-movie', null, array( 'heading' => false ) );
	if ( trim( get_the_content() ) ) :
		?>
		<div class="section"><div class="wrap content-narrow"><div class="prose"><?php the_content(); ?></div></div></div>
		<?php
	endif;
endwhile;
get_footer();
