<?php
/**
 * Title: ヒーロー（トップの一番上）
 * Slug: ohanashiya/hero
 * Categories: ohanashiya, banner
 * Keywords: ヒーロー, トップ, メインビジュアル
 * Viewport Width: 1280
 *
 * @package ohanashiya
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"base","layout":{"type":"constrained","contentSize":"1180px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:paragraph {"className":"ohanashiya-eyebrow"} -->
<p class="ohanashiya-eyebrow">江別中央小学校 地域ボランティア</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"hero"} -->
<h1 class="wp-block-heading has-hero-font-size">ページをめくると、<br>物語がうごきだす。</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size">おはなし屋は、江別中央小学校を拠点に活動する地域ボランティア団体です。読み聞かせ、人形劇、大型ペープサートで、子どもたちに物語の楽しさを届けています。</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"1rem","margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#join">メンバー募集中！</a></div>
<!-- /wp:button -->

<!-- wp:button {"backgroundColor":"white","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-white-background-color has-text-color has-background wp-element-button" href="#activities">活動を見る</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-ohanashiya-photo"} -->
<figure class="wp-block-image size-full is-style-ohanashiya-photo"><img src="<?php echo ohanashiya_image( 'hero-stage.svg' ); ?>" alt="おはなし屋の公演のようす"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
