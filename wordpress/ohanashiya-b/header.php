<?php defined( 'ABSPATH' ) || exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">本文へ移動</a>
<?php if ( is_front_page() ) : ?>
<div class="curtain-intro" aria-hidden="true"><div class="curtain-intro__l"></div><div class="curtain-intro__r"></div><p class="curtain-intro__title"><span>まもなく<br>開演</span></p></div>
<?php endif; ?>
<div class="util">
	<div class="wrap">
		<span class="util__reg"><?php echo esc_html( ohb_opt( 'reg_label', '江別市社会福祉協議会 ボランティアセンター登録団体' ) ); ?></span>
		<div class="textsize" role="group" aria-label="文字の大きさ">
			<span aria-hidden="true">文字サイズ</span>
			<button type="button" data-textsize="normal" aria-pressed="true">標準</button>
			<button type="button" data-textsize="large" aria-pressed="false">大</button>
		</div>
	</div>
</div>
<header class="site-header">
	<div class="wrap site-header__in">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-wordmark.png' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="900" height="302">
		</a>
		<nav class="gnav" aria-label="メインメニュー">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => 'ohb_menu_fallback',
			) );
			?>
			<a class="btn btn--gold" href="<?php echo esc_url( ohb_member_url() ); ?>">メンバー募集</a>
		</nav>
		<button type="button" class="menu-btn" data-drawer-open aria-controls="drawer" aria-expanded="false">
			<span class="menu-btn__bar"></span><span class="menu-btn__bar"></span><span class="menu-btn__bar"></span>
			<span class="menu-btn__label">MENU</span>
			<span class="screen-reader-text">メニューを開く</span>
		</button>
	</div>
</header>
<div class="drawer" id="drawer" aria-hidden="true" role="dialog" aria-modal="true" aria-label="メニュー">
	<div class="valance" aria-hidden="true"></div>
	<div class="drawer__top">
		<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-wordmark.png' ) ); ?>" alt="" width="900" height="302">
		<button type="button" class="drawer__close" data-drawer-close><span aria-hidden="true">×</span><small>CLOSE</small><span class="screen-reader-text">メニューを閉じる</span></button>
	</div>
	<nav class="drawer__nav" aria-label="メニュー">
		<ul><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップ</a></li></ul>
		<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 1, 'fallback_cb' => 'ohb_menu_fallback' ) ); ?>
		<ul><li><a href="<?php echo esc_url( ohb_page_url( 'irai' ) ); ?>">公演のご依頼</a></li></ul>
	</nav>
	<div class="drawer__foot">
		<a class="btn btn--gold btn--block" href="<?php echo esc_url( ohb_member_url() ); ?>">メンバー募集</a>
		<a class="btn btn--line btn--block" href="<?php echo esc_url( ohb_opt( 'instagram_url', 'https://www.instagram.com/ohanashiya.ebetsu/' ) ); ?>" target="_blank" rel="noopener">Instagram　@ohanashiya.ebetsu</a>
	</div>
</div>
<main id="main">
