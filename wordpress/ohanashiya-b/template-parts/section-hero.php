<?php defined( 'ABSPATH' ) || exit; ?>
<div class="valance" aria-hidden="true"></div>
<section class="hero" aria-labelledby="hero-title">
	<?php echo ohb_curtain_svg( 'l' ) . ohb_curtain_svg( 'r' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<div class="hero__spot" aria-hidden="true"></div>
	<div class="hero__in">
		<p class="hero__eyebrow"><?php echo esc_html( ohb_opt( 'hero_eyebrow' ) ); ?></p>
		<h1 id="hero-title"><?php echo ohb_nl( ohb_opt( 'hero_title', get_bloginfo( 'name' ) ) ); // phpcs:ignore ?></h1>
		<?php $img = ohb_opt( 'hero_image', 0 ); if ( $img ) : ?>
			<div class="hero__photo"><div class="frame"><?php echo ohb_image( $img, 'ohb-wide', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); // phpcs:ignore ?></div></div>
		<?php endif; ?>
		<p class="hero__lead"><?php echo ohb_nl( ohb_opt( 'hero_lead' ) ); // phpcs:ignore ?></p>
		<div class="hero__btns">
			<a class="btn btn--gold" href="<?php echo esc_url( ohb_member_url() ); ?>">メンバー募集中！</a>
			<a class="btn btn--line" href="<?php echo esc_url( get_post_type_archive_link( 'katsudo' ) ? get_post_type_archive_link( 'katsudo' ) : '#activity' ); ?>">活動記録を見る</a>
		</div>
	</div>
</section>
