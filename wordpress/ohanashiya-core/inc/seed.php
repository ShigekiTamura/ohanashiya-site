<?php
/**
 * 初期データの読み込み（固定ページ・メニュー・活動記録・写真・動画）。最初の1回だけ使う。
 */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_oh_seed', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'oh_seed' ) ) {
		wp_die( 'この操作はできません。' );
	}
	$result = oh_run_seed();
	wp_safe_redirect( admin_url( 'admin.php?page=oh-home&seeded=' . ( $result ? 1 : 0 ) ) );
	exit;
} );

add_action( 'admin_notices', function () {
	if ( isset( $_GET['seeded'] ) && '1' === $_GET['seeded'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success"><p>初期データを読み込みました。「サイトを見る」で確認してください。日付が未確認の活動記録は「下書き」で入っています。</p></div>';
	}
} );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'ohanashiya seed', function () {
		$ok = oh_run_seed();
		$ok ? WP_CLI::success( '初期データを読み込みました。' ) : WP_CLI::warning( 'すでに読み込み済みです。' );
	} );
}

/** プラグイン内の seed フォルダのファイルをメディアに登録。 */
function oh_seed_media( $file, $title, $alt = '' ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$src = OH_CORE_DIR . 'seed/' . $file;
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	$tmp = wp_tempnam( $file );
	copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, $title );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore
		return 0;
	}
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return (int) $id;
}

function oh_seed_page( $slug, $title, $content = '', $order = 0 ) {
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	if ( $existing ) {
		$update = array( 'ID' => $existing->ID, 'post_status' => 'publish', 'post_title' => $title, 'menu_order' => $order );
		if ( $content ) {
			$update['post_content'] = $content;
		}
		wp_update_post( $update );
		return $existing->ID;
	}
	return (int) wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_content' => $content,
		'menu_order'   => $order,
	) );
}

