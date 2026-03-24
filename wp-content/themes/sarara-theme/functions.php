<?php
/**
 * Sarara Theme - 関数ファイル
 *
 * テーマの機能登録・フック・アセット読み込みをまとめる。
 * テンプレート内で関数を定義しない（再宣言エラーや実行順の問題を防ぐ）。
 *
 * @package Sarara_Theme
 */

// 直接 URL から読み込まれた場合は処理しない（ファイルパス漏洩等のリスク低減）。
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * テーマのバージョン（キャッシュバスト用。style.css の Version と揃えると運用しやすい）
 */
define( 'SARARA_THEME_VERSION', '1.0.3' );

/**
 * 外部予約フォームの URL（未設定時は #。子テーマ等で `sarara_theme_reservation_url` フィルタを利用）
 *
 * @return string
 */
function sarara_theme_get_reservation_url() {
	$url = apply_filters( 'sarara_theme_reservation_url', '' );
	return $url !== '' ? $url : '#';
}

/**
 * プライバシーポリシーページの URL
 *
 * 1) 管理画面「設定」→「プライバシー」で指定したページ（wp_get_privacy_policy_url）
 * 2) スラッグが privacy-policy の固定ページ
 * 3) テンプレート「プライバシーポリシー」（page-privacy-policy.php）の固定ページ
 * 4) フィルタ sarara_theme_privacy_policy_url の値（デフォルトは /privacy-policy/）
 *
 * @return string
 */
function sarara_theme_get_privacy_policy_url() {
	if ( function_exists( 'wp_get_privacy_policy_url' ) ) {
		$wp_privacy = wp_get_privacy_policy_url();
		if ( is_string( $wp_privacy ) && $wp_privacy !== '' ) {
			return $wp_privacy;
		}
	}

	$by_slug = get_page_by_path( 'privacy-policy', OBJECT, 'page' );
	if ( $by_slug instanceof WP_Post && 'publish' === $by_slug->post_status ) {
		return get_permalink( $by_slug );
	}

	$by_template = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'publish',
			'posts_per_page'   => 1,
			'meta_key'         => '_wp_page_template',
			'meta_value'       => 'page-privacy-policy.php',
			'suppress_filters' => false,
			'no_found_rows'    => true,
		)
	);
	if ( ! empty( $by_template[0] ) && $by_template[0] instanceof WP_Post ) {
		return get_permalink( $by_template[0] );
	}

	return apply_filters( 'sarara_theme_privacy_policy_url', home_url( '/privacy-policy/' ) );
}

/**
 * テーマのセットアップ
 *
 * add_theme_support / register_nav_menus など、テーマの基本機能をここで登録する。
 */
function sarara_theme_setup() {
	// タイトルタグは WordPress に生成させ、テンプレート内で <title> を直書きしない（重複・XSSリスク回避）。
	add_theme_support( 'title-tag' );

	add_theme_support( 'post-thumbnails' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		)
	);

	register_nav_menus(
		array(
			// 管理画面・翻訳用ラベルは esc_html__ + テキストドメイン。
			'primary' => esc_html__( 'メインメニュー', 'sarara-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'sarara_theme_setup' );

/**
 * スクリプトとスタイルを読み込む
 *
 * 外部 URL は WordPress が許可リストで検証するが、ハンドル名はテーマ固有プレフィックスで衝突を避ける。
 */
function sarara_theme_scripts() {
	wp_enqueue_style(
		'sarara-style',
		get_stylesheet_uri(),
		array(),
		SARARA_THEME_VERSION
	);

	// Google Fonts（表示用 URL。enqueue の第2引数はエスケープ済み URL として扱われる）。
	wp_enqueue_style(
		'sarara-google-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;500;700&family=Noto+Sans+JP:wght@300;400;500&family=Noto+Sans:wght@300;400;500&family=Noto+Sans+KR:wght@300;400;500&family=Noto+Sans+SC:wght@300;400;500&family=Noto+Sans+TC:wght@300;400;500&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'sarara-swiper-css',
		'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
		array(),
		'11.0.0'
	);

	wp_enqueue_script(
		'sarara-swiper-js',
		'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
		array(),
		'11.0.0',
		true
	);

	wp_enqueue_script(
		'sarara-script',
		get_template_directory_uri() . '/js/script.js',
		array( 'jquery', 'sarara-swiper-js' ),
		SARARA_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sarara_theme_scripts' );

/**
 * ウィジェットエリアを登録
 */
function sarara_theme_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'サイドバー', 'sarara-theme' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'サイドバーウィジェットエリア', 'sarara-theme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'sarara_theme_widgets_init' );

/**
 * 抜粋の文字数
 *
 * @param int $length デフォルトの文字数.
 * @return int
 */
function sarara_theme_excerpt_length( $length ) {
	return 60;
}
add_filter( 'excerpt_length', 'sarara_theme_excerpt_length' );

/**
 * 抜粋末尾の省略記号（翻訳可能にする）
 *
 * @param string $more デフォルトの「続きを読む」HTML 等.
 * @return string
 */
function sarara_theme_excerpt_more( $more ) {
	// the_excerpt 経路ではコア・フィルタで処理されるため、ここは翻訳のみ（不要な esc_html で二重エスケープを避ける）。
	return __( '…', 'sarara-theme' );
}
add_filter( 'excerpt_more', 'sarara_theme_excerpt_more' );

/**
 * ヘッダー用：メニュー未設定時のフォールバック
 *
 * wp_nav_menu() からコールバックされるため、必ず wp_nav_menu より前に定義しておく（functions.php に置く）。
 * 出力する href / テキストは静的だが、将来動的にする場合は esc_url / esc_html を必ず通す。
 */
function sarara_theme_default_menu() {
	// アンカーは同一ページ内スクロール用。js/script.js の言語切替・スムーススクロールと href を一致させる。
	?>
	<ul class="nav-menu">
		<li><a href="<?php echo esc_url( '#about' ); ?>"><?php echo esc_html__( '当店について', 'sarara-theme' ); ?></a></li>
		<li><a href="<?php echo esc_url( '#plan' ); ?>"><?php echo esc_html__( '体験の流れ', 'sarara-theme' ); ?></a></li>
		<li><a href="<?php echo esc_url( '#access' ); ?>"><?php echo esc_html__( 'アクセス', 'sarara-theme' ); ?></a></li>
		<li><a href="<?php echo esc_url( '#news' ); ?>"><?php echo esc_html__( 'お知らせ', 'sarara-theme' ); ?></a></li>
	</ul>
	<?php
}

/**
 * フッター用：メニュー未設定時のフォールバック（ヘッダーと同様の理由で functions.php に配置）
 */
function sarara_theme_footer_default_menu() {
	?>
	<ul class="footer-menu">
		<li><a href="<?php echo esc_url( '#about' ); ?>"><?php echo esc_html__( '当店について', 'sarara-theme' ); ?></a></li>
		<li><a href="<?php echo esc_url( '#plan' ); ?>"><?php echo esc_html__( '体験の流れ', 'sarara-theme' ); ?></a></li>
		<li><a href="<?php echo esc_url( '#access' ); ?>"><?php echo esc_html__( 'アクセス', 'sarara-theme' ); ?></a></li>
		<li><a href="<?php echo esc_url( '#news' ); ?>"><?php echo esc_html__( 'お知らせ', 'sarara-theme' ); ?></a></li>
	</ul>
	<?php
}
