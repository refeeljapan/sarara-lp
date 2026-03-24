# 京都 茶室さらら - Webサイト

京都の茶室「さらら」の公式Webサイトプロジェクトです。Docker + WordPress + カスタムテーマで構築されています。

## 🚀 クイックスタート

### 1. Dockerで環境を起動

```bash
# このディレクトリで実行
docker-compose up -d
```

### 2. WordPressにアクセス

ブラウザで以下のURLにアクセスしてください：

- **フロントエンド**: http://localhost:8080
- **管理画面**: http://localhost:8080/wp-admin

### 3. WordPress初期設定

初回アクセス時に以下の設定を行います：

1. 言語: **日本語**
2. サイト情報:
   - サイトのタイトル: `京都 茶室さらら`
   - ユーザー名: お好みで設定
   - パスワード: 強力なパスワードを設定
   - メールアドレス: 有効なメールアドレス

### 4. テーマを有効化

1. 管理画面にログイン
2. **外観** → **テーマ** に移動
3. **Sarara Theme** を有効化

## 📁 プロジェクト構造

```
sarara_LP/
├── docker-compose.yml           # Docker設定ファイル
├── wp-content/
│   └── themes/
│       └── sarara-theme/        # カスタムテーマ
│           ├── style.css        # スタイルシート
│           ├── functions.php    # 機能定義
│           ├── header.php       # ヘッダー
│           ├── footer.php       # フッター
│           ├── index.php        # メインテンプレート
│           ├── front-page.php   # トップページ
│           ├── js/
│           │   └── script.js    # JavaScript
│           ├── images/          # 画像フォルダ
│           └── README.md        # テーマドキュメント
└── README.md                    # このファイル
```

## 🛠️ 技術スタック

- **WordPress**: 最新版
- **MySQL**: 8.0
- **Docker & Docker Compose**: コンテナ化
- **Swiper**: スライダーライブラリ
- **Google Fonts**: Noto Serif JP, Noto Sans JP

## 🎨 テーマの特徴

- ✅ **セキュリティ完備**: WordPress Coding Standards準拠
- ✅ **レスポンシブ**: PC・タブレット・スマホ対応
- ✅ **和風モダン**: 茶室らしい上品なデザイン
- ✅ **アニメーション**: スムーズなフェードイン効果
- ✅ **スライダー**: 美しい画像スライダー

## 📝 セットアップ後の作業

### 画像の配置

テーマを完成させるには、以下の画像を配置してください：

`wp-content/themes/sarara-theme/images/` に配置：

- `main_01.jpg`, `main_02.jpg`, `main_03.jpg` - メインビジュアル（PC用）
- `main_01_sp.jpg`, `main_02_sp.jpg`, `main_03_sp.jpg` - メインビジュアル（SP用）
- `intro_01.jpg`, `intro_01_sp.jpg` - イントロセクション
- `about_01.jpg` - 当店について
- `menu_01.jpg`, `menu_02.jpg`, `menu_03.jpg` - メニュー

詳細は `wp-content/themes/sarara-theme/images/README.txt` を参照。

### メニューの作成

1. 管理画面で **外観** → **メニュー**
2. 新しいメニューを作成
3. ページを追加:
   - 当店について
   - 茶室へのこだわり
   - おしながき
   - アクセス
   - お知らせ
4. メニューの位置: **メインメニュー**

### 投稿の作成

**お知らせ** セクションに表示されるニュースを作成：

1. **投稿** → **新規追加**
2. タイトルと本文を入力
3. 公開

## 🔧 開発用コマンド

### Dockerコンテナの操作

```bash
# 起動
docker-compose up -d

# 停止
docker-compose stop

# 停止して削除
docker-compose down

# ログ確認
docker-compose logs -f

# コンテナ内に入る
docker-compose exec wordpress bash
```

### データのバックアップ

```bash
# データベースのバックアップ
docker-compose exec db mysqldump -u wp_user -ppassword wordpress > backup.sql

# ファイルのバックアップ
tar -czf wp-content-backup.tar.gz wp-content/
```

## 🔐 セキュリティ

### 本番環境へのデプロイ前に

1. **パスワード変更**: `docker-compose.yml` のデフォルトパスワードを変更
2. **wp-config.php**: セキュリティキーを生成して設定
3. **SSL証明書**: HTTPS化を実施
4. **ファイルパーミッション**: 適切に設定（ディレクトリ755、ファイル644）

### パスワード変更箇所

`docker-compose.yml`:
```yaml
MYSQL_ROOT_PASSWORD: 強力なパスワード
MYSQL_PASSWORD: 強力なパスワード
WORDPRESS_DB_PASSWORD: 強力なパスワード
```

## 📱 アクセス情報

### ローカル環境

- **サイトURL**: http://localhost:8080
- **管理画面**: http://localhost:8080/wp-admin
- **データベース**:
  - ホスト: localhost:3306
  - ユーザー: wp_user
  - パスワード: password
  - データベース名: wordpress

## 🐛 トラブルシューティング

### ポート8080が使用中の場合

`docker-compose.yml` のポート番号を変更：

```yaml
ports:
  - "8081:80"  # 8081に変更
```

### データベース接続エラー

```bash
# コンテナを再起動
docker-compose restart

# ログを確認
docker-compose logs db
docker-compose logs wordpress
```

### wp-contentが同期されない

```bash
# Dockerボリュームを確認
docker volume ls

# コンテナを完全に削除して再作成
docker-compose down -v
docker-compose up -d
```

## 📞 サポート

質問やバグ報告は、開発者までお問い合わせください。

## 📄 ライセンス

このプロジェクトはGNU General Public License v2.0以降でライセンスされています。

---

**開発日**: 2026年2月1日  
**バージョン**: 1.0.0
