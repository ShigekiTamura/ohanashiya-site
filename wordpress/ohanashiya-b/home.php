<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/page-hero', null, array( 'en' => 'NEWS', 'title' => 'お知らせ', 'sub' => '公演の予定や、メンバー募集のお知らせです。' ) );
?>
<div class="section"><div class="wrap content-narrow">
	<?php if ( have_posts() ) : ?>
		<ul class="news-list reveal-stagger">
			<?php while ( have_posts() ) : the_post(); ?>
				<li><a href="<?php the_permalink(); ?>"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.n.j' ) ); ?></time><span class="news-list__t"><?php the_title(); ?></span></a></li>
			<?php endwhile; ?>
		</ul>
		<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '←', 'next_text' => '→' ) ); ?>
	<?php else : ?>
		<p class="empty">お知らせはまだありません。</p>
	<?php endif; ?>
</div></div>
<?php
get_footer();
