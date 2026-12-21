/* おはなし屋 管理画面：写真・動画の選択 */
(function ($) {
	'use strict';
	// 活動記録の写真（複数）
	$('[data-oh-gallery]').each(function () {
		var $box = $(this), $input = $box.find('input[type=hidden]'), $list = $box.find('.oh-gallery__list'), frame;
		function sync() {
			$input.val($list.children().map(function () { return $(this).data('id'); }).get().join(','));
		}
		$box.on('click', '.oh-gallery__add', function (e) {
			e.preventDefault();
			if (!frame) {
				frame = wp.media({ title: '写真を選ぶ', button: { text: 'この写真を使う' }, library: { type: 'image' }, multiple: 'add' });
				frame.on('select', function () {
					frame.state().get('selection').each(function (a) {
						var j = a.toJSON(); if ($list.children('[data-id="' + j.id + '"]').length) return;
						var src = (j.sizes && j.sizes.thumbnail) ? j.sizes.thumbnail.url : j.url;
						$list.append($('<li>').attr('data-id', j.id).data('id', j.id).append($('<img>').attr({ src: src, alt: '' }), $('<button type="button" class="oh-gallery__remove" aria-label="この写真を外す">×</button>')));
					});
					sync();
				});
			}
			frame.open();
		});
		$box.on('click', '.oh-gallery__remove', function () { $(this).closest('li').remove(); sync(); });
	});
	// 動画URL欄は「URLを入れる」のときだけ
	function toggleVideo() { $('.oh-video-url').toggle($('input[name=oh_video_mode]:checked').val() === 'url'); }
	$(document).on('change', 'input[name=oh_video_mode]', toggleVideo); toggleVideo();
	// 設定画面の画像・動画（1つ）
	$('[data-oh-media]').each(function () {
		var $box = $(this), type = $box.data('type'), $input = $box.find('input[type=hidden]'), $prev = $box.find('.oh-media__preview'), frame;
		$box.on('click', '.oh-media__pick', function (e) {
			e.preventDefault();
			if (!frame) {
				frame = wp.media({ title: type === 'video' ? '動画を選ぶ' : '画像を選ぶ', button: { text: 'これを使う' }, library: { type: type }, multiple: false });
				frame.on('select', function () {
					var j = frame.state().get('selection').first().toJSON();
					$input.val(j.id);
					if (type === 'video') { $prev.html($('<span class="oh-media__file">').text(j.filename)); }
					else { var src = (j.sizes && j.sizes.medium) ? j.sizes.medium.url : j.url; $prev.html($('<img>').attr({ src: src, alt: '' })); }
				});
			}
			frame.open();
		});
		$box.on('click', '.oh-media__clear', function () { $input.val(0); $prev.html('<span class="oh-media__empty">まだ選ばれていません</span>'); });
	});
})(jQuery);
