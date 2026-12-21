<?php
defined( 'ABSPATH' ) || exit;
$rows = ohb_rows( 'year_rows' );
if ( ! $rows ) {
	return;
}
?>
<section class="section" id="year" aria-labelledby="year-title">
	<div class="wrap season">
		<div class="season__intro reveal">
			<div class="sec-head"><?php echo ohb_stars(); // phpcs:ignore ?><p class="sec-head__en">SEASON PROGRAM</p><h2 id="year-title">おはなし屋の<br>1年の上演予定</h2><span class="sec-head__line" aria-hidden="true"></span></div>
			<p class="sec-head__sub" style="margin:0">学校の1年（4月はじまり）にあわせて活動しています。赤い印は、学校での公演です。</p>
			<?php if ( ohb_opt( 'every_month' ) ) : ?>
				<p class="every"><span class="every__tag">毎月</span><span><?php echo esc_html( ohb_opt( 'every_month' ) ); ?></span></p>
			<?php endif; ?>
		</div>
		<div class="program sheet reveal">
			<div class="program__head"><h3>上 演 予 定</h3><small>OHANASHIYA SEASON PROGRAM</small></div>
			<?php foreach ( $rows as $r ) : ?>
				<div class="program__row<?php echo ! empty( $r['show'] ) ? ' is-show' : ''; ?>">
					<span class="program__m"><?php echo esc_html( $r['month'] ); ?></span>
					<span><span class="program__t"><?php echo esc_html( $r['title'] ); ?></span><?php echo ! empty( $r['show'] ) ? '<span class="program__tag">公演</span>' : ''; ?><span class="program__d"><?php echo esc_html( $r['text'] ); ?></span></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
