<?php
/**
 * 活動記録（投稿タイプ）と種類（タクソノミー）。
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'oh_register_content_types' );
function oh_register_content_types() {
	register_post_type( 'katsudo', array(
		'labels'        => array(
			'name'               => '活動記録',
			'singular_name'      => '活動記録',
			'menu_name'          => '活動記録',
			'add_new'            => '新しく書く',
			'add_new_item'       => '活動記録を書く',
			'edit_item'          => '活動記録を編集',
			'new_item'           => '新しい活動記録',
			'view_item'          => '活動記録を見る',
			'search_items'       => '活動記録を探す',
			'not_found'          => '活動記録はまだありません',
			'not_found_in_trash' => 'ゴミ箱に活動記録はありません',
			'all_items'          => '活動記録の一覧',
			'featured_image'     => 'いちばん大きく出す写真',
			'set_featured_image' => '写真を選ぶ',
			'remove_featured_image' => '写真を外す',
		),
		'public'        => true,
		'has_archive'   => 'katsudo',
		'rewrite'       => array( 'slug' => 'katsudo', 'with_front' => false ),
		'menu_position' => 4,
		'menu_icon'     => 'dashicons-tickets-alt',
		'supports'      => array( 'title', 'editor', 'thumbnail', 'revisions' ),
		'show_in_rest'  => true,
		'capability_type' => 'post',
	) );

	register_taxonomy( 'katsudo_type', 'katsudo', array(
		'labels'            => array(
			'name'          => '活動の種類',
			'singular_name' => '活動の種類',
			'menu_name'     => '活動の種類',
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'meta_box_cb'       => false, // 入力欄は独自のラジオボタンで表示
		'rewrite'           => array( 'slug' => 'katsudo-type', 'with_front' => false ),
	) );
}

/** 種類の初期項目。 */
function oh_ensure_types() {
	$types = array( 'koen' => '公演', 'shucchou' => '出張', 'asa' => '朝の読み聞かせ' );
	foreach ( $types as $slug => $name ) {
		if ( ! term_exists( $slug, 'katsudo_type' ) ) {
			wp_insert_term( $name, 'katsudo_type', array( 'slug' => $slug ) );
		}
	}
}
add_action( 'init', function () {
	if ( ! get_option( 'oh_types_ready' ) ) {
		oh_ensure_types();
		update_option( 'oh_types_ready', 1 );
	}
}, 20 );

/** 活動記録は書きやすい簡易エディター（クラシック）で編集する。 */
// 活動記録とお知らせは、メンバーが迷わないよう「タイトル＋本文」のシンプルな編集画面にする。
add_filter( 'use_block_editor_for_post_type', function ( $use, $post_type ) {
	return in_array( $post_type, array( 'katsudo', 'post' ), true ) ? false : $use;
}, 10, 2 );

/** 一覧ページ：年度・種類で絞り込み、活動日の新しい順に並べる。 */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( 'katsudo' ) || $q->is_tax( 'katsudo_type' ) ) {
		$q->set( 'meta_key', '_oh_date' );
		$q->set( 'orderby', array( 'meta_value' => 'DESC', 'date' => 'DESC' ) );
		$q->set( 'posts_per_page', 12 );
		$fy = isset( $_GET['nendo'] ) ? absint( $_GET['nendo'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
		if ( $fy ) {
			$q->set( 'meta_query', array( array(
				'key'     => '_oh_date',
				'value'   => array( $fy . '-04-01', ( $fy + 1 ) . '-03-31' ),
				'compare' => 'BETWEEN',
				'type'    => 'DATE',
			) ) );
		}
		$type = isset( $_GET['shurui'] ) ? sanitize_key( wp_unslash( $_GET['shurui'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( $type && ! $q->is_tax( 'katsudo_type' ) ) {
			$q->set( 'tax_query', array( array( 'taxonomy' => 'katsudo_type', 'field' => 'slug', 'terms' => $type ) ) );
		}
	}
} );

/** コメント機能はサイト全体で使わない。 */
add_action( 'init', function () {
	foreach ( get_post_types() as $pt ) {
		if ( post_type_supports( $pt, 'comments' ) ) {
			remove_post_type_support( $pt, 'comments' );
			remove_post_type_support( $pt, 'trackbacks' );
		}
	}
}, 100 );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );
