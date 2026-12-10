<?php
/**
 * Title: 活動記録（最新の投稿6件・写真つきカード）
 * Slug: ohanashiya/activities
 * Categories: ohanashiya, query
 * Keywords: 活動記録, 投稿, 一覧, ブログ
 * Block Types: core/query
 * Viewport Width: 1280
 *
 * @package ohanashiya
 */
?>
<!-- wp:group {"anchor":"activities","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"mint","className":"is-style-ohanashiya-wave","layout":{"type":"constrained","contentSize":"1180px"}} -->
<div id="activities" class="wp-block-group alignfull is-style-ohanashiya-wave has-mint-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","className":"ohanashiya-eyebrow"} -->
<p class="has-text-align-center ohanashiya-eyebrow">ACTIVITY</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">活動記録</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">これまでの公演やおはなし会のようすをご紹介します。</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":11,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"is-style-ohanashiya-card ohanashiya-post-card","style":{"spacing":{"blockGap":"0.75rem","padding":{"top":"0.75rem","bottom":"1.25rem","left":"0.75rem","right":"0.75rem"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-ohanashiya-card ohanashiya-post-card" style="padding-top:0.75rem;padding-right:0.75rem;padding-bottom:1.25rem;padding-left:0.75rem"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem","padding":{"left":"0.5rem","right":"0.5rem"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-right:0.5rem;padding-left:0.5rem"><!-- wp:post-date {"format":"Y.m.d"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":40,"fontSize":"small","textColor":"contrast-2"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">活動記録はまだありません。</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"secondary"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-secondary-background-color has-background wp-element-button" href="/category/katsudo/">活動記録をもっと見る</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
