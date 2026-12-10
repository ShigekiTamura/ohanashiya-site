<?php
/**
 * おはなし屋 テーマの機能
 *
 * @package ohanashiya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'OHANASHIYA_VERSION', '1.0.0' );

/**
 * テーマの基本設定。
 */
function ohanashiya_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_editor_style(
		array(
			'assets/fonts/zen-maru-gothic.css',
			'assets/css/theme.css',
		)
	);
}
add_action( 'after_setup_theme', 'ohanashiya_setup' );

/**
 * フォントとテーマ CSS を読み込む（外部 CDN は使わない）。
 */
function ohanashiya_enqueue_assets() {
	wp_enqueue_style(
		'ohanashiya-fonts',
		get_theme_file_uri( 'assets/fonts/zen-maru-gothic.css' ),
		array(),
		OHANASHIYA_VERSION
	);
	wp_enqueue_style(
		'ohanashiya-theme',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		OHANASHIYA_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'ohanashiya_enqueue_assets' );

/**
 * パターンのカテゴリを登録する。
 */
function ohanashiya_register_pattern_categories() {
	register_block_pattern_category(
		'ohanashiya',
		array(
			'label'       => __( 'おはなし屋', 'ohanashiya' ),
			'description' => __( 'おはなし屋サイト用のセクション', 'ohanashiya' ),
		)
	);
}
add_action( 'init', 'ohanashiya_register_pattern_categories' );

/**
 * ブロックスタイルを登録する。
 */
function ohanashiya_register_block_styles() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'ohanashiya-card',
			'label' => __( 'カード', 'ohanashiya' ),
		)
	);
	register_block_style(
		'core/image',
		array(
			'name'  => 'ohanashiya-photo',
			'label' => __( '写真フレーム', 'ohanashiya' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'ohanashiya-wave',
			'label' => __( '波の区切り', 'ohanashiya' ),
		)
	);
}
add_action( 'init', 'ohanashiya_register_block_styles' );

/**
 * テーマ同梱画像の URL を返す（パターン内で使う）。
 *
 * @param string $file assets/images 配下のファイル名。
 * @return string エスケープ済み URL。
 */
function ohanashiya_image( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}
