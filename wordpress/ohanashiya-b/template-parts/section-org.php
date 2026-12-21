<?php
defined( 'ABSPATH' ) || exit;
$profile  = ohb_rows( 'profile' );
$partners = array_filter( array_map( 'trim', explode( "\n", (string) ohb_opt( 'partners' ) ) ) );
?>
<section class="section" id="org" aria-labelledby="org-title">
	<div class="wrap org">
		<div class="profile sheet reveal">
			<p class="profile__en">ORGANIZATION</p>
			<h2 id="org-title">団体概要</h2>
			<dl>
				<?php foreach ( $profile as $p ) : ?>
					<div class="profile__row"><dt><?php echo esc_html( $p['label'] ); ?></dt><dd><?php echo esc_html( $p['value'] ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		</div>
		<div class="org__side">
			<?php if ( $partners ) : ?>
			<div class="partners reveal">
				<p class="sec-head__en" style="margin:0 0 2px">SPECIAL THANKS</p>
				<h3>連携・協力</h3>
				<ul><?php foreach ( $partners as $p ) : ?><li><?php echo esc_html( $p ); ?></li><?php endforeach; ?></ul>
			</div>
			<?php endif; ?>
			<?php if ( ohb_opt( 'photo_policy' ) ) : ?>
			<div class="policy reveal"><h3>写真の掲載について</h3><p><?php echo esc_html( ohb_opt( 'photo_policy' ) ); ?></p></div>
			<?php endif; ?>
		</div>
	</div>
</section>
