<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'en' => 'ABOUT', 'sub' => '江別中央小学校を拠点に、物語を届けています。' ) );
	if ( trim( get_the_content() ) ) :
		?>
		<div class="section" style="padding-bottom:0"><div class="wrap content-narrow"><div class="prose reveal"><?php the_content(); ?></div></div></div>
		<?php
	endif;
endwhile;
get_template_part( 'template-parts/section-about', null, array( 'heading' => true ) );
get_template_part( 'template-parts/section-year' );
get_template_part( 'template-parts/section-org' );
get_footer();
