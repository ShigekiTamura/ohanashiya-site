<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="site-footer">
	<div class="valance" aria-hidden="true"></div>
	<div class="wrap site-footer__in">
		<div class="site-footer__brand">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-wordmark.png' ) ); ?>" alt="" width="900" height="302" loading="lazy">
			<p class="site-footer__name"><?php bloginfo( 'name' ); ?></p>
			<p class="site-footer__note">江別中央小学校を拠点に活動しています。</p>
		</div>
		<nav class="fnav" aria-label="サイトマップ">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => 'ohb_menu_fallback',
			) );
			?>
		</nav>
		<div class="site-footer__links">
			<a class="btn btn--line" href="<?php echo esc_url( ohb_opt( 'instagram_url', 'https://www.instagram.com/ohanashiya.ebetsu/' ) ); ?>" target="_blank" rel="noopener">Instagram　@ohanashiya.ebetsu</a>
			<a class="btn btn--line" href="<?php echo esc_url( ohb_movie_url() ); ?>">公演のダイジェスト動画</a>
			<a class="btn btn--gold" href="<?php echo esc_url( ohb_member_url() ); ?>">メンバー募集</a>
		</div>
	</div>
	<div class="wrap site-footer__copy">
		<span><?php echo esc_html( ohb_opt( 'reg_label', '' ) ); ?>　|　子どもの顔が分からないよう配慮して写真を掲載しています。</span>
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
	</div>
</footer>
<?php if ( ! is_page( 'member' ) ) : ?>
<div class="sticky-cta">
	<a class="btn btn--gold" href="<?php echo esc_url( ohb_member_url() ); ?>">メンバー募集</a>
	<a class="btn btn--line" href="<?php echo esc_url( ohb_opt( 'instagram_url', 'https://www.instagram.com/ohanashiya.ebetsu/' ) ); ?>" target="_blank" rel="noopener">Instagram</a>
</div>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
