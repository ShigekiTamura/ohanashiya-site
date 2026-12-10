<?php
/**
 * Title: ダイジェスト動画
 * Slug: ohanashiya/digest
 * Categories: ohanashiya, media
 * Keywords: 動画, ダイジェスト, ムービー
 * Viewport Width: 1280
 *
 * @package ohanashiya
 */
?>
<!-- wp:group {"anchor":"digest","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"contrast","textColor":"base","className":"is-style-ohanashiya-wave","layout":{"type":"constrained","contentSize":"960px"}} -->
<div id="digest" class="wp-block-group alignfull is-style-ohanashiya-wave has-base-color has-contrast-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","className":"ohanashiya-eyebrow"} -->
<p class="has-text-align-center ohanashiya-eyebrow">MOVIE</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","textColor":"base"} -->
<h2 class="wp-block-heading has-text-align-center has-base-color has-text-color">1分でわかる、おはなし屋</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"peach"} -->
<p class="has-text-align-center has-peach-color has-text-color">公演のハイライトと、練習のようすをまとめました。</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:video {"className":"ohanashiya-video"} -->
<figure class="wp-block-video ohanashiya-video"><video controls poster="<?php echo ohanashiya_image( 'video-poster.svg' ); ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/video/digest-placeholder.mp4' ) ); ?>" playsinline></video></figure>
<!-- /wp:video -->

<!-- wp:paragraph {"align":"center","textColor":"peach","fontSize":"small"} -->
<p class="has-text-align-center has-peach-color has-text-color has-small-font-size"><mark class="ohanashiya-todo">【要確認：子どもが映る場合の、学校・保護者への掲載了承について一文】</mark></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
