<?php
/**
 * プライバシーポリシー専用ヘッダー（通常のヘッダー／ナビ／フッターなし）
 *
 * 言語切り替え + 前の画面に戻るのみ表示。
 *
 * @package Sarara_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'privacy-policy-page' ); ?>>
<?php wp_body_open(); ?>

<div class="wrapper">
	<header class="privacy-policy-topbar" role="banner">
		<div class="privacy-policy-topbar__inner">
			<button
				type="button"
				class="privacy-policy-back js-privacy-back"
				data-fallback-url="<?php echo esc_url( home_url( '/' ) ); ?>"
			>
				<?php echo esc_html__( '前の画面に戻る', 'sarara-theme' ); ?>
			</button>
			<div class="privacy-policy-topbar__actions">
				<div class="language-switcher">
					<button type="button" class="lang-toggle"><?php echo esc_html__( 'Language', 'sarara-theme' ); ?></button>
					<div class="lang-dropdown">
						<button type="button" class="lang-option active" data-lang="ja"><?php echo esc_html__( '日本語', 'sarara-theme' ); ?></button>
						<button type="button" class="lang-option" data-lang="en"><?php echo esc_html__( 'English', 'sarara-theme' ); ?></button>
						<button type="button" class="lang-option" data-lang="zh-tw"><?php echo esc_html__( '繁體中文', 'sarara-theme' ); ?></button>
						<button type="button" class="lang-option" data-lang="zh-cn"><?php echo esc_html__( '简体中文', 'sarara-theme' ); ?></button>
						<button type="button" class="lang-option" data-lang="ko"><?php echo esc_html__( '한국어', 'sarara-theme' ); ?></button>
					</div>
				</div>
			</div>
		</div>
	</header>
