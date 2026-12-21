<?php
defined( 'ABSPATH' ) || exit;
$en  = $args['en'] ?? '';
$ttl = $args['title'] ?? get_the_title();
$sub = $args['sub'] ?? '';
?>
<div class="valance" aria-hidden="true"></div>
<section class="page-hero">
	<?php echo ohb_curtain_svg( 'l' ) . ohb_curtain_svg( 'r' ); // phpcs:ignore ?>
	<div class="wrap" style="position:relative;z-index:2">
		<?php if ( $en ) : ?><p class="page-hero__en"><?php echo esc_html( $en ); ?></p><?php endif; ?>
		<h1><?php echo esc_html( $ttl ); ?></h1>
		<?php if ( $sub ) : ?><p><?php echo esc_html( $sub ); ?></p><?php endif; ?>
	</div>
</section>
