<?php
/**
 * 専用の管理画面：おはなし屋ホーム、メニューの整理、メンバー用の権限、見た目。
 */
defined( 'ABSPATH' ) || exit;

/** メンバー用の権限（活動記録とお知らせを書ける・サイトの設定を変えられる）。 */
function oh_add_member_role() {
	$caps = array(
		'read'                   => true,
		'upload_files'           => true,
		'edit_posts'             => true,
		'edit_others_posts'      => true,
		'edit_published_posts'   => true,
		'publish_posts'          => true,
		'delete_posts'           => true,
		'delete_others_posts'    => true,
		'delete_published_posts' => true,
		'read_private_posts'     => true,
		'oh_manage_settings'     => true,
	);
	remove_role( 'ohanashiya_member' );
	add_role( 'ohanashiya_member', 'おはなし屋メンバー', $caps );
	$admin = get_role( 'administrator' );
	if ( $admin ) {
		$admin->add_cap( 'oh_manage_settings' );
	}
}
add_action( 'admin_init', function () {
	if ( get_option( 'oh_role_version' ) !== OH_CORE_VERSION ) {
		oh_add_member_role();
		update_option( 'oh_role_version', OH_CORE_VERSION );
	}
} );

/** 管理者かどうか（サイトの仕組みを触れる人）。 */
function oh_is_tech_admin() {
	return current_user_can( 'manage_options' );
}

/** 「投稿」を「お知らせ」と呼ぶ。 */
add_action( 'init', function () {
	$o = get_post_type_object( 'post' );
	if ( ! $o ) {
		return;
	}
	$l = $o->labels;
	$l->name = $l->menu_name = $l->name_admin_bar = 'お知らせ';
	$l->singular_name = 'お知らせ';
	$l->add_new = '新しく書く';
	$l->add_new_item = 'お知らせを書く';
	$l->edit_item = 'お知らせを編集';
	$l->all_items = 'お知らせの一覧';
	$l->not_found = 'お知らせはまだありません';
	$o->menu_icon = 'dashicons-megaphone';
}, 20 );

/** おはなし屋ホーム（管理画面の入口）。 */
add_action( 'admin_menu', function () {
	add_menu_page( 'おはなし屋ホーム', 'ホーム', 'read', 'oh-home', 'oh_render_home', 'dashicons-star-filled', 1 );

	if ( ! oh_is_tech_admin() ) {
		// メンバーには必要なものだけを見せる
		foreach ( array( 'index.php', 'edit-comments.php', 'tools.php', 'edit.php?post_type=page' ) as $slug ) {
			remove_menu_page( $slug );
		}
		remove_submenu_page( 'edit.php', 'edit-tags.php?taxonomy=post_tag' );
		remove_submenu_page( 'edit.php', 'edit-tags.php?taxonomy=category' );
		remove_submenu_page( 'edit.php?post_type=katsudo', 'edit-tags.php?taxonomy=katsudo_type&amp;post_type=katsudo' );
	}
	remove_menu_page( 'edit-comments.php' );
}, 999 );

/** ログイン後と「ダッシュボード」は、おはなし屋ホームへ。 */
add_filter( 'login_redirect', function ( $to, $requested, $user ) {
	if ( $user instanceof WP_User && ( '' === $requested || admin_url() === $requested || false !== strpos( (string) $requested, 'wp-admin/index.php' ) ) ) {
		return admin_url( 'admin.php?page=oh-home' );
	}
	return $to;
}, 10, 3 );
add_action( 'load-index.php', function () {
	if ( ! oh_is_tech_admin() ) {
		wp_safe_redirect( admin_url( 'admin.php?page=oh-home' ) );
		exit;
	}
} );

/** メンバーの管理バーを簡単に。 */
add_action( 'admin_bar_menu', function ( $bar ) {
	$bar->remove_node( 'wp-logo' );
	$bar->remove_node( 'comments' );
	if ( ! oh_is_tech_admin() ) {
		$bar->remove_node( 'new-content' );
		$bar->remove_node( 'updates' );
	}
}, 999 );

