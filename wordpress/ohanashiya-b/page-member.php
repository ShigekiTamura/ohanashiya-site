<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'en' => 'MEMBER WANTED', 'sub' => '地域のどなたでも参加できます。' ) );
	get_template_part( 'template-parts/section-join', null, array( 'tag' => 'h2' ) );
	if ( trim( get_the_content() ) ) :
		?>
		<div class="section"><div class="wrap content-narrow"><div class="prose"><?php the_content(); ?></div></div></div>
		<?php
	endif;
endwhile;
get_footer();
