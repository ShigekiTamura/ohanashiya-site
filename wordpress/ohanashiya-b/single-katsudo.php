<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$m       = ohb_meta( get_the_ID() );
	$main    = ohb_katsudo_thumb_id( get_the_ID() );
	$gallery = array_values( array_diff( $m['gallery'], array( $main ) ) );
	// 前後の記録（活動した日の順）
	$adj = function ( $dir ) use ( $m ) {
		$q = get_posts( array(
			'post_type'   => 'katsudo',
			'numberposts' => 1,
			'meta_key'    => '_oh_date',
			'orderby'     => 'meta_value',
			'order'       => 'prev' === $dir ? 'DESC' : 'ASC',
			'meta_query'  => array( array( 'key' => '_oh_date', 'value' => $m['date'], 'compare' => 'prev' === $dir ? '<' : '>', 'type' => 'DATE' ) ),
		) );
		return $q ? $q[0] : null;
	};
	$prev = $m['date'] ? $adj( 'prev' ) : null;
	$next = $m['date'] ? $adj( 'next' ) : null;
	?>
	<div class="valance" aria-hidden="true"></div>
	<article class="article">
		<div class="wrap article__in">
			<nav class="breadcrumb" aria-label="現在地" style="padding:0"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップ</a> ＞ <a href="<?php echo esc_url( get_post_type_archive_link( 'katsudo' ) ); ?>">活動記録</a><?php if ( $m['fy'] ) : ?> ＞ <a href="<?php echo esc_url( add_query_arg( 'nendo', $m['fy'], get_post_type_archive_link( 'katsudo' ) ) ); ?>"><?php echo esc_html( $m['fy'] ); ?>年度</a><?php endif; ?></nav>
			<div class="article__meta"><?php echo ohb_type_badge( $m['type'] ); // phpcs:ignore ?><span class="article__date"><?php echo esc_html( ohb_date( $m['date'], true ) ); ?></span></div>
			<h1><?php the_title(); ?></h1>
			<?php if ( $main ) : ?><div class="article__main frame reveal"><?php echo ohb_image( $main, 'ohb-wide', array( 'loading' => 'eager' ) ); // phpcs:ignore ?></div><?php endif; ?>
			<?php if ( $m['program'] || $m['place'] || $m['audience'] ) : ?>
			<dl class="facts sheet reveal">
				<?php if ( $m['program'] ) : ?><div class="facts__row"><dt>演目</dt><dd><?php echo esc_html( $m['program'] ); ?></dd></div><?php endif; ?>
				<?php if ( $m['place'] ) : ?><div class="facts__row"><dt>場所</dt><dd><?php echo esc_html( $m['place'] ); ?></dd></div><?php endif; ?>
				<?php if ( $m['audience'] ) : ?><div class="facts__row"><dt>観てくれた人</dt><dd><?php echo esc_html( $m['audience'] ); ?></dd></div><?php endif; ?>
			</dl>
			<?php endif; ?>
			<div class="prose reveal"><?php the_content(); ?></div>
			<?php if ( $gallery ) : ?>
			<div class="gallery reveal-stagger">
				<?php foreach ( $gallery as $gid ) : ?>
					<a class="frame" href="<?php echo esc_url( wp_get_attachment_image_url( $gid, 'large' ) ); ?>" data-lightbox><?php echo ohb_image( $gid, 'ohb-card', array( 'loading' => 'lazy' ) ); // phpcs:ignore ?></a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<?php if ( $m['video'] || $m['instagram'] ) : ?>
			<div class="article__btns">
				<?php if ( 'digest' === $m['video'] ) : ?><a class="btn btn--gold" href="<?php echo esc_url( ohb_movie_url() ); ?>">▶ ダイジェスト動画を見る</a><?php elseif ( $m['video'] ) : ?><a class="btn btn--gold" href="<?php echo esc_url( $m['video'] ); ?>" target="_blank" rel="noopener">▶ 動画を見る</a><?php endif; ?>
				<?php if ( $m['instagram'] ) : ?><a class="btn btn--line" href="<?php echo esc_url( $m['instagram'] ); ?>" target="_blank" rel="noopener">Instagram の投稿を見る</a><?php endif; ?>
			</div>
			<?php endif; ?>
			<nav class="prevnext" aria-label="前後の記録">
				<?php if ( $prev ) : ?><a href="<?php echo esc_url( get_permalink( $prev ) ); ?>">← 前の記録<em><?php echo esc_html( get_the_title( $prev ) ); ?></em></a><?php else : ?><span>← 前の記録<em>なし</em></span><?php endif; ?>
				<?php if ( $next ) : ?><a class="is-next" href="<?php echo esc_url( get_permalink( $next ) ); ?>">次の記録 →<em><?php echo esc_html( get_the_title( $next ) ); ?></em></a><?php else : ?><span class="is-next">次の記録 →<em>なし</em></span><?php endif; ?>
			</nav>
			<p class="more" style="margin:0"><a href="<?php echo esc_url( get_post_type_archive_link( 'katsudo' ) ); ?>">活動記録の一覧へ</a></p>
			<div class="cta-box reveal">
				<p><?php echo ohb_nl( ohb_opt( 'join_title', '仲間を募集しています。' ) ); // phpcs:ignore ?></p>
				<a class="btn btn--gold" href="<?php echo esc_url( ohb_member_url() ); ?>">メンバー募集を見る</a>
			</div>
		</div>
	</article>
	<?php
endwhile;
get_footer();