add_filter( 'admin_footer_text', function () {
	return 'おはなし屋 ホームページ管理画面　困ったときは、制作担当までご連絡ください。';
} );

/** 管理画面の見た目（全ユーザー）。 */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	wp_enqueue_style( 'oh-admin', OH_CORE_URL . 'assets/admin.css', array(), OH_CORE_VERSION );
	$screen = get_current_screen();
	if ( ( $screen && 'katsudo' === $screen->post_type ) || false !== strpos( $hook, 'oh-settings' ) ) {
		wp_enqueue_media();
		wp_enqueue_script( 'oh-admin', OH_CORE_URL . 'assets/admin.js', array( 'jquery' ), OH_CORE_VERSION, true );
	}
} );

/** ユーザーごとの配色選択は使わない（全員おはなし屋の配色）。 */
remove_action( 'admin_color_scheme_picker', 'admin_color_scheme_picker' );

function oh_render_home() {
	$user   = wp_get_current_user();
	$s      = oh_get_settings();
	$recent = get_posts( array( 'post_type' => 'katsudo', 'numberposts' => 5, 'post_status' => array( 'publish', 'draft', 'pending' ), 'meta_key' => '_oh_date', 'orderby' => 'meta_value', 'order' => 'DESC' ) );
	$news   = get_posts( array( 'post_type' => 'post', 'numberposts' => 3, 'post_status' => array( 'publish', 'draft' ) ) );
	$counts = wp_count_posts( 'katsudo' );
	?>
	<div class="wrap oh-wrap oh-home">
		<div class="oh-stage">
			<div class="oh-stage__curtain oh-stage__curtain--l"></div>
			<div class="oh-stage__curtain oh-stage__curtain--r"></div>
			<p class="oh-stage__eyebrow">★ ★ ★</p>
			<h1 class="oh-stage__title"><?php echo esc_html( $user->display_name ); ?>さん、おつかれさまです</h1>
			<p class="oh-stage__lead">今日は何をしますか？</p>
		</div>

		<div class="oh-actions-grid">
			<a class="oh-action oh-action--main" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=katsudo' ) ); ?>">
				<span class="dashicons dashicons-tickets-alt"></span><strong>活動記録を書く</strong><span>公演や出張の報告を、写真つきで残します</span>
			</a>
			<a class="oh-action" href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>">
				<span class="dashicons dashicons-megaphone"></span><strong>お知らせを書く</strong><span>公演の予定や、募集のお知らせ</span>
			</a>
			<?php if ( current_user_can( 'oh_manage_settings' ) ) : ?>
			<a class="oh-action" href="<?php echo esc_url( admin_url( 'admin.php?page=oh-settings&tab=next' ) ); ?>">
				<span class="dashicons dashicons-calendar-alt"></span><strong>次の公演を変える</strong><span>トップのチケットの日付と内容</span>
			</a>
			<?php endif; ?>
			<a class="oh-action" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">
				<span class="dashicons dashicons-visibility"></span><strong>サイトを見る</strong><span>新しいタブで開きます</span>
			</a>
		</div>

		<div class="oh-home-cols">
			<section class="oh-card">
				<h2 class="oh-card__title">最近の活動記録 <small><?php echo esc_html( (int) $counts->publish ); ?>件公開中</small></h2>
				<?php if ( $recent ) : ?>
					<ul class="oh-list">
						<?php foreach ( $recent as $p ) : $m = oh_katsudo_meta( $p->ID ); ?>
							<li>
								<a href="<?php echo esc_url( get_edit_post_link( $p->ID ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a>
								<span class="oh-list__meta"><?php echo esc_html( $m['date'] ? oh_format_date( $m['date'] ) : '' ); ?><?php echo $m['type'] ? '　' . esc_html( $m['type']->name ) : ''; ?><?php echo 'publish' !== $p->post_status ? '　<em>下書き</em>' : ''; // phpcs:ignore ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p>まだありません。「活動記録を書く」から始めましょう。</p>
				<?php endif; ?>
				<p><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=katsudo' ) ); ?>">活動記録の一覧へ →</a></p>
			</section>

			<section class="oh-card">
				<h2 class="oh-card__title">いまトップに出ている「次の公演」</h2>
				<?php if ( ! empty( $s['next_enabled'] ) && $s['next_title'] ) : ?>
					<div class="oh-ticket"><span class="oh-ticket__stub">次の公演</span><span class="oh-ticket__body"><strong><?php echo esc_html( $s['next_title'] ); ?></strong><span><?php echo esc_html( oh_format_date( $s['next_date'], true ) . '　' . $s['next_place'] ); ?></span></span></div>
					<?php if ( $s['next_date'] && strtotime( $s['next_date'] ) < current_time( 'timestamp' ) - DAY_IN_SECONDS ) : ?>
						<p class="oh-warn">この公演の日付は過ぎています。次の予定に書き換えましょう。</p>
					<?php endif; ?>
				<?php else : ?>
					<p>いまは表示していません。</p>
				<?php endif; ?>
				<h2 class="oh-card__title" style="margin-top:24px">お知らせ</h2>
				<?php if ( $news ) : ?>
					<ul class="oh-list"><?php foreach ( $news as $p ) : ?><li><a href="<?php echo esc_url( get_edit_post_link( $p->ID ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a><span class="oh-list__meta"><?php echo esc_html( get_the_date( 'Y.n.j', $p ) ); ?></span></li><?php endforeach; ?></ul>
				<?php else : ?>
					<p>まだありません。</p>
				<?php endif; ?>
			</section>
		</div>

		<section class="oh-card oh-howto">
			<h2 class="oh-card__title">活動記録の書き方（3ステップ）</h2>
			<ol class="oh-steps">
				<li><strong>名前と日付を入れる</strong><span>「1年生を迎える会」など活動の名前と、活動した日を入れます。種類（公演・出張・朝の読み聞かせ）も選びます。</span></li>
				<li><strong>写真を2〜4枚選ぶ</strong><span>子どもの顔が分からない写真を選んでください。1枚目が一覧に出ます。</span></li>
				<li><strong>2〜3行の報告を書いて「公開」</strong><span>迷ったら「下書きとして保存」で残しておき、あとで公開しても大丈夫です。</span></li>
			</ol>
		</section>

		<?php if ( oh_is_tech_admin() && ! get_option( 'oh_seeded' ) ) : ?>
			<section class="oh-card oh-seed">
				<h2 class="oh-card__title">初期データの読み込み（最初の1回だけ）</h2>
				<p>固定ページ（おはなし屋について・あゆみ・動画・メンバー募集・公演のご依頼・お知らせ・プライバシーポリシー）、メニュー、活動記録5件、写真、ダイジェスト動画をまとめて登録します。</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'oh_seed' ); ?>
					<input type="hidden" name="action" value="oh_seed">
					<button class="button button-primary button-hero" type="submit">初期データを読み込む</button>
				</form>
			</section>
		<?php endif; ?>
	</div>
	<?php
}

/** メンバーのお知らせ編集画面には、カテゴリー・タグなど使わない欄を出さない。 */
add_action( 'add_meta_boxes_post', function () {
	if ( oh_is_tech_admin() ) {
		return;
	}
	foreach ( array( 'categorydiv', 'tagsdiv-post_tag', 'postexcerpt', 'trackbacksdiv', 'postcustom', 'commentstatusdiv', 'commentsdiv', 'slugdiv', 'authordiv', 'formatdiv' ) as $box ) {
		remove_meta_box( $box, 'post', 'normal' );
		remove_meta_box( $box, 'post', 'side' );
		remove_meta_box( $box, 'post', 'advanced' );
	}
}, 99 );
