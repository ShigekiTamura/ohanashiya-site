<?php
defined( 'ABSPATH' ) || exit;
$q = new WP_Query( array(
	'post_type'      => 'katsudo',
	'posts_per_page' => 3,
	'meta_key'       => '_oh_date',
	'orderby'        => 'meta_value',
	'order'          => 'DESC',
	'no_found_rows'  => true,
) );
if ( ! $q->have_posts() ) {
	return;
}
?>
<section class="section" id="activity" aria-labelledby="activity-title">
	<div class="wrap">
		<?php echo ohb_sec_head( 'PERFORMANCES', '活動記録', '公演や出張イベントの記録です。日々のようすは Instagram でもお届けしています。' ); // phpcs:ignore ?>
		<div class="k-cards reveal-stagger">
			<?php while ( $q->have_posts() ) : $q->the_post(); get_template_part( 'template-parts/card-katsudo' ); endwhile; wp_reset_postdata(); ?>
		</div>
		<p class="swipe-hint" aria-hidden="true">← 横にスワイプ →</p>
		<p class="more"><a class="btn btn--goldline" href="<?php echo esc_url( get_post_type_archive_link( 'katsudo' ) ); ?>">活動記録をもっと見る →</a></p>
	</div>
</section>
