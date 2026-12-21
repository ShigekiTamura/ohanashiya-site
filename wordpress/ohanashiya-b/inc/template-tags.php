<?php
/**
 * テンプレートで使う関数。
 */
defined( 'ABSPATH' ) || exit;

/** 設定を取得（プラグインが無いときは空）。 */
function ohb_opt( $key, $default = '' ) {
	return function_exists( 'oh_opt' ) ? oh_opt( $key, $default ) : $default;
}
function ohb_rows( $key ) {
	$v = ohb_opt( $key, array() );
	return is_array( $v ) ? array_values( array_filter( $v ) ) : array();
}

/** 改行を <br> に。 */
function ohb_nl( $text ) {
	return nl2br( esc_html( $text ), false );
}

/** 星3つ。 */
function ohb_stars() {
	return '<span class="stars" aria-hidden="true"><span>★</span><span>★</span><span>★</span></span>';
}

/** セクション見出し。 */
function ohb_sec_head( $en, $ja, $sub = '', $tag = 'h2' ) {
	$out  = '<div class="sec-head reveal">' . ohb_stars();
	$out .= '<p class="sec-head__en">' . esc_html( $en ) . '</p>';
	$out .= '<' . $tag . '>' . ohb_nl( $ja ) . '</' . $tag . '>';
	$out .= '<span class="sec-head__line" aria-hidden="true"></span>';
	if ( $sub ) {
		$out .= '<p class="sec-head__sub">' . esc_html( $sub ) . '</p>';
	}
	return $out . '</div>';
}

/** 画像（ID）を出す。なければ空。 */
function ohb_image( $id, $size = 'large', $attr = array() ) {
	return $id ? wp_get_attachment_image( (int) $id, $size, false, $attr ) : '';
}

/** 幕のSVG。 */
function ohb_curtain_svg( $side = 'l' ) {
	return '<svg class="hero__curtain hero__curtain--' . esc_attr( $side ) . '" viewBox="0 0 200 600" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 0H200Q120 300 150 600H0Z" fill="#9E1B32"/><path d="M48 0Q98 300 66 600M104 0Q146 300 112 600M156 0Q174 300 146 600" stroke="#7A1426" stroke-width="12" fill="none"/><path d="M0 0H200Q120 300 150 600H0Z" fill="url(#ohbShade)" opacity=".35"/><defs><linearGradient id="ohbShade" x1="0" x2="1"><stop offset="0" stop-color="#000" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".6"/></linearGradient></defs></svg>';
}

/** 種類のバッジ。 */
function ohb_type_badge( $term ) {
	if ( ! $term ) {
		return '';
	}
	return '<span class="badge badge--' . esc_attr( $term->slug ) . '">' . esc_html( $term->name ) . '</span>';
}

/** 活動記録の一覧用の写真ID。 */
function ohb_katsudo_thumb_id( $post_id ) {
	$id = get_post_thumbnail_id( $post_id );
	if ( ! $id && function_exists( 'oh_katsudo_meta' ) ) {
		$g  = oh_katsudo_meta( $post_id )['gallery'];
		$id = $g ? $g[0] : 0;
	}
	return $id;
}

/** 活動記録のメタ（プラグイン無しでも動くように）。 */
function ohb_meta( $post_id ) {
	return function_exists( 'oh_katsudo_meta' ) ? oh_katsudo_meta( $post_id ) : array( 'date' => '', 'fy' => 0, 'place' => '', 'program' => '', 'audience' => '', 'video' => '', 'instagram' => '', 'gallery' => array(), 'type' => null );
}
function ohb_date( $date, $weekday = false ) {
	return function_exists( 'oh_format_date' ) ? oh_format_date( $date, $weekday ) : $date;
}

/** 固定ページのURL（スラッグから）。 */
function ohb_page_url( $slug, $fallback_hash = '' ) {
	$p = get_page_by_path( $slug );
	if ( $p && 'publish' === $p->post_status ) {
		return get_permalink( $p );
	}
	return home_url( '/' . ( $fallback_hash ? '#' . $fallback_hash : '' ) );
}

/** メニュー（未設定のときの代わり）。 */
function ohb_menu_fallback() {
	$items = array(
		array( ohb_page_url( 'about', 'about' ), 'おはなし屋について' ),
		array( get_post_type_archive_link( 'katsudo' ) ? get_post_type_archive_link( 'katsudo' ) : home_url( '/#activity' ), '活動記録' ),
		array( ohb_page_url( 'ayumi', 'history' ), 'あゆみ' ),
		array( ohb_page_url( 'movie', 'movie' ), '動画' ),
		array( ohb_page_url( 'oshirase' ), 'お知らせ' ),
	);
	echo '<ul>';
	foreach ( $items as $it ) {
		echo '<li><a href="' . esc_url( $it[0] ) . '">' . esc_html( $it[1] ) . '</a></li>';
	}
	echo '</ul>';
}

/** 動画ページへのリンク先。 */
function ohb_movie_url() {
	return ohb_page_url( 'movie', 'movie' );
}

/** 募集ページへのリンク先。 */
function ohb_member_url() {
	return ohb_page_url( 'member', 'join' );
}
