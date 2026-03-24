<?php
/**
 * Sarara Theme - フッターテンプレート
 *
 * 外部サイト・固定ページへのリンクは esc_url、表示テキストは esc_html 系で統一する。
 *
 * @package Sarara_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 運営会社など外部 URL は差し替えやすいよう変数化（カスタマイザー連携する場合は get_theme_mod + サニタイズコールバックへ）。
$sarara_company_url    = 'https://landmark3473.co.jp/';
$sarara_instagram_url  = 'https://www.instagram.com/kyoto.tea_ceremony/';
$sarara_shop_address     = '〒600-8307 京都府京都市下京区新町通七条上る辰巳町749-2';
$sarara_maps_share_url   = 'https://maps.app.goo.gl/4DymQpaHwnhZuXeo9';
$sarara_access_map_embed = 'https://www.google.com/maps?q=' . rawurlencode( $sarara_shop_address ) . '&hl=ja&z=17&output=embed';
?>
	<footer class="site-footer">
		<div class="footer">
			<div class="footer__top">
				<div class="footer__info">
					<div class="footer__logo">
						<?php
						if ( has_custom_logo() ) {
							the_custom_logo();
						} else {
							?>
							<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" width="200" height="60" loading="lazy" decoding="async">
							<?php
						}
						?>
					</div>
					<div class="footer__text">
						<?php
						// 住所・電話など固定文はテンプレート内の静的テキスト（DB 経由でないため XSS の典型的経路ではない）。
						// 多言語化する場合は esc_html_e() やブロックパターン化を検討。
						?>
						<p>
							<?php echo esc_html( $sarara_shop_address ); ?><br>
							<a href="<?php echo esc_url( $sarara_maps_share_url ); ?>" target="_blank" rel="noopener noreferrer" class="map"><?php echo esc_html__( 'Google マップ', 'sarara-theme' ); ?></a><br>
							<br>
							Tel. 075-XXX-XXXX<br>
							営業時間<br>
							昼の部 XXX - XXX<br>
							夜の部 XXX - XXX<br>
							定休日　XXX<br>
						</p>
						<a href="<?php echo esc_url( $sarara_instagram_url ); ?>" target="_blank" rel="noopener noreferrer">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/images/icon_instagram.svg' ); ?>" alt="<?php echo esc_attr__( 'Instagram', 'sarara-theme' ); ?>" width="24" height="24" loading="lazy" decoding="async">
							<?php echo esc_html__( 'Instagram', 'sarara-theme' ); ?>
						</a>
					</div>
				</div>

				<?php /* 店舗情報と予約ボタンの間に地図。id="access" でヘッダー・メニューの #access リンク先を維持 */ ?>
				<div id="access" class="footer__map">
					<iframe
						title="<?php echo esc_attr__( '店舗周辺の地図', 'sarara-theme' ); ?>"
						src="<?php echo esc_url( $sarara_access_map_embed ); ?>"
						width="100%"
						height="320"
						style="border:0;"
						allowfullscreen=""
						loading="lazy"
						referrerpolicy="no-referrer-when-downgrade"
					></iframe>
				</div>

				<div class="footer__nav">
					<a href="<?php echo esc_url( '#reserve' ); ?>" class="reserve-button"><?php echo esc_html__( 'ご予約はこちら', 'sarara-theme' ); ?></a>
					<nav aria-label="<?php echo esc_attr__( 'フッターナビゲーション', 'sarara-theme' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'container'      => false,
								'menu_class'     => 'footer-menu',
								'fallback_cb'    => 'sarara_theme_footer_default_menu',
							)
						);
						?>
					</nav>
				</div>
			</div>

			<div class="footer__bottom">
				<div class="footer__links">
					<a href="<?php echo esc_url( $sarara_company_url ); ?>" target="_blank" rel="noopener noreferrer">運営会社</a>
					<span class="separator">|</span>
					<a href="<?php echo esc_url( sarara_theme_get_privacy_policy_url() ); ?>" class="sarara-privacy-policy-link"><?php echo esc_html__( 'プライバシーポリシー', 'sarara-theme' ); ?></a>
				</div>
				<p class="copyright">
					<?php
					printf(
						/* translators: %s: 現在の年（グリニッジ標準時） */
						esc_html__( 'Copyright © %s 京都 茶室さらら. All rights reserved.', 'sarara-theme' ),
						esc_html( gmdate( 'Y' ) )
					);
					?>
				</p>
			</div>
		</div>
	</footer>
</div><!-- .wrapper -->

<?php wp_footer(); ?>
</body>
</html>
