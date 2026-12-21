<?php
defined( 'ABSPATH' ) || exit;
$roles = ohb_rows( 'roles' );
$steps = ohb_rows( 'steps' );
$img   = (int) ohb_opt( 'join_image', 0 );
$title = explode( "\n", ohb_opt( 'join_title' ) );
$last  = array_pop( $title );
$tag   = isset( $args['tag'] ) ? $args['tag'] : 'h2';
?>
<section class="section join" id="join" aria-labelledby="join-title">
	<div class="wrap">
		<div class="join__grid">
			<div class="join__head reveal">
				<?php echo ohb_stars(); // phpcs:ignore ?>
				<p class="join__en">MEMBER WANTED</p>
				<<?php echo esc_html( $tag ); ?> id="join-title"><?php echo esc_html( implode( "\n", $title ) ) ? nl2br( esc_html( implode( "\n", $title ) ), false ) . '<br>' : ''; ?><em><?php echo esc_html( $last ); ?></em></<?php echo esc_html( $tag ); ?>>
				<p class="join__lead"><?php echo esc_html( ohb_opt( 'join_lead' ) ); ?></p>
			</div>
			<?php if ( $img ) : ?><div class="join__photo reveal"><div class="frame"><?php echo ohb_image( $img, 'ohb-card', array( 'loading' => 'lazy' ) ); // phpcs:ignore ?></div></div><?php endif; ?>
		</div>
		<?php if ( $roles ) : ?>
		<div class="roles reveal-stagger">
			<?php foreach ( $roles as $r ) : ?>
				<div class="role"><p class="role__label"><?php echo esc_html( $r['label'] ); ?></p><h3><?php echo esc_html( $r['title'] ); ?></h3><p><?php echo esc_html( $r['text'] ); ?></p></div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
		<?php if ( $steps ) : ?>
		<div class="steps reveal">
			<h3>参加までの流れ</h3>
			<ol><?php foreach ( $steps as $s ) : ?><li><div><strong><?php echo esc_html( $s['title'] ); ?></strong><span><?php echo esc_html( $s['text'] ); ?></span></div></li><?php endforeach; ?></ol>
		</div>
		<?php endif; ?>
		<p class="join__cta reveal"><a class="btn btn--gold btn--block" href="<?php echo esc_url( ohb_opt( 'contact_url', ohb_opt( 'instagram_url' ) ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ohb_opt( 'contact_label', '問い合わせる' ) ); ?></a></p>
		<div class="request reveal">
			<div><h3>公演・おはなし会のご依頼</h3><p><?php echo esc_html( ohb_opt( 'request_text' ) ); ?></p></div>
			<a href="<?php echo esc_url( ohb_page_url( 'irai' ) ); ?>">ご依頼について →</a>
		</div>
	</div>
</section>
