# 株式会社エトワルミエ ホームページ

スマートフォン対応の新しいホームページ一式です。

- 本番サイト：https://etowa.net/
- 確認用ページ：https://hayatokuzukawa.github.io/etowa/ （お問い合わせフォームは見た目のみで、送信はできません）

## フォルダ構成

```
公開用/                       サーバーにアップロードするファイル（PHP）
  index.php                   トップページ
  solution.php                基幹システム
  ec.php                      ECサイト構築
  contact.php                 お問い合わせ（入力・確認・完了）
  inc/
    header.php / footer.php   全ページ共通のヘッダー・フッター
    contact-lib.php           お問い合わせの処理（チェック、ボット対策、メール送信）
    contact-config.sample.php お問い合わせの設定のひな形
    contact-config.php        お問い合わせの設定（自分で作成。Gitには登録されない）
  assets/                     CSS・JavaScript・画像
プレビュー用/                 ダブルクリックで確認できるHTML（自動で書き出したもの）
プレビュー書き出し.sh         「公開用」から「プレビュー用」を書き出すスクリプト
```

ヘッダー・メニュー・フッターは `inc/header.php` と `inc/footer.php` を直せば全ページに反映されます。

## サーバーへの公開

1. `公開用` フォルダの**中身**を、サーバーの公開フォルダにアップロードします。
   `index.php`・`solution.php`・`ec.php` は今のサイトと同じ名前なので上書きになります。先にバックアップを取ってください。
2. 下の「お問い合わせフォームの設定」を行います。
3. 公開後、古いメールフォーム `/script/mailform/info/` を削除または停止してください。残すと、ボットはそちらから送り続けられます。

PHP 7.3以上が必要です。

## お問い合わせフォームの設定

`contact-config.php` は、メールアドレスやパスワードを書くファイルなので、Gitには登録していません。GitHubから取得した場合は、このファイルがないためメールが送れません。必ず次の手順で作成してください。

1. `公開用/inc/contact-config.sample.php` を、同じフォルダに `contact-config.php` という名前でコピーします。
2. コピーした `contact-config.php` に入力します。

| 項目 | 入力する内容 |
|---|---|
| `to` | お問い合わせを受け取るメールアドレス |
| `from` | 送信元アドレス。サーバーで作成済みの、サイトと同じドメインのアドレス（例：info@etowa.net） |
| `smtp_host` | SMTPサーバー名。XServerの場合は `svXXXXX.xserver.jp` 形式（サーバーパネルのメールソフト設定で確認） |
| `smtp_port` / `smtp_secure` | 通常は `465` / `'ssl'` のまま |
| `smtp_user` / `smtp_pass` | `from` のメールアカウントのユーザー名とパスワード |
| `recaptcha_site` / `recaptcha_secret` | Google reCAPTCHA v3 のサイトキーとシークレットキー（[管理画面](https://www.google.com/recaptcha/admin)で確認） |

3. `contact-config.php` をサーバーの `inc` フォルダにアップロードし、テスト送信して届くか確認します。

補足：

- `smtp_host` を空欄にすると、SMTPを使わずサーバー標準の方法で送信します。迷惑メールに振り分けられにくいので、SMTPの設定をおすすめします。
- reCAPTCHAは、シークレットキーを入力すると有効になります。
- パスワードとシークレットキーは、他の人に知られないように管理してください。

### 送信できないとき

お客様の画面には「送信できませんでした。お電話で…」と表示され、原因がサーバーのエラーログに「お問い合わせフォーム：」で始まる行として残ります。

| ログの内容 | 対処 |
|---|---|
| contact-config.php がないか、to / from が未設定です | 設定ファイルを作成・アップロードし、`to` と `from` を入力する |
| SMTPに接続できません | `smtp_host`・`smtp_port`・`smtp_secure` を確認する |
| SMTPでの送信に失敗しました（535 …） | `smtp_user`・`smtp_pass` を確認する |
| reCAPTCHA：確認に失敗 invalid-input-secret | `recaptcha_secret` を確認する |
| reCAPTCHA：スコアがありません | v3以外のキーになっている。v3（スコアベース）のキーに替える |

## ボット対策

お客様に画像選びなどの手間をかけずに、次の方法でボットを止めます。

- 人には見えない隠し入力欄に入力があれば受け付けない
- フォーム表示から3秒未満の送信は受け付けない
- JavaScriptが動いていない送信は受け付けない
- 画面ごとの合言葉（トークン）で、直接の送信や二重送信を防ぐ
- 同じIPアドレスからは1時間に5件まで
- 日本語を含まない本文や、URLが3件以上ある本文は受け付けない
- 改行などを使ったメールヘッダーの書き換えを防ぐ
- Google reCAPTCHA v3（設定した場合）

基準値は `contact-config.php` の `min_seconds`・`max_per_hour`・`max_urls`・`recaptcha_score` で変えられます。

## 手元での確認

`プレビュー用/index.html` をダブルクリックすると見られます。`公開用` を修正したら、次のコマンドで書き出し直してください（PHPが必要です）。

```bash
zsh プレビュー書き出し.sh
```

確認用ページ（GitHub Pages）は `gh-pages` ブランチから公開しています。`main` を更新しても自動では反映されないため、`プレビュー用` の中身を `gh-pages` ブランチにコピーしてプッシュしてください。
