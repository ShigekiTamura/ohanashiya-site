<?php
/**
 * ログイン画面をおはなし屋の見た目に。
 */
defined( 'ABSPATH' ) || exit;

add_action( 'login_enqueue_scripts', function () {
	wp_enqueue_style( 'oh-login', OH_CORE_URL . 'assets/login.css', array(), OH_CORE_VERSION );
	$logo = OH_CORE_URL . 'assets/logo.png';
	wp_add_inline_style( 'oh-login', '.login h1 a{background-image:url(' . esc_url( $logo ) . ')}' );
} );
add_filter( 'login_headerurl', function () {
	return home_url( '/' );
} );
add_filter( 'login_headertext', function () {
	return get_bloginfo( 'name' );
} );
add_filter( 'login_message', function ( $m ) {
	if ( empty( $m ) ) {
		$m = '<p class="message oh-login-msg">ホームページの管理画面です。<br>メンバーの方は、配られたユーザー名とパスワードでログインしてください。</p>';
	}
	return $m;
} );
/** 言語切り替えのプルダウンは出さない。 */
add_filter( 'login_display_language_dropdown', '__return_false' );
