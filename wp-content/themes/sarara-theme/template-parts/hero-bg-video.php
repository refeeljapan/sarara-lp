<?php
/**
 * ヒーロー用フルスクリーン背景動画（ミュート・ループ・autoplay）
 *
 * .sec-slider 内で使用する想定。iOS では playsinline がないと自動再生されにくい。
 * 圧縮版 header_video_bg.mp4 が無い場合は元ファイルにフォールバック（未エンコード時用）。
 *
 * @package Sarara_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$theme_dir = get_template_directory();
$theme_uri = get_template_directory_uri();

$header_bg  = $theme_dir . '/assets/videos/header-bg.mp4';
$fallback   = $theme_dir . '/assets/videos/header_video.mp4';

if ( file_exists( $header_bg ) ) {
	$video_rel = '/assets/videos/header-bg.mp4';
} elseif ( file_exists( $fallback ) ) {
	$video_rel = '/assets/videos/header_video.mp4';
} else {
	return;
}

$video_url = $theme_uri . $video_rel;
?>
<div class="hero-bg-video-wrap" aria-hidden="true">
	<video
		class="hero-bg-video"
		autoplay
		muted
		loop
		playsinline
		preload="auto"
	>
		<source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4">
	</video>
</div>
