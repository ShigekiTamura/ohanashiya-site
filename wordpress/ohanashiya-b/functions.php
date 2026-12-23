<?php
/**
 * おはなし屋「開幕！劇場」テーマ
 */
defined( 'ABSPATH' ) || exit;

define( 'OHB_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/template-tags.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_image_size( 'ohb-card', 720, 540, true );
	add_image_size( 'ohb-wide', 1600, 900, true );
	register_nav_menus( array(
		'primary' => 'メインメニュー（ヘッダー）',
		'footer'  => 'フッターメニュー',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ohb-fonts', get_theme_file_uri( 'assets/css/fonts.css' ), array(), (string) filemtime( get_theme_file_path( 'assets/css/fonts.css' ) ) );
	wp_enqueue_style( 'ohb-main', get_theme_file_uri( 'assets/css/main.css' ), array( 'ohb-fonts' ), (string) filemtime( get_theme_file_path( 'assets/css/main.css' ) ) );
	wp_enqueue_script( 'ohb-main', get_theme_file_uri( 'assets/js/main.js' ), array(), (string) filemtime( get_theme_file_path( 'assets/js/main.js' ) ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	// 使わない標準スタイルは読み込まない（表示を速く）
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}, 20 );

/** JSが動く環境だけで演出用のクラスを付ける（表示のチラつき防止）。 */
add_action( 'wp_head', function () {
	echo "<script>document.documentElement.classList.add('js');</script>\n";
	echo '<meta name="theme-color" content="#120E22">' . "\n";
}, 1 );

/** ファビコン（サイトアイコンが未設定のとき）。 */
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( get_theme_file_uri( 'assets/img/logo-circle.png' ) ) . '">' . "\n";
	}
} );

/** 検索エンジン・SNS向けの説明文と画像。 */
add_action( 'wp_head', function () {
	$desc = get_bloginfo( 'description' );
	if ( is_singular() && has_excerpt() ) {
		$desc = get_the_excerpt();
	} elseif ( is_singular( 'katsudo' ) ) {
		$desc = wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', get_queried_object_id() ) ), 60, '…' );
	} elseif ( is_front_page() ) {
		$desc = '2003年から江別中央小学校を拠点に、朝の読み聞かせと手づくりの人形劇・大型ペープサートで子どもたちに物語を届けている地域ボランティア団体です。メンバー募集中。';
	}
	$img = get_theme_file_uri( 'assets/img/ogp.jpg' );
	if ( is_singular() && has_post_thumbnail() ) {
		$img = get_the_post_thumbnail_url( null, 'ohb-wide' );
	}
	$title = wp_get_document_title();
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $img ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_front_page() ? 'website' : 'article' );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( is_singular() ? get_permalink() : home_url( add_query_arg( array() ) ) ) );
	echo '<meta property="og:locale" content="ja_JP">' . "\n" . '<meta name="twitter:card" content="summary_large_image">' . "\n";
}, 5 );

/** タイトルの区切り。 */
add_filter( 'document_title_separator', function () {
	return '｜';
} );

/** 管理機能プラグインが無効のときに知らせる。 */
add_action( 'admin_notices', function () {
	if ( ! function_exists( 'oh_get_settings' ) && current_user_can( 'activate_plugins' ) ) {
		echo '<div class="notice notice-warning"><p>テーマ「開幕！劇場」は、プラグイン「おはなし屋 管理機能」と一緒に使います。プラグインを有効にしてください。</p></div>';
	}
} );

/** 抜粋の長さ。 */
add_filter( 'excerpt_length', function () {
	return 60;
} );
add_filter( 'excerpt_more', function () {
	return '…';
} );

/** <head> から、このサイトで使わない出力（API の案内・バージョン表記・絵文字スクリプトなど）を外す。 */
add_action( 'after_setup_theme', function () {
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'template_redirect', 'rest_output_link_header', 11 );
} );
