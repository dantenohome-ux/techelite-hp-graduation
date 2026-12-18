# ひかり社会保険労務士事務所 ホームページ（WordPress オリジナルテーマ）

卒業制作。架空のクライアント「ひかり社会保険労務士事務所」（横浜市）のホームページを、WordPress のオリジナルテーマ `hikari-sr` として実装したものです。

- 9ページ：トップ／事務所案内／サービス紹介／お客様の声／よくあるご質問／お知らせ／コラム／お問い合わせ／プライバシーポリシー（＋お知らせ・コラムの詳細、404）
- 親テーマなし。プラグインは MW WP Form（お問い合わせフォーム）のみ。ACF PRO は本番・検証環境で使用（開発環境は未導入でも既定値で表示）

## 1. 開発環境の起動

必要なもの：Node.js（npx が使えること）。MySQL・Docker は不要です（WordPress Playground の SQLite で動きます）。

```
npm run dev
```

ターミナルに「Ready!」と出たら、次のアドレスを開きます。

| 用途 | URL |
|---|---|
| サイト | http://127.0.0.1:9400/ |
| 管理画面 | http://127.0.0.1:9400/wp-admin/ |

| アカウント | ログイン名 / パスワード | 用途 |
|---|---|---|
| 制作側 | `admin` / `password` | 管理画面のメニューをすべて使える |
| 所長 | `shocho` / `password` | 納品後の管理画面（不要なメニューが隠れる）の確認 |

- 起動のたびに `blueprint.json` から WordPress が作り直され、**データは初期状態に戻ります**（固定ページ・コラム6本・お知らせ6件・メニュー・仮のアイキャッチ・MW WP Form を自動で作成）。
- テーマ（`wp-theme/hikari-sr/`）の PHP・CSS・JS を変えたときは、再起動せず、ブラウザの再読み込みだけで反映されます。`blueprint.json` を変えたときだけ、再起動が必要です。
- 開発環境にはメール送信機能がないため、フォームの送信メールは送らず、`/wp-content/uploads/mail.log` に書き出します（動作確認用）。

## 2. フォルダー構成

```
techelite-hp-graduation/
├─ blueprint.json          開発環境の初期データ（固定ページ・記事・メニュー等）
├─ package.json            npm run dev の定義
├─ docs/                   要件定義書・サイトマップ・WF・構成設計書・検収条件・運用マニュアル・テスト報告書
├─ design/README.md        デザインの方針（色・書体・余白）
└─ wp-theme/hikari-sr/     テーマ本体
   ├─ style.css            全ページの CSS（1ファイル）
   ├─ functions.php        テーマの設定・CSS/JS の読み込み
   ├─ header.php / footer.php
   ├─ front-page.php       トップ
   ├─ page-*.php           固定ページ（事務所案内・サービス・お客様の声・FAQ・お問い合わせ）
   ├─ home.php / single.php / category.php        コラム（投稿）
   ├─ archive-news.php / single-news.php / taxonomy-news_cat.php   お知らせ
   ├─ 404.php / index.php / page.php
   ├─ parts/               パーツ（ヒーロー、カード、パンくず、お問い合わせ帯など）
   ├─ inc/                 機能ごとの PHP（下の表）
   ├─ acf-json/            ACF のフィールド定義（ACF PRO が自動で読み込む）
   └─ assets/              画像（所長写真・OGP・ファビコン）と JS
```

`inc/` の中身：

| ファイル | 役割 |
|---|---|
| `helpers.php` | 共通の関数（数字や事務所情報の取得 `hk_opt()`、ACF の値の取得、`hk_text()` など） |
| `defaults.php` | ACF 未入力のときに表示する既定値（初期の文章） |
| `post-types.php` | お知らせ（`news`）と分類（`news_cat`） |
| `acf-options.php` | ACF のオプションページと、フィールドの保存先 |
| `contact-form.php` / `contact-form.html` | お問い合わせフォーム（MW WP Form）の設定と本体 |
| `seo.php` | title・description・OGP・構造化データ・ファビコン・サイトマップ |
| `admin.php` | 管理画面の整理（所長に不要なメニューを隠す） |
| `phrase-guard.php` | 日本語の語が途中で切れて折り返さないための処理 |

