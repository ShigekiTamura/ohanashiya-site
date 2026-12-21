<?php
/**
 * 「サイトの設定」画面。トップページの文言や次の公演などを、コードを触らずに変えられる。
 */
defined( 'ABSPATH' ) || exit;

/** 画面に並べる項目の定義（タブ → 項目）。 */
function oh_settings_schema() {
	return array(
		'next'    => array(
			'label'  => '次の公演',
			'intro'  => 'トップページの「次の公演」のチケット部分です。公演が終わったら、ここを次の予定に書き換えてください。',
			'fields' => array(
				'next_enabled' => array( 'type' => 'checkbox', 'label' => 'トップに「次の公演」を出す' ),
				'next_title'   => array( 'type' => 'text', 'label' => '公演の名前', 'placeholder' => '例：6年生の卒業を祝う会' ),
				'next_date'    => array( 'type' => 'date', 'label' => '日付' ),
				'next_place'   => array( 'type' => 'text', 'label' => '場所', 'placeholder' => '例：江別中央小 体育館' ),
				'next_note'    => array( 'type' => 'text', 'label' => '日付の後ろの添え書き', 'placeholder' => '例：予定' ),
			),
		),
		'top'     => array(
			'label'  => 'トップページ',
			'intro'  => 'トップページの一番上（幕が開いたところ）と、活動紹介の文章です。',
			'fields' => array(
				'hero_eyebrow' => array( 'type' => 'text', 'label' => '見出しの上の小さな文字' ),
				'hero_title'   => array( 'type' => 'textarea', 'label' => '大きな見出し', 'rows' => 2, 'help' => '改行した位置で、見出しも改行されます。' ),
				'hero_lead'    => array( 'type' => 'textarea', 'label' => '見出しの下の文章', 'rows' => 3 ),
				'hero_image'   => array( 'type' => 'image', 'label' => '舞台の写真（横長がおすすめ）' ),
				'pillars'      => array( 'type' => 'rows', 'label' => '活動の紹介（第一幕〜第三幕）', 'count' => 3, 'sub' => array( 'title' => '見出し', 'text' => '説明' ) ),
				'stats'        => array( 'type' => 'rows', 'label' => '数字で見るおはなし屋', 'count' => 3, 'sub' => array( 'num' => '数字', 'label' => '説明' ) ),
			),
		),
		'year'    => array(
			'label'  => '1年の予定',
			'intro'  => 'トップの「上演予定」の表です。学校での公演には「公演」にチェックを入れると、赤い印が付きます。',
			'fields' => array(
				'year_rows'   => array( 'type' => 'rows', 'label' => '月ごとの予定', 'count' => 8, 'sub' => array( 'month' => '月', 'title' => '内容', 'text' => '説明', 'show' => '公演:checkbox' ) ),
				'every_month' => array( 'type' => 'text', 'label' => '「毎月」の欄' ),
			),
		),
		'history' => array(
			'label'  => 'あゆみ',
			'intro'  => 'トップと「あゆみ」のページに出る、会の来歴です。',
			'fields' => array(
				'history_title'    => array( 'type' => 'text', 'label' => '見出し' ),
				'history_quote'    => array( 'type' => 'text', 'label' => 'はじまりの言葉' ),
				'history_quote_by' => array( 'type' => 'text', 'label' => '言葉の主' ),
				'history_intro'    => array( 'type' => 'textarea', 'label' => 'はじめの文章', 'rows' => 4 ),
				'history_rows'     => array( 'type' => 'rows', 'label' => 'あゆみの節目', 'count' => 10, 'sub' => array( 'year' => '年', 'title' => '見出し', 'text' => '文章:textarea' ) ),
				'history_close'    => array( 'type' => 'textarea', 'label' => '結びの文章', 'rows' => 3 ),
			),
		),
		'video'   => array(
			'label'  => '動画',
			'intro'  => 'トップと「動画」のページに出る、ダイジェスト動画です。動画ファイル（MP4）は、50MB以下にしてからアップロードしてください。',
			'fields' => array(
				'video_id'     => array( 'type' => 'video', 'label' => '動画ファイル（MP4）' ),
				'video_poster' => array( 'type' => 'image', 'label' => '再生前に出す画像' ),
				'video_title'  => array( 'type' => 'text', 'label' => '動画のタイトル' ),
				'video_sub'    => array( 'type' => 'text', 'label' => '説明（公演名・長さなど）' ),
			),
		),
		'join'    => array(
			'label'  => 'メンバー募集',
			'intro'  => 'トップと「メンバー募集」のページの内容です。',
			'fields' => array(
				'join_title'    => array( 'type' => 'textarea', 'label' => '見出し', 'rows' => 2 ),
				'join_lead'     => array( 'type' => 'textarea', 'label' => '文章', 'rows' => 3 ),
				'join_image'    => array( 'type' => 'image', 'label' => '写真（メンバーが写る場合は、本人の了解を取ってから）' ),
				'roles'         => array( 'type' => 'rows', 'label' => '役割', 'count' => 3, 'sub' => array( 'label' => '英字ラベル', 'title' => '役割', 'text' => '説明' ) ),
				'steps'         => array( 'type' => 'rows', 'label' => '参加までの流れ', 'count' => 4, 'sub' => array( 'title' => 'ステップ', 'text' => '説明' ) ),
				'contact_label' => array( 'type' => 'text', 'label' => '問い合わせボタンの文字' ),
				'contact_url'   => array( 'type' => 'url', 'label' => '問い合わせボタンのリンク先' ),
			),
		),
		'org'     => array(
			'label'  => '団体・表示',
			'intro'  => '団体概要、連携先、写真掲載の方針など、サイト全体に関わる表示です。',
			'fields' => array(
				'instagram_url' => array( 'type' => 'url', 'label' => 'Instagram のURL' ),
				'reg_label'     => array( 'type' => 'text', 'label' => 'ページ最上部の帯の文字' ),
				'request_text'  => array( 'type' => 'textarea', 'label' => '公演のご依頼の案内', 'rows' => 2 ),
				'profile'       => array( 'type' => 'rows', 'label' => '団体概要', 'count' => 8, 'sub' => array( 'label' => '項目', 'value' => '内容' ) ),
				'partners'      => array( 'type' => 'textarea', 'label' => '連携・協力（1行に1つ）', 'rows' => 6 ),
				'photo_policy'  => array( 'type' => 'textarea', 'label' => '写真の掲載について', 'rows' => 3 ),
			),
		),
	);
}

