LP 埋め込み用アセット置き場
============================

images/  … 静止画（JPG / PNG / WebP / SVG など）
images/  … LP用静止画
  exp_flow_01.webp ～ exp_flow_04.webp … 「体験の流れ」4ステップ用（無い場合は intro/menu/about の画像にフォールバック）
  news_bg.webp … 「お知らせ」セクションの薄い背景用（無い場合は intro_01.webp を使用）

videos/  … 動画（MP4 / WebM など）
  header_video.mp4 … 元データ
  header-bg.mp4 … ffmpeg で軽量化したヒーロー用（encode-header-video.sh で生成）
  encode-header-video.sh … 音声削除・libx264・CRF28・faststart（要: ffmpeg インストール）

テンプレートからの参照例（PHP）:
  get_template_directory_uri() . '/assets/images/ファイル名.jpg'
  get_template_directory_uri() . '/assets/videos/ファイル名.mp4'

※ 大容量ファイルは Git に含めない運用（.gitignore）も検討してください。