## 3. 管理画面から更新できるもの

| したいこと | 場所 |
|---|---|
| 事務所情報・実績の数字を直す | 管理画面 ›「サイト共通情報」（トップ・サービス紹介・フッターに反映） |
| お知らせを追加する | 管理画面 ›「お知らせ」 |
| コラムを追加する | 管理画面 ›「コラム」 |
| 助成金の事例・料金・実績の数字を直す | 管理画面 ›「サイト共通情報」（A 事務所情報／B 実績／C 料金／D 助成金の事例） |
| お客様の声・スタッフ紹介・よくあるご質問を直す | 各固定ページ（お客様の声／事務所案内／よくあるご質問）の編集画面にある ACF の入力欄 |
| メニューを直す | 管理画面 › 外観 › メニュー |

詳しい手順は [docs/09_運用マニュアル.md](docs/09_運用マニュアル.md) を見てください。
メール（Outlook・スマートフォン）の設定は [docs/11_メール設定手順書.md](docs/11_メール設定手順書.md) を見てください。
ドメイン・サーバーの契約内容の一覧（雛形）は [docs/12_契約内容の一覧.md](docs/12_契約内容の一覧.md) です。記入した版は、リポジトリに載せず、事務所さまと制作側だけで保管してください。

## 4. 本番公開のときの設定

開発環境（Playground）と本番で、次の点が違います。

| 項目 | 開発環境 | 本番で行うこと |
|---|---|---|
| `WP_DEBUG` | `true`（`blueprint.json`） | `wp-config.php` で `false`（エラー文を画面に出さない） |
| ACF PRO | 未導入（既定値で表示） | 導入してライセンスを登録。`acf-json/` が自動で同期される |
| メール送信 | ログに書き出すだけ | サーバーのメール送信を設定し、フォームから実際に送って確認 |
| reCAPTCHA v3 | 無効（キー未設定） | `wp-config.php` に `HK_RECAPTCHA_SITE_KEY`・`HK_RECAPTCHA_SECRET_KEY` を定義 |
| 制作側アカウント | `admin` | ログイン名を `admin` 以外にし、`wp-config.php` に `HK_DEVELOPERS`（配列）で指定 |
| 所長アカウント | `shocho` / `password` | 作り直して強いパスワードにする |
| アイキャッチ | `blueprint.json` が自動で入れる仮の画像 | 実際の写真に差し替え |
| 所長写真・ロゴ・OGP | 仮の画像 | ご提供の素材に差し替え |
| 地図 | 枠のみ（準備中） | 「事務所案内」の ACF に Google マップの埋め込みを入力 |
| 不要なもの | 初期プラグイン・テーマ | 使わないプラグイン・テーマを削除 |

`wp-config.php` の例：

```php
define('WP_DEBUG', false);
define('HK_RECAPTCHA_SITE_KEY', '（サイトキー）');
define('HK_RECAPTCHA_SECRET_KEY', '（シークレットキー）');
define('HK_DEVELOPERS', ['（制作側のログイン名）']);
```

## 5. 動作確認の記録

テストの結果は [docs/10_テスト報告書.md](docs/10_テスト報告書.md) にまとめています。

## 6. 注意

- 事務所名・住所・電話・登録番号・実績の数字・お客様の声・事例は、すべて架空の仮データです。
- 所長の写真は仮の素材です（Pexels、商用利用可・クレジット不要）。
- 助成金などの制度の説明は、実際の制度に基づく一般的な内容です。「必ず受給できる」といった結果を保証する表現は使っていません。
