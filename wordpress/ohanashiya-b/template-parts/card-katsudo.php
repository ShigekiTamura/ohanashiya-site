<?php
defined( 'ABSPATH' ) || exit;
$m     = ohb_meta( get_the_ID() );
$thumb = ohb_katsudo_thumb_id( get_the_ID() );
?>
<a class="k-card" href="<?php the_permalink(); ?>">
	<div class="k-card__img">
		<?php echo $thumb ? ohb_image( $thumb, 'ohb-card', array( 'loading' => 'lazy' ) ) : ''; // phpcs:ignore ?>
		<?php if ( $m['type'] ) : ?><span class="k-card__badge"><?php echo ohb_type_badge( $m['type'] ); // phpcs:ignore ?></span><?php endif; ?>
	</div>
	<div class="k-card__body">
		<span class="k-card__date"><?php echo esc_html( ohb_date( $m['date'] ) . ( $m['place'] ? '　' . $m['place'] : '' ) ); ?></span>
		<span class="k-card__title"><?php the_title(); ?></span>
		<?php if ( $m['program'] ) : ?><span class="k-card__prog">演目：<?php echo esc_html( $m['program'] ); ?></span><?php endif; ?>
	</div>
</a>
