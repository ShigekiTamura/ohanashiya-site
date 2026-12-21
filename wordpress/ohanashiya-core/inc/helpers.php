<?php
/**
 * テーマから使う関数。
 */
defined( 'ABSPATH' ) || exit;

/** 設定をまとめて取得（初期値とマージ）。 */
function oh_get_settings() {
	static $cache = null;
	if ( null === $cache ) {
		$saved = get_option( 'ohanashiya_settings', array() );
		$cache = wp_parse_args( is_array( $saved ) ? $saved : array(), oh_default_settings() );
	}
	return $cache;
}

/** 設定を1つ取得。 */
function oh_opt( $key, $fallback = '' ) {
	$s = oh_get_settings();
	return ( isset( $s[ $key ] ) && '' !== $s[ $key ] ) ? $s[ $key ] : $fallback;
}

/** 日付（Y-m-d）から年度（4月はじまり）を返す。 */
function oh_fiscal_year( $date ) {
	$ts = strtotime( $date );
	if ( ! $ts ) {
		return 0;
	}
	$y = (int) gmdate( 'Y', $ts );
	return ( (int) gmdate( 'n', $ts ) >= 4 ) ? $y : $y - 1;
}

/** 活動記録のメタをまとめて取得。 */
function oh_katsudo_meta( $post_id ) {
	$date = get_post_meta( $post_id, '_oh_date', true );
	$gallery = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, '_oh_gallery', true ) ) ) );
	$terms = get_the_terms( $post_id, 'katsudo_type' );
	return array(
		'date'      => $date,
		'fy'        => $date ? oh_fiscal_year( $date ) : 0,
		'place'     => get_post_meta( $post_id, '_oh_place', true ),
		'program'   => get_post_meta( $post_id, '_oh_program', true ),
		'audience'  => get_post_meta( $post_id, '_oh_audience', true ),
		'video'     => get_post_meta( $post_id, '_oh_video', true ),
		'instagram' => get_post_meta( $post_id, '_oh_instagram', true ),
		'gallery'   => $gallery,
		'type'      => ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null,
	);
}

/** 日付を「2026.10.14（水）」の形に。 */
function oh_format_date( $date, $with_weekday = false ) {
	$ts = strtotime( $date );
	if ( ! $ts ) {
		return '';
	}
	$out = gmdate( 'Y.n.j', $ts );
	if ( $with_weekday ) {
		$w   = array( '日', '月', '火', '水', '木', '金', '土' );
		$out .= '（' . $w[ (int) gmdate( 'w', $ts ) ] . '）';
	}
	return $out;
}

/** 活動記録がある年度の一覧（新しい順）。 */
function oh_katsudo_years() {
	global $wpdb;
	$dates = $wpdb->get_col( $wpdb->prepare(
		"SELECT pm.meta_value FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
		 WHERE pm.meta_key = %s AND p.post_type = %s AND p.post_status = 'publish'",
		'_oh_date',
		'katsudo'
	) );
	$years = array();
	foreach ( $dates as $d ) {
		$fy = oh_fiscal_year( $d );
		if ( $fy ) {
			$years[ $fy ] = true;
		}
	}
	krsort( $years );
	return array_keys( $years );
}
