<?php
/**
 * 活動記録の入力欄（日付・種類・場所・演目・写真・動画・Instagram）。
 */
defined( 'ABSPATH' ) || exit;

add_action( 'add_meta_boxes_katsudo', function () {
	add_meta_box( 'oh_katsudo_fields', '活動の内容', 'oh_render_katsudo_fields', 'katsudo', 'normal', 'high' );
	add_meta_box( 'oh_katsudo_gallery', '写真（2〜4枚がおすすめ）', 'oh_render_katsudo_gallery', 'katsudo', 'normal', 'high' );
} );

/** タイトル入力欄の案内文。 */
add_filter( 'enter_title_here', function ( $text, $post ) {
	if ( 'katsudo' === $post->post_type ) {
		return '活動の名前（例：1年生を迎える会）';
	}
	return 'post' === $post->post_type ? 'お知らせのタイトル（例：2月8日に卒業を祝う会で公演します）' : $text;
}, 10, 2 );

/** 本文欄の上に案内を出す。 */
add_action( 'edit_form_after_title', function ( $post ) {
	if ( 'katsudo' !== $post->post_type ) {
		return;
	}
	echo '<p class="oh-help">下の大きな欄には、<strong>2〜3行の報告</strong>を書いてください（準備したこと、子どもたちの反応など）。</p>';
} );

function oh_render_katsudo_fields( $post ) {
	wp_nonce_field( 'oh_save_katsudo', 'oh_katsudo_nonce' );
	$m     = oh_katsudo_meta( $post->ID );
	$date  = $m['date'] ? $m['date'] : current_time( 'Y-m-d' );
	$cur   = $m['type'] ? $m['type']->term_id : 0;
	$terms = get_terms( array( 'taxonomy' => 'katsudo_type', 'hide_empty' => false ) );
	$video = $m['video'];
	?>
	<div class="oh-fields">
		<div class="oh-field">
			<label for="oh_date">活動した日 <span class="oh-req">必須</span></label>
			<input type="date" id="oh_date" name="oh_date" value="<?php echo esc_attr( $date ); ?>" required>
			<p class="description">年度（4月はじまり）は、この日付から自動で分けられます。</p>
		</div>
		<div class="oh-field">
			<span class="oh-label">種類 <span class="oh-req">必須</span></span>
			<div class="oh-radios">
				<?php foreach ( $terms as $t ) : ?>
					<label class="oh-radio"><input type="radio" name="oh_type" value="<?php echo esc_attr( $t->term_id ); ?>" <?php checked( $cur ? $cur : ( 'koen' === $t->slug ? $t->term_id : 0 ), $t->term_id ); ?>> <?php echo esc_html( $t->name ); ?></label>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="oh-field">
			<label for="oh_place">場所</label>
			<input type="text" id="oh_place" name="oh_place" value="<?php echo esc_attr( $m['place'] ); ?>" placeholder="例：江別中央小 体育館">
		</div>
		<div class="oh-field">
			<label for="oh_program">演目</label>
			<input type="text" id="oh_program" name="oh_program" value="<?php echo esc_attr( $m['program'] ); ?>" placeholder="例：人形劇「注文の多い料理店」／大型ペープサート「だんだんのみ」">
			<p class="description">複数あるときは「／」で区切ってください。</p>
		</div>
		<div class="oh-field">
			<label for="oh_audience">観てくれた人（任意）</label>
			<input type="text" id="oh_audience" name="oh_audience" value="<?php echo esc_attr( $m['audience'] ); ?>" placeholder="例：全校児童">
		</div>
		<div class="oh-field">
			<span class="oh-label">動画（任意）</span>
			<div class="oh-radios">
				<label class="oh-radio"><input type="radio" name="oh_video_mode" value="" <?php checked( '', $video ); ?>> 載せない</label>
				<label class="oh-radio"><input type="radio" name="oh_video_mode" value="digest" <?php checked( 'digest', $video ); ?>> ダイジェスト動画へのボタンを出す</label>
				<label class="oh-radio"><input type="radio" name="oh_video_mode" value="url" <?php checked( true, $video && 'digest' !== $video ); ?>> 動画のURLを入れる</label>
			</div>
			<input type="url" name="oh_video_url" value="<?php echo esc_attr( ( $video && 'digest' !== $video ) ? $video : '' ); ?>" placeholder="https://..." class="oh-video-url">
		</div>
		<div class="oh-field">
			<label for="oh_instagram">Instagram の投稿URL（任意）</label>
			<input type="url" id="oh_instagram" name="oh_instagram" value="<?php echo esc_attr( $m['instagram'] ); ?>" placeholder="https://www.instagram.com/p/...">
		</div>
	</div>
	<?php
}

function oh_render_katsudo_gallery( $post ) {
	$ids = oh_katsudo_meta( $post->ID )['gallery'];
	?>
	<div class="oh-gallery" data-oh-gallery>
		<input type="hidden" name="oh_gallery" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
		<ul class="oh-gallery__list">
			<?php foreach ( $ids as $id ) : ?>
				<li data-id="<?php echo esc_attr( $id ); ?>"><?php echo wp_get_attachment_image( $id, 'thumbnail' ); ?><button type="button" class="oh-gallery__remove" aria-label="この写真を外す">×</button></li>
			<?php endforeach; ?>
		</ul>
		<button type="button" class="button button-primary button-hero oh-gallery__add">写真を選ぶ・追加する</button>
		<p class="description">スマホからは「写真を選ぶ」→「ファイルをアップロード」で、撮った写真をそのまま選べます。<strong>子どもの顔が分かる写真は使わないでください。</strong>1枚目の写真が、一覧に出る写真になります（右の「いちばん大きく出す写真」を選んだ場合はそちらが優先）。</p>
	</div>
	<?php
}