add_action( 'admin_menu', function () {
	add_menu_page( 'サイトの設定', 'サイトの設定', 'oh_manage_settings', 'oh-settings', 'oh_render_settings_page', 'dashicons-admin-customizer', 3 );
} );

add_action( 'admin_init', function () {
	register_setting( 'oh_settings', 'ohanashiya_settings', array( 'sanitize_callback' => 'oh_sanitize_settings' ) );
} );

/** 権限チェックを options.php 側でも通す。 */
add_filter( 'option_page_capability_oh_settings', function () {
	return 'oh_manage_settings';
} );

function oh_sanitize_settings( $input ) {
	$current = oh_get_settings();
	$out     = $current;
	$input   = is_array( $input ) ? $input : array();
	foreach ( oh_settings_schema() as $tab ) {
		foreach ( $tab['fields'] as $key => $f ) {
			if ( 'checkbox' === $f['type'] ) {
				// チェックボックスは、同じ画面で送られてきたときだけ更新
				$schema_all = oh_settings_schema();
				if ( isset( $input['__tab'], $schema_all[ $input['__tab'] ] ) && array_key_exists( $key, $schema_all[ $input['__tab'] ]['fields'] ) ) {
					$out[ $key ] = empty( $input[ $key ] ) ? 0 : 1;
				}
				continue;
			}
			if ( ! array_key_exists( $key, $input ) ) {
				continue;
			}
			$v = $input[ $key ];
			switch ( $f['type'] ) {
				case 'textarea':
					$out[ $key ] = sanitize_textarea_field( $v );
					break;
				case 'url':
					$out[ $key ] = esc_url_raw( $v );
					break;
				case 'date':
					$out[ $key ] = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ? $v : '';
					break;
				case 'image':
				case 'video':
					$out[ $key ] = absint( $v );
					break;
				case 'rows':
					$rows = array();
					foreach ( (array) $v as $row ) {
						$clean = array();
						$empty = true;
						foreach ( $f['sub'] as $sk => $sl ) {
							if ( false !== strpos( $sl, ':checkbox' ) ) {
								$clean[ $sk ] = empty( $row[ $sk ] ) ? 0 : 1;
							} else {
								$clean[ $sk ] = sanitize_textarea_field( isset( $row[ $sk ] ) ? $row[ $sk ] : '' );
								if ( '' !== $clean[ $sk ] ) {
									$empty = false;
								}
							}
						}
						if ( ! $empty ) {
							$rows[] = $clean;
						}
					}
					$out[ $key ] = $rows;
					break;
				default:
					$out[ $key ] = sanitize_text_field( $v );
			}
		}
	}
	return $out;
}

