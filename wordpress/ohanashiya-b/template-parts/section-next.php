<?php
defined( 'ABSPATH' ) || exit;
if ( ! ohb_opt( 'next_enabled', 0 ) || ! ohb_opt( 'next_title' ) ) {
	return;
}
$date = ohb_opt( 'next_date' );
$note = ohb_opt( 'next_note' );
?>
<div class="ticket-wrap">
	<a class="ticket reveal" href="<?php echo esc_url( ohb_page_url( 'oshirase' ) ); ?>">
		<span class="ticket__stub" aria-hidden="true">次の公演</span>
		<span class="ticket__body">
			<span class="screen-reader-text">次の公演：</span>
			<span class="ticket__title"><?php echo esc_html( ohb_opt( 'next_title' ) ); ?></span>
			<span class="ticket__date"><?php echo esc_html( trim( ohb_date( $date, true ) . '　' . ohb_opt( 'next_place' ) . ( $note ? '（' . $note . '）' : '' ) ) ); ?></span>
			<span class="ticket__more">お知らせ一覧 →</span>
		</span>
	</a>
</div>