function oh_run_seed() {
	if ( get_option( 'oh_seeded' ) ) {
		return false;
	}
	@set_time_limit( 300 ); // phpcs:ignore
	oh_ensure_types();

	// WordPress が最初に作るサンプル（「Hello world!」「Sample Page」）は、手を加えていなければ削除する。
	foreach ( array( array( 1, 'post' ), array( 2, 'page' ) ) as $sample ) {
		$sp = get_post( $sample[0] );
		if ( $sp && $sample[1] === $sp->post_type && $sp->post_date === $sp->post_modified && 'privacy-policy' !== $sp->post_name ) {
			wp_delete_post( $sp->ID, true );
		}
	}

	// 写真と動画
	$img = array(
		'main'       => oh_seed_media( 'stage-main.jpg', '大型ペープサートの舞台', 'おはなし屋の大型ペープサート公演の舞台' ),
		'moon'       => oh_seed_media( 'stage-moon.jpg', 'ペープサートの舞台（月夜のお城）', '卒業を祝う会のペープサート公演。月夜のお城の背景' ),
		'restaurant' => oh_seed_media( 'stage-restaurant.jpg', '人形劇『注文の多い料理店』', '人形劇『注文の多い料理店』の舞台' ),
		'paper'      => oh_seed_media( 'stage-paper.jpg', '大イベント2026のペープサート', '大イベント2026のペープサートの場面' ),
		'kumo'       => oh_seed_media( 'stage-kumo.jpg', 'ペープサート『蜘蛛の糸』', 'ペープサート『蜘蛛の糸』の場面' ),
		'wakaba1'    => oh_seed_media( 'wakaba-1.jpg', 'わかば幼稚園公演1', 'わかば幼稚園での人形劇『ごめんねともだち』' ),
		'wakaba2'    => oh_seed_media( 'wakaba-2.jpg', 'わかば幼稚園公演2', 'わかば幼稚園での人形劇『ごめんねともだち』の場面' ),
		'ichinen1'   => oh_seed_media( 'ichinen-1.jpg', '1年生を迎える会1', '1年生を迎える会のようす' ),
		'ichinen2'   => oh_seed_media( 'ichinen-2.jpg', '1年生を迎える会2', '1年生を迎える会の会場のようす' ),
	);
	$poster = oh_seed_media( 'ohanashiya-digest-poster.jpg', 'ダイジェスト動画の表紙', '人形劇『注文の多い料理店』の森の場面' );
	$video  = oh_seed_media( 'ohanashiya-digest.mp4', 'おはなし屋ダイジェスト' );

	// 固定ページ
	$pages = array(
		'top'      => oh_seed_page( 'top', 'トップ', '', 0 ),
		'about'    => oh_seed_page( 'about', 'おはなし屋について', "<p>地域ボランティア 中央小おはなし屋は、江別市立江別中央小学校を拠点に、朝の読み聞かせと、手づくりの人形劇・大型ペープサートで子どもたちに物語を届けている地域ボランティア団体です。</p>", 1 ),
		'ayumi'    => oh_seed_page( 'ayumi', 'あゆみ', '', 2 ),
		'movie'    => oh_seed_page( 'movie', '動画', '', 3 ),
		'member'   => oh_seed_page( 'member', 'メンバー募集', '', 4 ),
		'irai'     => oh_seed_page( 'irai', '公演のご依頼', "<p>おはなし屋への公演・おはなし会のご依頼は、江別市社会福祉協議会 ボランティアセンターが窓口です。ボランティアセンターへお問い合わせください。</p>", 5 ),
		'oshirase' => oh_seed_page( 'oshirase', 'お知らせ', '', 6 ),
		'privacy'  => oh_seed_page( 'privacy-policy', 'プライバシーポリシー', oh_seed_privacy_text(), 7 ),
	);
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pages['top'] );
	update_option( 'page_for_posts', $pages['oshirase'] );
	update_option( 'wp_page_for_privacy_policy', $pages['privacy'] );

	// メニュー
	oh_seed_menu( 'primary', 'メインメニュー', array(
		array( 'page', $pages['about'] ),
		array( 'archive', 'katsudo', '活動記録' ),
		array( 'page', $pages['ayumi'] ),
		array( 'page', $pages['movie'] ),
		array( 'page', $pages['oshirase'] ),
	) );
	oh_seed_menu( 'footer', 'フッターメニュー', array(
		array( 'page', $pages['about'] ),
		array( 'archive', 'katsudo', '活動記録' ),
		array( 'page', $pages['ayumi'] ),
		array( 'page', $pages['movie'] ),
		array( 'page', $pages['member'] ),
		array( 'page', $pages['oshirase'] ),
		array( 'page', $pages['irai'] ),
		array( 'page', $pages['privacy'] ),
	) );

	// 活動記録
	$posts = array(
		array( '開校50周年記念「おはなし屋大イベント」', '2026-10-14', 'koen', '江別中央小学校 体育館', '大型ペープサート「だんだんのみ」／人形劇「注文の多い料理店」', '全校児童', 'digest', array( $img['restaurant'], $img['paper'] ), '開校50周年を記念した大イベントで、大型ペープサート「だんだんのみ」と人形劇「注文の多い料理店」を上演しました。', 'publish' ),
		array( '1年生を迎える会', '2026-05-13', 'koen', '江別中央小学校 視聴覚室', 'クイズ・大型絵本・紙芝居', '1年生', '', array( $img['ichinen1'], $img['ichinen2'] ), '新しく入学した1年生を迎えて、クイズや大型絵本、紙芝居を楽しんでもらいました。', 'publish' ),
		array( 'わかば幼稚園で『ごめんねともだち』を上演', '2026-03-05', 'shucchou', '元江別わかば幼稚園', '人形劇「ごめんねともだち」', '', '', array( $img['wakaba1'], $img['wakaba2'] ), '元江別わかば幼稚園で、人形劇「ごめんねともだち」を上演しました。', 'publish' ),
		array( '6年生の卒業を祝う会', '2026-02-01', 'koen', '江別中央小学校 体育館', 'ペープサート「蜘蛛の糸」', '', '', array( $img['kumo'], $img['moon'] ), '6年生の卒業をお祝いして、ペープサート「蜘蛛の糸」を上演しました。【日付と報告文を確認してから公開してください】', 'draft' ),
	);
	foreach ( $posts as $p ) {
		$id = wp_insert_post( array( 'post_type' => 'katsudo', 'post_status' => $p[9], 'post_title' => $p[0], 'post_content' => '<p>' . $p[8] . '</p>' ) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_post_meta( $id, '_oh_date', $p[1] );
		update_post_meta( $id, '_oh_place', $p[3] );
		update_post_meta( $id, '_oh_program', $p[4] );
		update_post_meta( $id, '_oh_audience', $p[5] );
		update_post_meta( $id, '_oh_video', $p[6] );
		update_post_meta( $id, '_oh_gallery', implode( ',', array_filter( $p[7] ) ) );
		if ( ! empty( $p[7][0] ) ) {
			set_post_thumbnail( $id, $p[7][0] );
		}
		wp_set_object_terms( $id, array( $p[2] ), 'katsudo_type' );
		oh_katsudo_ascii_slug( $id );
	}

	// お知らせ
	wp_insert_post( array( 'post_type' => 'post', 'post_status' => 'publish', 'post_title' => 'ホームページを公開しました', 'post_content' => '<p>地域ボランティア 中央小おはなし屋のホームページを公開しました。公演や出張イベントの記録を、これから少しずつ載せていきます。日々のようすは Instagram でもお届けしています。</p>' ) );

	// 設定に写真と動画を登録
	$s = get_option( 'ohanashiya_settings', array() );
	$s = is_array( $s ) ? $s : array();
	$s['hero_image']   = $img['main'];
	$s['join_image']   = $img['ichinen2'];
	$s['video_id']     = $video;
	$s['video_poster'] = $poster;
	update_option( 'ohanashiya_settings', $s );

	update_option( 'blogdescription', '江別中央小学校の読み聞かせ・人形劇ボランティア' );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'default_ping_status', 'closed' );
	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/news/%post_id%/' );
	oh_register_content_types();
	$wp_rewrite->flush_rules( true );
	update_option( 'oh_seeded', time() );
	return true;
}

