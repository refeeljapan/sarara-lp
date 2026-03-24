<?php
/**
 * Template Name: プライバシーポリシー
 *
 * 京都 茶室さらら（本サイト・本サービス）専用。運営はランドマークプランニング株式会社。
 * 固定ページのスラッグ例: privacy-policy
 *
 * @package Sarara_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header( 'privacy' );

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		?>

<main id="main" class="site-main page-privacy-policy">
	<div class="container">
		<article class="privacy-content">
			<header class="page-header">
				<h1 class="page-title">
					<span class="page-title__en" lang="en"><?php echo esc_html__( 'PRIVACY POLICY', 'sarara-theme' ); ?></span>
					<span class="page-title__ja"><?php echo esc_html( get_the_title() ); ?></span>
				</h1>
				<p class="privacy-scope">
					<?php echo esc_html__( '本ポリシーは、ランドマークプランニング株式会社（以下「当社」といいます）が運営する茶道体験「京都 茶室さらら」（以下「本サービス」といいます）に関する公式ウェブサイト（以下「本サイト」といいます）および本サービスの提供に際して取り扱う個人情報にのみ適用されます。当社のその他の事業・サイトについては、別途定める方針に従います。', 'sarara-theme' ); ?>
				</p>
			</header>

			<div class="page-content">
				<div class="privacy-box">
					<p>
						<?php echo esc_html__( '当社は、本サイトを通じて取得した個人情報の取扱いに関し、「個人情報の保護に関する法律」（以下「個人情報保護法」といいます）、個人情報保護に関するガイドライン等の指針、その他個人情報保護に関する関係法令を遵守します。', 'sarara-theme' ); ?>
					</p>
				</div>

				<div class="privacy-box">
					<p class="privacy-box__ttl"><?php echo esc_html__( '第１条（個人情報の定義）', 'sarara-theme' ); ?></p>
					<p>
						<?php echo esc_html__( '「個人情報」とは、個人情報保護法にいう「個人情報」を指し、生存する個人に関する情報であって、当該情報に含まれる氏名、生年月日その他の記述等により特定の個人を識別することができるもの、又は個人識別符号が含まれるものをいいます。', 'sarara-theme' ); ?>
					</p>
				</div>

				<div class="privacy-box">
					<p class="privacy-box__ttl"><?php echo esc_html__( '第２条（個人情報の利用目的）', 'sarara-theme' ); ?></p>
					<p>
						<?php echo esc_html__( '1. 当社は、取得したお客様の個人情報を、本条で定める利用目的の達成に必要な範囲内でのみ利用いたします。', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '2. 個人情報の利用目的は、以下の通りです。', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '（1）本サービス（茶道体験のご予約・お申込み）に係る受付、確認、ご連絡、当日のご案内、変更・キャンセル等の手続きのため。', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '（2）本サービス又は当社が提供する関連情報のご案内、電子メールや資料の送付のため。', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '（3）お問い合わせへの対応、本人確認のため。', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '（4）決済代行、不正利用防止等、お支払いに関する事務の遂行のため。', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '（5）本サイトの利用状況の分析、サービス品質の向上、新サービスの検討のため（個人を識別できない形式に加工した統計情報の作成を含みます）。', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '（6）その他、上記の利用目的に付随する目的のため。', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '3. 前項の目的の範囲を超えて個人情報を利用する場合には、法令で認められる場合を除き、事前に適切な方法でお客様から同意を得るものとします。', 'sarara-theme' ); ?>
					</p>
				</div>

				<div class="privacy-box">
					<p class="privacy-box__ttl"><?php echo esc_html__( '第３条（取得する情報及び取得方法）', 'sarara-theme' ); ?></p>
					<p>
						<?php echo esc_html__( '1. 当社が取得する情報の例は、以下の通りです。', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '・お客様の属性情報：氏名、住所、電話番号、電子メールアドレス、国籍、言語、年代等', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '・予約・来店に関する情報：予約日時、参加人数、ご要望・お問い合わせ内容等', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '・お支払いに関する情報：決済に必要な情報（クレジットカード番号等は決済事業者が直接取得する場合を含みます）', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '・本サイトの利用に伴う技術情報：Cookie、アクセスログ、端末情報、IPアドレス等', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '2. 取得方法は、主に本サイト上の入力フォーム、電子メール、電話、予約システム、来店時の口頭又は書面（電磁的記録を含みます）によるものです。取得にあたっては、適法かつ公正な方法によるものとします。', 'sarara-theme' ); ?>
					</p>
				</div>

				<div class="privacy-box">
					<p class="privacy-box__ttl"><?php echo esc_html__( '第４条（第三者への提供）', 'sarara-theme' ); ?></p>
					<p>
						<?php echo esc_html__( '1. 当社は、お客様の個人情報を、あらかじめご本人の同意を得ることなく第三者に提供しません。ただし、次の各号に該当する場合は、ご本人の同意を得ることなく提供することがあります。', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '（1）人の生命、身体又は財産の保護のために必要がある場合であって、ご本人の同意を得ることが困難であるとき', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '（2）公衆衛生の向上又は児童の健全な育成の推進のために特に必要がある場合であって、ご本人の同意を得ることが困難であるとき', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '（3）国の機関若しくは地方公共団体又はその委託を受けた者が法令の定める事務を遂行することに対して協力する必要がある場合であって、ご本人の同意を得ることにより当該事務の遂行に支障を及ぼすおそれがあるとき', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '（4）その他法令で認められる場合', 'sarara-theme' ); ?>
					</p>
					<p>
						<?php echo esc_html__( '2. クレジットカード決済等に際し、当社がお客様から収集した氏名、電話番号、電子メールアドレス、インターネット利用環境に関する情報等が、カード発行会社による不正利用検知・防止の目的で当該発行会社に提供されることがあります。発行会社が外国にある場合、これらの情報が当該国に移転されることがあります。当社では、お客様から収集した情報のみでは、ご利用のカード発行会社及び所在国を特定できない場合があります。外国における個人情報保護制度に関する情報は、個人情報保護委員会のウェブサイト（https://www.ppc.go.jp/）等をご参照ください。', 'sarara-theme' ); ?>
					</p>
					<p>
						<?php echo esc_html__( '3. お客様が未成年の場合は、親権者又は後見人の同意を得た上で本サービスをご利用ください。', 'sarara-theme' ); ?>
					</p>
				</div>

				<div class="privacy-box">
					<p class="privacy-box__ttl"><?php echo esc_html__( '第５条（個人データの共同利用）', 'sarara-theme' ); ?></p>
					<p>
						<?php echo esc_html__( '当社は、本サイト及び本サービスに係る個人データについて、第三者との共同利用は行いません。', 'sarara-theme' ); ?>
					</p>
				</div>

				<div class="privacy-box">
					<p class="privacy-box__ttl"><?php echo esc_html__( '第６条（取扱いの委託）', 'sarara-theme' ); ?></p>
					<p>
						<?php echo esc_html__( '当社は、本サービスの提供にあたり、利用目的の範囲内で、予約システムの運用、決済処理、メール配信、サーバー・ホスティング等の業務を外部事業者に委託することがあります。この場合、当社は、個人情報を適正に取り扱うと認められる委託先を選定し、契約において安全管理、秘密保持、再委託の条件その他必要事項を定め、適切に監督します。', 'sarara-theme' ); ?>
					</p>
				</div>

				<div class="privacy-box">
					<p class="privacy-box__ttl"><?php echo esc_html__( '第７条（安全管理措置）', 'sarara-theme' ); ?></p>
					<p>
						<?php echo esc_html__( '当社は、お客様の個人情報を正確かつ最新の内容に保つよう努めるとともに、個人情報への不正アクセス、漏えい、滅失又は毀損の防止その他の安全管理のために、必要かつ適切な措置を講じます。', 'sarara-theme' ); ?>
					</p>
				</div>

				<div class="privacy-box">
					<p class="privacy-box__ttl"><?php echo esc_html__( '第８条（法令遵守）', 'sarara-theme' ); ?></p>
					<p>
						<?php echo esc_html__( '当社は、個人情報の取得、利用その他一切の取扱いについて、個人情報保護法その他の関係法令、ガイドライン及び本ポリシーを遵守します。', 'sarara-theme' ); ?>
					</p>
				</div>

				<div class="privacy-box">
					<p class="privacy-box__ttl"><?php echo esc_html__( '第９条（Cookie（クッキー）等について）', 'sarara-theme' ); ?></p>
					<p>
						<?php echo esc_html__( '本サイトでは、サービス向上やアクセス解析のため、Cookie 又はこれに類する技術を使用することがあります。お客様はブラウザの設定により Cookie の受け取りを拒否できますが、その場合、本サイトの一部機能が利用できないことがあります。', 'sarara-theme' ); ?>
					</p>
				</div>

				<div class="privacy-box">
					<p class="privacy-box__ttl"><?php echo esc_html__( '第１０条（開示・訂正・利用停止等・苦情・問い合わせ窓口）', 'sarara-theme' ); ?></p>
					<p>
						<?php echo esc_html__( '当社は、個人情報の取扱いに関するお客様からの開示、訂正、利用停止等のご請求、苦情及びお問い合わせについて、個人情報保護法に従い速やかに対応いたします。ご連絡は下記窓口までお願いいたします。', 'sarara-theme' ); ?>
					</p>
					<p class="privacy-contact">
						<?php echo esc_html__( '【個人情報のお問い合わせ窓口】', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( 'ランドマークプランニング株式会社（京都 茶室さらら 個人情報お問い合わせ担当）', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( '〒600-8307 京都府京都市下京区新町通七条上る辰巳町749-2（茶室さらら）', 'sarara-theme' ); ?><br>
						<?php echo esc_html__( 'TEL：075-XXX-XXXX（代表・茶室さらら）', 'sarara-theme' ); ?><br>
						<?php
						$sarara_privacy_mail = apply_filters( 'sarara_theme_privacy_contact_email', '' );
						if ( $sarara_privacy_mail !== '' ) {
							echo esc_html__( 'メール：', 'sarara-theme' );
							echo esc_html( $sarara_privacy_mail );
						} else {
							echo esc_html__( 'メール：当サイトのお問い合わせフォーム又は上記電話にてご連絡ください。', 'sarara-theme' );
						}
						?>
						<br>
						<a href="<?php echo esc_url( 'https://landmark3473.co.jp/' ); ?>" class="privacy-contact__link" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( '運営会社コーポレートサイト', 'sarara-theme' ); ?></a>
					</p>
				</div>

				<div class="privacy-box">
					<p class="privacy-box__ttl"><?php echo esc_html__( '第１１条（継続的改善）', 'sarara-theme' ); ?></p>
					<p>
						<?php echo esc_html__( '当社は、個人情報保護に関する社内体制の整備、従業者教育及び見直し等を通じて、個人情報の取扱いの継続的な改善に努めます。', 'sarara-theme' ); ?>
					</p>
				</div>

				<div class="privacy-box">
					<p class="privacy-box__ttl"><?php echo esc_html__( '第１２条（改定）', 'sarara-theme' ); ?></p>
					<p>
						<?php echo esc_html__( '当社は、本ポリシーの内容を適宜見直し、改善に努めます。本ポリシーを変更する場合、変更後の内容は、当社所定の方法によりお客様に通知し、又は本サイトに掲載した時点から効力を生じるものとします。', 'sarara-theme' ); ?>
					</p>
				</div>

				<div class="privacy-box privacy-box--close">
					<p><?php echo esc_html__( '以上', 'sarara-theme' ); ?></p>
				</div>

				<p class="policy-date"><?php echo esc_html__( '制定日：', 'sarara-theme' ); ?><?php echo esc_html( gmdate( 'Y年n月j日' ) ); ?></p>
			</div>
		</article>
	</div>
</main>

		<?php
	endwhile;
endif;

get_footer( 'privacy' );
