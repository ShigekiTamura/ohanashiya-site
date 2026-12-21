<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'en' => 'NEWS', 'title' => get_the_title(), 'sub' => get_the_date( 'Y.n.j' ) ) );
	?>
	<div class="section"><div class="wrap content-narrow">
		<nav class="breadcrumb" aria-label="現在地" style="padding-top:0;margin-bottom:18px"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップ</a> ＞ <a href="<?php echo esc_url( ohb_page_url( 'oshirase' ) ); ?>">お知らせ</a></nav>
		<article class="prose"><?php the_content(); ?></article>
		<p class="more"><a class="btn btn--goldline" href="<?php echo esc_url( ohb_page_url( 'oshirase' ) ); ?>">お知らせの一覧へ</a></p>
	</div></div>
	<?php
endwhile;
get_footer();