function oh_seed_menu( $location, $name, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return;
	}
	if ( ! $menu ) {
		foreach ( $items as $i => $it ) {
			if ( 'page' === $it[0] ) {
				wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-object-id' => $it[1], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish', 'menu-item-position' => $i + 1 ) );
			} else {
				wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $it[2], 'menu-item-object' => $it[1], 'menu-item-type' => 'post_type_archive', 'menu-item-status' => 'publish', 'menu-item-position' => $i + 1 ) );
			}
		}
	}
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

function oh_seed_privacy_text() {
	return '<h2>このサイトについて</h2><p>このサイトは、地域ボランティア 中央小おはなし屋（以下「当会」）が運営しています。</p>'
		. '<h2>写真・動画の掲載について</h2><p>サイトに掲載する写真や動画は、子どもの顔が分からないよう配慮しています。メンバーが写る写真は、本人の了解を得たものだけを掲載します。掲載している写真や動画について削除などのご希望がある場合は、当会までご連絡ください。速やかに対応します。</p>'
		. '<h2>お問い合わせの際の個人情報</h2><p>このサイトには入力フォームはありません。Instagram のメッセージなどでお問い合わせいただいた際のお名前や連絡先は、お問い合わせへの回答と、当会の活動のご案内にのみ使い、ご本人の同意なく第三者に提供することはありません。</p>'
		. '<h2>アクセス情報</h2><p>このサイトでは、アクセス解析や広告のためのクッキーは使用していません。</p>'
		. '<h2>改定</h2><p>この方針は、必要に応じて見直すことがあります。</p>';
}
