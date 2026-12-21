<?php
defined( 'ABSPATH' ) || exit;
$m     = ohb_meta( get_the_ID() );
$thumb = ohb_katsudo_thumb_id( get_the_ID() );
?>
<li>
	<a class="k-row" href="<?php the_permalink(); ?>">
		<?php echo $thumb ? ohb_image( $thumb, 'ohb-card', array( 'loading' => 'lazy' ) ) : '<span></span>'; // phpcs:ignore ?>
		<span class="k-row__body">
			<span class="k-row__top"><?php echo ohb_type_badge( $m['type'] ); // phpcs:ignore ?><?php if ( $m['video'] ) : ?><span class="k-row__video">▶ 動画あり</span><?php endif; ?></span>
			<span class="k-row__title"><?php the_title(); ?></span>
			<span class="k-row__meta"><?php echo esc_html( ohb_date( $m['date'] ) . ( $m['place'] ? '　' . $m['place'] : '' ) ); ?></span>
		</span>
	</a>
</li>