function oh_render_settings_page() {
	if ( ! current_user_can( 'oh_manage_settings' ) ) {
		return;
	}
	$schema = oh_settings_schema();
	$tab    = isset( $_GET['tab'] ) && isset( $schema[ sanitize_key( $_GET['tab'] ) ] ) ? sanitize_key( $_GET['tab'] ) : 'next'; // phpcs:ignore WordPress.Security.NonceVerification
	$s      = oh_get_settings();
	wp_enqueue_media();
	?>
	<div class="wrap oh-wrap">
		<h1 class="oh-page-title">サイトの設定</h1>
		<?php settings_errors(); ?>
		<nav class="oh-tabs" aria-label="設定の種類">
			<?php foreach ( $schema as $key => $t ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=oh-settings&tab=' . $key ) ); ?>" class="oh-tab<?php echo $key === $tab ? ' is-active' : ''; ?>"><?php echo esc_html( $t['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<form method="post" action="options.php" class="oh-card oh-settings-form">
			<?php settings_fields( 'oh_settings' ); ?>
			<input type="hidden" name="ohanashiya_settings[__tab]" value="<?php echo esc_attr( $tab ); ?>">
			<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( admin_url( 'admin.php?page=oh-settings&tab=' . $tab ) ); ?>">
			<p class="oh-intro"><?php echo esc_html( $schema[ $tab ]['intro'] ); ?></p>
			<?php foreach ( $schema[ $tab ]['fields'] as $key => $f ) : ?>
				<?php oh_render_setting_field( $key, $f, $s[ $key ] ?? '' ); ?>
			<?php endforeach; ?>
			<p class="oh-actions"><button type="submit" class="button button-primary button-hero">保存する</button> <a class="button button-hero" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">サイトを見る</a></p>
		</form>
	</div>
	<?php
}

function oh_render_setting_field( $key, $f, $val ) {
	$name = 'ohanashiya_settings[' . $key . ']';
	$id   = 'oh_' . $key;
	echo '<div class="oh-field oh-field--' . esc_attr( $f['type'] ) . '">';
	if ( 'checkbox' !== $f['type'] && 'rows' !== $f['type'] ) {
		echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . '</label>';
	}
	switch ( $f['type'] ) {
		case 'checkbox':
			echo '<label class="oh-check"><input type="checkbox" name="' . esc_attr( $name ) . '" value="1" ' . checked( 1, (int) $val, false ) . '> ' . esc_html( $f['label'] ) . '</label>';
			break;
		case 'textarea':
			echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="' . esc_attr( $f['rows'] ?? 3 ) . '">' . esc_textarea( $val ) . '</textarea>';
			break;
		case 'image':
		case 'video':
			$is_video = 'video' === $f['type'];
			echo '<div class="oh-media" data-oh-media data-type="' . ( $is_video ? 'video' : 'image' ) . '">';
			echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( (int) $val ) . '">';
			echo '<div class="oh-media__preview">';
			if ( $val ) {
				echo $is_video ? '<span class="oh-media__file">' . esc_html( basename( (string) get_attached_file( (int) $val ) ) ) . '</span>' : wp_get_attachment_image( (int) $val, 'medium' ); // phpcs:ignore WordPress.Security.EscapeOutput
			} else {
				echo '<span class="oh-media__empty">まだ選ばれていません</span>';
			}
			echo '</div><button type="button" class="button oh-media__pick">' . ( $is_video ? '動画を選ぶ' : '画像を選ぶ' ) . '</button> <button type="button" class="button-link oh-media__clear">外す</button></div>';
			break;
		case 'rows':
			echo '<fieldset class="oh-rows"><legend>' . esc_html( $f['label'] ) . '</legend>';
			$rows = is_array( $val ) ? array_values( $val ) : array();
			for ( $i = 0; $i < $f['count']; $i++ ) {
				$row = $rows[ $i ] ?? array();
				echo '<div class="oh-row"><span class="oh-row__no">' . ( $i + 1 ) . '</span>';
				foreach ( $f['sub'] as $sk => $sl ) {
					$parts = explode( ':', $sl );
					$label = $parts[0];
					$kind  = $parts[1] ?? 'text';
					$n     = $name . '[' . $i . '][' . $sk . ']';
					$v     = $row[ $sk ] ?? '';
					if ( 'checkbox' === $kind ) {
						echo '<label class="oh-check oh-row__check"><input type="checkbox" name="' . esc_attr( $n ) . '" value="1" ' . checked( 1, (int) $v, false ) . '> ' . esc_html( $label ) . '</label>';
					} elseif ( 'textarea' === $kind ) {
						echo '<label class="oh-row__f oh-row__f--wide"><span>' . esc_html( $label ) . '</span><textarea name="' . esc_attr( $n ) . '" rows="2">' . esc_textarea( $v ) . '</textarea></label>';
					} else {
						echo '<label class="oh-row__f"><span>' . esc_html( $label ) . '</span><input type="text" name="' . esc_attr( $n ) . '" value="' . esc_attr( $v ) . '"></label>';
					}
				}
				echo '</div>';
			}
			echo '<p class="description">使わない行は空のままで大丈夫です（表示されません）。</p></fieldset>';
			break;
		default:
			$type = in_array( $f['type'], array( 'date', 'url' ), true ) ? $f['type'] : 'text';
			echo '<input type="' . esc_attr( $type ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '" placeholder="' . esc_attr( $f['placeholder'] ?? '' ) . '">';
	}
	if ( ! empty( $f['help'] ) ) {
		echo '<p class="description">' . esc_html( $f['help'] ) . '</p>';
	}
	echo '</div>';
}
