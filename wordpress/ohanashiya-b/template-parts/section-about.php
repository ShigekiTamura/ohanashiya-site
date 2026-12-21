<?php
defined( 'ABSPATH' ) || exit;
$pillars = ohb_rows( 'pillars' );
$stats   = ohb_rows( 'stats' );
$acts    = array( '第一幕', '第二幕', '第三幕', '第四幕' );
$heading = isset( $args['heading'] ) ? $args['heading'] : true;
?>
<section class="section section--alt" id="about" aria-label="おはなし屋の活動">
	<div class="wrap">
		<?php if ( $heading ) { echo ohb_sec_head( 'ABOUT', 'おはなし屋の舞台' ); } // phpcs:ignore ?>
		<div class="pillars reveal-stagger">
			<?php foreach ( $pillars as $i => $p ) : ?>
				<div class="pillar sheet">
					<p class="pillar__no"><?php echo esc_html( $acts[ $i ] ?? '' ); ?></p>
					<h3><?php echo esc_html( $p['title'] ); ?></h3>
					<p><?php echo esc_html( $p['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( $stats ) : ?>
		<div class="stats reveal">
			<?php foreach ( $stats as $s ) : ?>
				<div class="stat"><p class="stat__num"><?php echo esc_html( $s['num'] ); ?></p><p class="stat__label"><?php echo esc_html( $s['label'] ); ?></p></div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</div>
</section>