add_action( 'save_post_katsudo', function ( $post_id ) {
	if ( ! isset( $_POST['oh_katsudo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['oh_katsudo_nonce'] ) ), 'oh_save_katsudo' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$text = array( 'oh_place' => '_oh_place', 'oh_program' => '_oh_program', 'oh_audience' => '_oh_audience' );
	foreach ( $text as $field => $key ) {
		update_post_meta( $post_id, $key, isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '' );
	}
	$date = isset( $_POST['oh_date'] ) ? sanitize_text_field( wp_unslash( $_POST['oh_date'] ) ) : '';
	if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		update_post_meta( $post_id, '_oh_date', $date );
	}
	$instagram = isset( $_POST['oh_instagram'] ) ? esc_url_raw( wp_unslash( $_POST['oh_instagram'] ) ) : '';
	update_post_meta( $post_id, '_oh_instagram', $instagram );

	$mode  = isset( $_POST['oh_video_mode'] ) ? sanitize_key( wp_unslash( $_POST['oh_video_mode'] ) ) : '';
	$video = '';
	if ( 'digest' === $mode ) {
		$video = 'digest';
	} elseif ( 'url' === $mode && ! empty( $_POST['oh_video_url'] ) ) {
		$video = esc_url_raw( wp_unslash( $_POST['oh_video_url'] ) );
	}
	update_post_meta( $post_id, '_oh_video', $video );

	$gallery = isset( $_POST['oh_gallery'] ) ? sanitize_text_field( wp_unslash( $_POST['oh_gallery'] ) ) : '';
	$gallery = implode( ',', array_filter( array_map( 'absint', explode( ',', $gallery ) ) ) );
	update_post_meta( $post_id, '_oh_gallery', $gallery );

	$type = isset( $_POST['oh_type'] ) ? absint( $_POST['oh_type'] ) : 0;
	if ( $type ) {
		wp_set_object_terms( $post_id, array( $type ), 'katsudo_type' );
	}
	oh_katsudo_ascii_slug( $post_id );
} );

/** URLが日本語で長くならないよう、活動記録のURLは「日付-番号」にする（例：/katsudo/20261014-35/）。 */
function oh_katsudo_ascii_slug( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post || 'katsudo' !== $post->post_type || in_array( $post->post_status, array( 'auto-draft', 'trash' ), true ) ) {
		return;
	}
	$slug = rawurldecode( (string) $post->post_name );
	if ( '' !== $slug && preg_match( '/^[a-z0-9-]+$/', $slug ) ) {
		return;
	}
	$date = (string) get_post_meta( $post_id, '_oh_date', true );
	$new  = ( $date ? str_replace( '-', '', $date ) . '-' : 'k' ) . $post_id;
	global $wpdb;
	$wpdb->update( $wpdb->posts, array( 'post_name' => $new ), array( 'ID' => $post_id ) );
	clean_post_cache( $post_id );
}

/** 管理画面の一覧に「活動した日」「写真」の列を出す。 */
add_filter( 'manage_katsudo_posts_columns', function ( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		if ( 'title' === $k ) {
			$new['oh_thumb'] = '写真';
		}
		$new[ $k ] = $v;
		if ( 'title' === $k ) {
			$new['oh_date'] = '活動した日';
		}
	}
	unset( $new['date'] );
	return $new;
} );
add_action( 'manage_katsudo_posts_custom_column', function ( $col, $post_id ) {
	if ( 'oh_date' === $col ) {
		$d = get_post_meta( $post_id, '_oh_date', true );
		echo esc_html( $d ? oh_format_date( $d, true ) . '（' . oh_fiscal_year( $d ) . '年度）' : '—' );
	}
	if ( 'oh_thumb' === $col ) {
		$id = get_post_thumbnail_id( $post_id );
		if ( ! $id ) {
			$g  = oh_katsudo_meta( $post_id )['gallery'];
			$id = $g ? $g[0] : 0;
		}
		echo $id ? wp_get_attachment_image( $id, array( 60, 60 ) ) : '—'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 10, 2 );
add_filter( 'manage_edit-katsudo_sortable_columns', function ( $cols ) {
	$cols['oh_date'] = 'oh_date';
	return $cols;
} );
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() || ! $q->is_main_query() || 'katsudo' !== $q->get( 'post_type' ) ) {
		return;
	}
	$orderby = $q->get( 'orderby' );
	if ( '' === $orderby || 'oh_date' === $orderby ) {
		$q->set( 'meta_key', '_oh_date' );
		$q->set( 'orderby', 'meta_value' );
		if ( '' === $orderby ) {
			$q->set( 'order', 'DESC' );
		}
	}
} );

/** 活動記録の簡易エディターのボタンを最小限に。 */
add_filter( 'tiny_mce_before_init', function ( $init, $editor_id ) {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && in_array( $screen->post_type, array( 'katsudo', 'post' ), true ) ) {
		$init['toolbar1'] = 'bold,bullist,link,unlink,undo,redo';
		$init['toolbar2'] = '';
	}
	return $init;
}, 10, 2 );
