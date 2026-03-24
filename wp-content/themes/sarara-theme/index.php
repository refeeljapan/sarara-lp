<?php
/**
 * Sarara Theme - メインテンプレートファイル
 *
 * メインクエリのループ内では、タイトル・日付・パーマリンクを必ずエスケープしてから出力する。
 * the_excerpt() は the_excerpt フィルタ経由のため、抜粋に HTML を含める場合は管理画面・フィルタ側の信頼性に注意。
 *
 * @package Sarara_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

<main id="main" class="site-main">
	<?php
	/*
	 * 背景動画: front-page.php が無い場合のみ、トップはこの index が使われる（is_front_page）。
	 * 固定ページをフロントにしたときの「投稿ページ」では is_home のみ true（ここにも動画を出すかは好みで調整可）。
	 */
	if ( ( is_front_page() || is_home() ) && ! is_paged() ) :
		?>
	<section class="sec-slider sec-slider--blog-hero" aria-label="<?php echo esc_attr__( 'メインビジュアル', 'sarara-theme' ); ?>">
		<?php get_template_part( 'template-parts/hero', 'bg-video' ); ?>
	</section>
		<?php
	endif;
	?>
	<div class="container">
		<?php
		if ( have_posts() ) :
			// 投稿がある場合、ループで表示
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="entry-header">
						<h2 class="entry-title">
							<a href="<?php echo esc_url( get_permalink() ); ?>">
								<?php echo esc_html( get_the_title() ); ?>
							</a>
						</h2>
						<div class="entry-meta">
							<span class="posted-on">
								<?php echo esc_html( get_the_date() ); ?>
							</span>
							<span class="byline">
								<?php echo esc_html__( '投稿者: ', 'sarara-theme' ); ?>
								<?php echo esc_html( get_the_author() ); ?>
							</span>
						</div>
					</header>

					<div class="entry-content">
						<?php the_excerpt(); ?>
					</div>

					<footer class="entry-footer">
						<a href="<?php echo esc_url( get_permalink() ); ?>" class="read-more">
							<?php echo esc_html__( '続きを読む', 'sarara-theme' ); ?>
						</a>
					</footer>
				</article>
				<?php
			endwhile;

			// ページネーション
			the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => esc_html__( '前へ', 'sarara-theme' ),
				'next_text' => esc_html__( '次へ', 'sarara-theme' ),
			) );

		else :
			// 投稿がない場合
			?>
			<div class="no-posts">
				<h2><?php echo esc_html__( '投稿が見つかりません', 'sarara-theme' ); ?></h2>
				<p><?php echo esc_html__( '申し訳ございませんが、該当する投稿が見つかりませんでした。', 'sarara-theme' ); ?></p>
			</div>
			<?php
		endif;
		?>
	</div>
</main>

<?php
get_footer();
