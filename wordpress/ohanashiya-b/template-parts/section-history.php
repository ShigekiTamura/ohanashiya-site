<?php
defined( 'ABSPATH' ) || exit;
$rows    = ohb_rows( 'history_rows' );
$heading = isset( $args['heading'] ) ? $args['heading'] : true;
$link    = isset( $args['link'] ) ? $args['link'] : true;
?>
<section class="section section--alt" id="history" aria-labelledby="history-title">
	<div class="wrap history">
		<?php if ( $heading ) : ?>
			<div class="sec-head reveal" style="margin-bottom:0"><?php echo ohb_stars(); // phpcs:ignore ?><p class="sec-head__en">HISTORY</p><h2 id="history-title"><?php echo esc_html( ohb_opt( 'history_title' ) ); ?></h2><span class="sec-head__line" aria-hidden="true"></span></div>
		<?php else : ?>
			<h2 id="history-title" class="screen-reader-text"><?php echo esc_html( ohb_opt( 'history_title' ) ); ?></h2>
		<?php endif; ?>
		<div class="history__top">
			<figure class="quote reveal" style="margin:0">
				<span class="quote__label">はじまりの言葉</span>
				<blockquote class="quote__text" style="margin:0">「<?php echo esc_html( ohb_opt( 'history_quote' ) ); ?>」</blockquote>
				<figcaption class="quote__by">― <?php echo esc_html( ohb_opt( 'history_quote_by' ) ); ?></figcaption>
			</figure>
			<p class="history__intro reveal"><?php echo esc_html( ohb_opt( 'history_intro' ) ); ?></p>
		</div>
		<?php if ( $rows ) : ?>
		<ol class="timeline">
			<?php foreach ( $rows as $r ) : ?>
				<li class="tl reveal">
					<p class="tl__year<?php echo preg_match( '/^\d+$/', $r['year'] ) ? '' : ' is-word'; ?>"><?php echo esc_html( $r['year'] ); ?></p>
					<h3><?php echo esc_html( $r['title'] ); ?></h3>
					<p><?php echo esc_html( $r['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
		<?php endif; ?>
		<p class="history__close reveal"><?php echo esc_html( ohb_opt( 'history_close' ) ); ?></p>
		<?php if ( $link ) : ?><p class="more" style="margin-top:0"><a href="<?php echo esc_url( ohb_page_url( 'ayumi', 'history' ) ); ?>">あゆみをくわしく読む →</a></p><?php endif; ?>
	</div>
</section>
