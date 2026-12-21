<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/page-hero', null, array( 'en' => 'NOT FOUND', 'title' => 'ページが見つかりません', 'sub' => 'お探しのページは、移動したか、なくなった可能性があります。' ) );
?>
<div class="section"><div class="wrap content-narrow" style="text-align:center">
	<p style="margin-bottom:22px">幕間（まくあい）のようです。トップページから、もう一度お探しください。</p>
	<a class="btn btn--gold" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページへ</a>
</div></div>
<?php
get_footer();
