<?php
defined( 'ABSPATH' ) || exit;
get_header();
$base    = get_post_type_archive_link( 'katsudo' );
$cur_fy  = isset( $_GET['nendo'] ) ? absint( $_GET['nendo'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
$cur_ty  = is_tax( 'katsudo_type' ) ? get_queried_object()->slug : ( isset( $_GET['shurui'] ) ? sanitize_key( wp_unslash( $_GET['shurui'] ) ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification
$years   = function_exists( 'oh_katsudo_years' ) ? oh_katsudo_years() : array();
$types   = get_terms( array( 'taxonomy' => 'katsudo_type', 'hide_empty' => false ) );
$link    = function ( $fy, $ty ) use ( $base ) {
	return esc_url( add_query_arg( array_filter( array( 'nendo' => $fy ? $fy : null, 'shurui' => $ty ? $ty : null ) ), $base ) );
};
get_template_part( 'template-parts/page-hero', null, array( 'en' => 'PERFORMANCES', 'title' => '活動記録', 'sub' => '公演や出張イベントの記録です。日々のようすは Instagram でもお届けしています。' ) );
?>
<div class="section" style="padding-top:28px"><div class="wrap">
	<nav class="filters" aria-label="絞り込み">
		<div class="filters__row"><span class="filters__label">年度</span>
			<a class="chip<?php echo $cur_fy ? '' : ' is-on'; ?>" href="<?php echo $link( 0, $cur_ty ); // phpcs:ignore ?>">すべて</a>
			<?php foreach ( $years as $y ) : ?><a class="chip<?php echo $cur_fy === $y ? ' is-on' : ''; ?>" href="<?php echo $link( $y, $cur_ty ); // phpcs:ignore ?>"><?php echo esc_html( $y ); ?>年度</a><?php endforeach; ?>
		</div>
		<div class="filters__row"><span class="filters__label">種類</span>
			<a class="chip<?php echo $cur_ty ? '' : ' is-on'; ?>" href="<?php echo $link( $cur_fy, '' ); // phpcs:ignore ?>">すべて</a>
			<?php if ( ! is_wp_error( $types ) ) : foreach ( $types as $t ) : ?><a class="chip<?php echo $cur_ty === $t->slug ? ' is-on' : ''; ?>" href="<?php echo $link( $cur_fy, $t->slug ); // phpcs:ignore ?>"><?php echo esc_html( $t->name ); ?></a><?php endforeach; endif; ?>
		</div>
	</nav>
	<?php if ( have_posts() ) : ?>
		<?php
		$groups = array();
		while ( have_posts() ) {
			the_post();
			$m = ohb_meta( get_the_ID() );
			$groups[ $m['fy'] ][] = get_the_ID();
		}
		foreach ( $groups as $fy => $ids ) :
			?>
			<section class="fy-group">
				<h2 class="fy-group__h reveal"><?php echo $fy ? esc_html( $fy . '年度' ) : 'その他'; ?></h2>
				<ul class="k-list reveal-stagger">
					<?php foreach ( $ids as $id ) { global $post; $post = get_post( $id ); setup_postdata( $post ); get_template_part( 'template-parts/row-katsudo' ); } wp_reset_postdata(); // phpcs:ignore ?>
				</ul>
			</section>
		<?php endforeach; ?>
		<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '←', 'next_text' => '→' ) ); ?>
	<?php else : ?>
		<p class="empty">この条件の活動記録はありません。</p>
	<?php endif; ?>
</div></div>
<?php
get_footer();
