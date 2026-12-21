<?php
defined( 'ABSPATH' ) || exit;
$vid = (int) ohb_opt( 'video_id', 0 );
if ( ! $vid ) {
	return;
}
$src     = wp_get_attachment_url( $vid );
$poster  = (int) ohb_opt( 'video_poster', 0 );
$heading = isset( $args['heading'] ) ? $args['heading'] : true;
?>
<section class="section section--deep" id="movie" aria-label="公演の動画">
	<div class="wrap">
		<?php if ( $heading ) { echo ohb_sec_head( 'NOW SHOWING', '公演を、動画で', 'おはなし屋の舞台を、約4分のダイジェストにまとめました。' ); } // phpcs:ignore ?>
		<div class="screen reveal">
			<div class="valance" aria-hidden="true"></div>
			<div class="screen__in">
				<video controls playsinline preload="none" <?php echo $poster ? 'poster="' . esc_url( wp_get_attachment_image_url( $poster, 'ohb-wide' ) ) . '"' : ''; ?> aria-label="<?php echo esc_attr( ohb_opt( 'video_title' ) ); ?>">
					<source src="<?php echo esc_url( $src ); ?>" type="video/mp4">
				</video>
			</div>
			<div class="screen__cap"><span class="screen__title"><?php echo esc_html( ohb_opt( 'video_title' ) ); ?></span><span class="screen__sub"><?php echo esc_html( ohb_opt( 'video_sub' ) ); ?></span></div>
		</div>
	</div>
</section>
