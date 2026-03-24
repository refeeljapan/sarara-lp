<?php
/**
 * Sarara Theme - ヘッダーテンプレート
 *
 * 画面に出す値はコンテキストに応じて esc_url / esc_attr / esc_html を使い分ける（XSS 対策）。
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
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="wrapper">
	<header class="site-header">
		<div class="header">
			<div class="header__logo">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php
					if ( has_custom_logo() ) {
						// the_custom_logo() はコア側でエスケープ済みのマークアップを出力。
						the_custom_logo();
					} else {
						?>
						<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>">
						<?php
					}
					?>
				</a>
			</div>

			<div class="header__nav" id="site-navigation">

				<nav class="nav-left" aria-label="<?php echo esc_attr__( 'メインナビゲーション', 'sarara-theme' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'nav-menu',
							'fallback_cb'    => 'sarara_theme_default_menu',
						)
					);
					?>
				</nav>

				<div class="nav-right">
					<ul>
						<li>
							<?php
							// 外部 SNS URL は管理者が変更するならテーマカスタマイザー化し、出力時に esc_url を推奨。
							$sarara_instagram_url = 'https://www.instagram.com/kyoto.tea_ceremony/';
							?>
							<a href="<?php echo esc_url( $sarara_instagram_url ); ?>" target="_blank" rel="noopener noreferrer">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/images/icon_instagram.svg' ); ?>" alt="<?php echo esc_attr__( 'Instagram', 'sarara-theme' ); ?>" width="24" height="24" loading="lazy" decoding="async">
								<?php echo esc_html__( 'Instagram', 'sarara-theme' ); ?>
							</a>
						</li>
					</ul>

					<!-- 言語切り替え（現状はフロント用の UI。文言は翻訳関数で統一） -->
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

					<a href="<?php echo esc_url( '#reserve' ); ?>" class="reserve-button"><?php echo esc_html__( 'ご予約はこちら', 'sarara-theme' ); ?></a>
				</div>
			</div>

			<button type="button" class="hamburger" id="js-hamburger" aria-expanded="false" aria-controls="site-navigation" aria-label="<?php echo esc_attr__( 'メニューを開く', 'sarara-theme' ); ?>">
				<span aria-hidden="true"></span>
				<span aria-hidden="true"></span>
				<span aria-hidden="true"></span>
			</button>
		</div>
	</header>
