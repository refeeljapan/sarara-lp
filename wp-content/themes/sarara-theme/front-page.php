<?php
/**
 * Sarara Theme - トップページテンプレート
 *
 * ループ外の静的画像パスは esc_url( get_template_directory_uri() . '...' ) で URL をエスケープする。
 * 投稿一覧は WP_Query を使い、ループ後に必ず wp_reset_postdata()（メインクエリの汚染防止）。
 *
 * @package Sarara_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

<main id="main" class="site-main">
	
	<!-- メインビジュアルスライダー（背面にループ動画。圧縮ファイルは assets/videos/encode-header-video.sh で生成） -->
	<section class="sec-slider">
		<?php get_template_part( 'template-parts/hero', 'bg-video' ); ?>
		<div class="top-slider swiper">
			<div class="swiper-wrapper">
				<div class="swiper-slide">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/main_01.jpg' ); ?>" alt="茶室さらら メインビジュアル" class="pc-only">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/main_01_sp.jpg' ); ?>" alt="茶室さらら メインビジュアル" class="sp-only">
				</div>
				<div class="swiper-slide">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/main_02.jpg' ); ?>" alt="茶室の風景" class="pc-only">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/main_02_sp.jpg' ); ?>" alt="茶室の風景" class="sp-only">
				</div>
				<div class="swiper-slide">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/main_03.jpg' ); ?>" alt="お茶とお菓子" class="pc-only">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/main_03_sp.jpg' ); ?>" alt="お茶とお菓子" class="sp-only">
				</div>
			</div>
			<h1 class="main-text">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			</h1>
			<p class="scroll">SCROLL</p>
		</div>
	</section>

	<!-- イントロセクション（文字の下に画像が左へ流れる。同一サイズで cover トリミング） -->
	<section class="sec-intro">
		<div class="text fadein">
			<?php
			get_template_part(
				'template-parts/section',
				'heading',
				array(
					'en'             => 'INTRO',
					'ja'             => __( '歴史香る祇園で<br>本格茶室体験を', 'sarara-theme' ),
					'tag'            => 'h2',
					'wrap_class'     => '',
					'heading_class'  => 'sec-heading sec-intro__heading',
				)
			);
			?>
			<p>
				<?php echo esc_html__( '京都、築100年の歴史ある町家で、本格的な茶会体験をしてみませんか？', 'sarara-theme' ); ?><br>
				<?php echo esc_html__( '歴史・文化の中心地、祇園で本格的な茶室体験をお楽しみいただく―。京都の伝統を守りながら、心安らぐ茶の湯の世界をご提供。季節を感じる和菓子とともに、丁寧に点てた抹茶をお楽しみいただけます。', 'sarara-theme' ); ?><br>
				<?php echo esc_html__( '静寂に包まれた空間で、日常を忘れる至福のひとときを。', 'sarara-theme' ); ?>
			</p>
		</div>
		<?php
		$assets_uri  = get_template_directory_uri() . '/assets/images';
		$intro_images = array(
			array( 'src' => 'tate3.webp', 'alt' => __( '茶室の様子', 'sarara-theme' ) ),
			array( 'src' => 'yoko5.webp', 'alt' => __( '茶室の風景', 'sarara-theme' ) ),
			array( 'src' => 'yoko8.webp', 'alt' => __( '茶の湯の時間', 'sarara-theme' ) ),
			array( 'src' => 'room.webp', 'alt' => __( '茶室の一室', 'sarara-theme' ) ),
			array( 'src' => 'tate4.webp', 'alt' => __( '茶室のしつらえ', 'sarara-theme' ) ),
		);
		?>
		<div class="sec-intro__img-scroll-wrap fadein" aria-hidden="true">
			<div class="sec-intro__img-scroll">
				<div class="sec-intro__img-scroll-inner">
					<?php foreach ( $intro_images as $img ) : ?>
						<img src="<?php echo esc_url( $assets_uri . '/' . $img['src'] ); ?>" alt="<?php echo esc_attr( $img['alt'] ); ?>" width="560" height="400" loading="lazy" decoding="async">
					<?php endforeach; ?>
					<?php foreach ( $intro_images as $img ) : ?>
						<img src="<?php echo esc_url( $assets_uri . '/' . $img['src'] ); ?>" alt="" role="presentation" width="560" height="400" loading="lazy" decoding="async">
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- 当店について（茶道の魅力・CHARM 構成） -->
	<?php
	$sarara_about_uri = get_template_directory_uri() . '/assets/images';
	$sarara_charms     = array(
		array(
			'title' => __( '禅（Zen）にも通じる美しい所作', 'sarara-theme' ),
			'desc'  => __( '無駄のない洗練された和の動きを体験することで、自然と姿勢が整い、心身の調和を感じることができます。', 'sarara-theme' ),
		),
		array(
			'title' => __( '「おもてなし（Omotenashi）」の真髄を知る', 'sarara-theme' ),
			'desc'  => __( '亭主が客人を深く思いやる茶道の精神。その根底にある日本独自の「他者への敬意と思いやり」を肌で学ぶことができます。', 'sarara-theme' ),
		),
		array(
			'title' => __( '一期一会（Ichigo-Ichie）と四季の美しさ', 'sarara-theme' ),
			'desc'  => __( '「この瞬間は二度と巡ってこない」という一期一会の哲学や、和菓子・茶道具から日本の繊細な季節感を味わい、心がふわりと温かくなります。', 'sarara-theme' ),
		),
		array(
			'title' => __( '心をととのえるマインドフルネスな時間', 'sarara-theme' ),
			'desc'  => __( 'お湯の沸く音に耳を澄ませ、お茶を点てるゆっくりとした動作に集中することで、旅の疲れや日常のストレスから解放され、心が静かに落ち着きます。', 'sarara-theme' ),
		),
		array(
			'title' => __( '日本の礼儀作法を深く理解する', 'sarara-theme' ),
			'desc'  => __( 'お辞儀の仕方や相手を敬う美しい立ち居振る舞いを知ることで、日本での滞在がより有意義になり、異文化への理解が深まります。', 'sarara-theme' ),
		),
	);
	?>
	<section id="about" class="sec-about sec-about-charm">
		<div class="sec-about__inner c_wide">
			<div class="sec-about__hero charm_pc_flex">
				<div class="sec-about__hero-text charm_pc_left_box fadein">
					<?php
					get_template_part(
						'template-parts/section',
						'heading',
						array(
							'en'             => 'CHARM',
							'ja'             => __( '日本の心「おもてなし」に触れ、<br>日常に静寂と豊かさを', 'sarara-theme' ),
							'tag'            => 'h2',
							'wrap_class'     => '',
							'heading_class'  => 'sec-heading sec-about__ttl sec_ttl',
						)
					);
					?>
					<div class="sec-about__intro-desc top_about_desc">
						<?php
						$sarara_about_lead = __(
							'茶室さららでは、日本の伝統文化である茶道を通して、<br>世界中の皆様に「おもてなしの心」と、<br>ご帰国後の日常をも豊かにする小さな気づきをお伝えしています。',
							'sarara-theme'
						);
						?>
						<p class="sec-about__intro-lead"><?php echo wp_kses( $sarara_about_lead, array( 'br' => array() ) ); ?></p>
						<p><?php echo esc_html__( 'はじめての方、正座が苦手な方でもご安心ください。', 'sarara-theme' ); ?></p>
						<p><?php echo esc_html__( '言葉の壁を越えて、一つ一つ丁寧にお伝えいたします。', 'sarara-theme' ); ?></p>
					</div>
				</div>
				<div class="sec-about__hero-img charm_pc_right_box fadein delay">
					<figure class="sec-about__figure top_about_img">
						<img src="<?php echo esc_url( $sarara_about_uri . '/about_01.webp' ); ?>" alt="<?php echo esc_attr__( '茶室さららの茶室イメージ', 'sarara-theme' ); ?>" width="800" height="600" loading="lazy" decoding="async" class="sec-about__img">
					</figure>
				</div>
			</div>

			<div class="sec-about__lower charm_list_pc_flex">
				<div class="sec-about__lower-imgs top_about_img_wrap fadein">
					<figure class="sec-about__figure sec-about__figure--01 top_about_img">
						<img src="<?php echo esc_url( $sarara_about_uri . '/yoko2.webp' ); ?>" alt="<?php echo esc_attr__( '茶道体験の様子', 'sarara-theme' ); ?>" width="640" height="480" loading="lazy" decoding="async" class="sec-about__img">
					</figure>
					<figure class="sec-about__figure sec-about__figure--03 top_about_img">
						<img src="<?php echo esc_url( $sarara_about_uri . '/yoko6.webp' ); ?>" alt="<?php echo esc_attr__( '茶の湯の時間', 'sarara-theme' ); ?>" width="640" height="480" loading="lazy" decoding="async" class="sec-about__img">
					</figure>
				</div>
				<div class="sec-about__charm-wrap top_charm_list_wrap fadein delay">
					<p class="sec-about__charm-lead top_intro_ttl"><?php echo esc_html__( '体験を通じて、こんなお気づきをお持ち帰りいただけます。', 'sarara-theme' ); ?></p>
					<ul class="sec-about__charm-list top_charm_list" role="list">
						<?php
						foreach ( $sarara_charms as $ci => $ch ) :
							$n = $ci + 1;
							?>
						<li class="sec-about__charm-item top_charm_list_box fadein">
							<span class="sec-about__charm-num charm_list_num en" aria-hidden="true">
								<span class="sec-about__charm-num-label l1">CHARM</span>
								<span class="sec-about__charm-num-digit l2"><?php echo esc_html( (string) $n ); ?></span>
							</span>
							<div class="sec-about__charm-detail top_charm_list_detail">
								<h3 class="sec-about__charm-item-ttl"><?php echo esc_html( $ch['title'] ); ?></h3>
								<p class="sec-about__charm-item-desc"><?php echo esc_html( $ch['desc'] ); ?></p>
							</div>
						</li>
							<?php
						endforeach;
						?>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- 体験の流れ（#plan はナビ用アンカーを維持） -->
	<section id="plan" class="sec-menu sec-exp-flow">
		<div>
			<div class="text fadein">
				<?php
				get_template_part(
					'template-parts/section',
					'heading',
					array(
						'en'             => 'FLOW',
						'ja'             => __( '体験の流れ', 'sarara-theme' ),
						'tag'            => 'h2',
						'wrap_class'     => '',
						'heading_class'  => 'sec-heading sec-menu__heading',
					)
				);
				?>
			</div>
			<?php
			$flow_assets = get_template_directory() . '/assets/images';
			$flow_uri    = get_template_directory_uri() . '/assets/images';
			$exp_flow_steps = array(
				array(
					'img_primary' => 'yoko7.webp',
					'img_fallback' => 'intro_01.webp',
					'phase' => __( 'お迎えと準備', 'sarara-theme' ),
					'title' => __( '待合と清めの儀', 'sarara-theme' ),
					'desc'  => __( '露地の待合へ亭主がお迎えに上がります。手水（つくばい）で手と口を清め、日常から離れた静寂な茶室へとご案内し、体験の流れをご説明します。', 'sarara-theme' ),
				),
				array(
					'img_primary' => 'about_02.webp',
					'img_fallback' => 'about_01.webp',
					'phase' => __( '先生のお手本・濃茶の提供', 'sarara-theme' ),
					'title' => __( '濃茶のおもてなし', 'sarara-theme' ),
					'desc'  => __( '亭主が本格的なお点前で、最高のおもてなしである「濃茶」を練り上げます。季節の美しい和菓子と共に、その奥深い風味をご堪能いただきます。正座が苦手な方のためテーブル席のご用意もございます。', 'sarara-theme' ),
				),
				array(
					'img_primary' => 'yoko3.webp',
					'img_fallback' => 'about_02.webp',
					'phase' => __( '茶道体験', 'sarara-theme' ),
					'title' => __( '薄茶のお点前体験', 'sarara-theme' ),
					'desc'  => __( '亭主の丁寧なサポートのもと、ご自身で茶筅を振り「薄茶」を点てる体験をします。伝統的な道具に触れ、自ら点てたお茶の味わいをお楽しみください。', 'sarara-theme' ),
				),
				array(
					'img_primary' => 'about_3.webp',
					'img_fallback' => 'about_01.webp',
					'phase' => __( '町家サロン・ティータイム', 'sarara-theme' ),
					'title' => __( '茶の湯の語らい', 'sarara-theme' ),
					'desc'  => __( '茶室での体験の後は、リラックスした雰囲気の中でお茶と京都で有名なお菓子をいただきながら、茶道の精神や歴史、体験での疑問など、皆様からのご質問にお答えいたします。', 'sarara-theme' ),
				),
			);
			?>
			<ul class="exp-flow-list" role="list">
				<?php
				foreach ( $exp_flow_steps as $index => $step ) :
					$file = file_exists( $flow_assets . '/' . $step['img_primary'] ) ? $step['img_primary'] : $step['img_fallback'];
					$src  = $flow_uri . '/' . $file;
					$pos  = (int) $index + 1;
					?>
				<li class="exp-flow-item fadein exp-flow-item--pos-<?php echo esc_attr( (string) $pos ); ?>">
					<figure class="exp-flow-item__figure">
						<img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $step['title'] ); ?>" width="360" height="270" loading="lazy" decoding="async" class="exp-flow-item__img">
					</figure>
					<div class="exp-flow-item__detail">
						<div class="exp-flow-item__numrow">
							<span class="exp-flow-item__num" aria-hidden="true"><?php echo esc_html( (string) $pos ); ?></span>
							<span class="exp-flow-item__phase"><?php echo esc_html( $step['phase'] ); ?></span>
						</div>
						<h3 class="exp-flow-item__ttl"><?php echo esc_html( $step['title'] ); ?></h3>
						<p class="exp-flow-item__desc"><?php echo esc_html( $step['desc'] ); ?></p>
					</div>
				</li>
					<?php
				endforeach;
				?>
			</ul>
		</div>
	</section>

	<?php
	$sarara_reservation_url = sarara_theme_get_reservation_url();
	?>
	<section id="reserve" class="sec-reserve" aria-labelledby="reserve-heading">
		<div class="sec-reserve__inner">
			<h2 id="reserve-heading" class="sec-reserve__title fadein">
				<?php echo esc_html__( 'ご予約のご案内', 'sarara-theme' ); ?>
			</h2>
			<table class="sec-reserve__table fadein">
				<tbody>
					<tr>
						<th scope="row"><?php echo esc_html__( '金額', 'sarara-theme' ); ?></th>
						<td><?php echo esc_html__( '8,000円（税込8,800円／お一人様）', 'sarara-theme' ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( '定員', 'sarara-theme' ); ?></th>
						<td><?php echo esc_html__( '2名～5名様', 'sarara-theme' ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( '所用時間', 'sarara-theme' ); ?></th>
						<td><?php echo esc_html__( '90分（短縮可能）', 'sarara-theme' ); ?></td>
					</tr>
				</tbody>
			</table>
			<p class="sec-reserve__cta-wrap fadein">
				<a href="<?php echo esc_url( $sarara_reservation_url ); ?>" class="reserve-button sec-reserve__cta"<?php echo $sarara_reservation_url !== '#' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
					<?php echo esc_html__( 'ご予約はこちらから', 'sarara-theme' ); ?>
				</a>
			</p>
		</div>
	</section>

	<!-- お知らせセクション（背景：info 系 → news_bg → intro の順で最初に存在するファイルを使用） -->
	<?php
	$sarara_news_dir = get_template_directory() . '/assets/images';
	$sarara_news_uri = get_template_directory_uri() . '/assets/images';
	$sarara_news_candidates = array( 'info.webp', 'innfo.webp', 'news_bg.webp', 'intro_01.webp' );
	$sarara_news_file       = 'intro_01.webp';
	foreach ( $sarara_news_candidates as $sarara_news_cand ) {
		if ( file_exists( $sarara_news_dir . '/' . $sarara_news_cand ) ) {
			$sarara_news_file = $sarara_news_cand;
			break;
		}
	}
	$sarara_news_style = sprintf(
		'--sarara-news-bg:url(%s)',
		esc_url( $sarara_news_uri . '/' . $sarara_news_file )
	);
	?>
	<section id="news" class="sec-news" style="<?php echo esc_attr( $sarara_news_style ); ?>">
		<div>
			<div class="ttl-wrap fadein">
				<div class="ttl-wrap__head">
					<?php
					get_template_part(
						'template-parts/section',
						'heading',
						array(
							'en'             => 'NEWS',
							'ja'             => __( 'お知らせ', 'sarara-theme' ),
							'tag'            => 'h2',
							'wrap_class'     => '',
							'heading_class'  => 'sec-heading sec-news__heading',
						)
					);
					?>
				</div>
				<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php echo esc_html__( '一覧へ', 'sarara-theme' ); ?></a>
			</div>
			<dl class="fadein delay">
				<?php
				// サブループ：$wpdb->prepare 直書きは避け、WP_Query 経由で引数がエスケープされる。
				$args       = array(
					'post_type'      => 'post',
					'posts_per_page' => 4,
					'orderby'        => 'date',
					'order'          => 'DESC',
					'no_found_rows'  => true,
				);
				$news_query = new WP_Query( $args );

				if ( $news_query->have_posts() ) :
					while ( $news_query->have_posts() ) :
						$news_query->the_post();
						?>
						<dt><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></dt>
						<dd>
							<a href="<?php echo esc_url( get_permalink() ); ?>">
								<?php echo esc_html( get_the_title() ); ?>
							</a>
						</dd>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					// 投稿がない場合のプレースホルダ（実 URL が決まったら esc_url で href を出力）。
					?>
					<dt>2026.02.01</dt>
					<dd><a href="<?php echo esc_url( '#' ); ?>"><?php echo esc_html__( '春の特別茶会のご案内', 'sarara-theme' ); ?></a></dd>
					<dt>2026.01.15</dt>
					<dd><a href="<?php echo esc_url( '#' ); ?>"><?php echo esc_html__( '冬季限定和菓子のご提供を開始いたしました', 'sarara-theme' ); ?></a></dd>
					<dt>2025.12.20</dt>
					<dd><a href="<?php echo esc_url( '#' ); ?>"><?php echo esc_html__( '年末年始の営業についてのお知らせ', 'sarara-theme' ); ?></a></dd>
					<dt>2025.11.10</dt>
					<dd><a href="<?php echo esc_url( '#' ); ?>"><?php echo esc_html__( '茶室体験コース リニューアルのお知らせ', 'sarara-theme' ); ?></a></dd>
					<?php
				endif;
				?>
			</dl>
		</div>
	</section>

</main>

<?php
get_footer();
