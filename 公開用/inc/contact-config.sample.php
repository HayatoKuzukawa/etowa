<?php
// お問い合わせフォームの設定のひな形
// このファイルを contact-config.php という名前でコピーし、コピーした方に入力する（Gitには登録されない）
return [
  'to'   => '',   // 受信するメールアドレス
  'from' => '',   // 送信元アドレス（サーバーで作成済みの、サイトと同じドメインのアドレス）

  // SMTP送信（推奨。空欄ならサーバー標準の送信を使う）
  // XServerの例：ホスト svXXXXX.xserver.jp ／ ポート 465 ／ 暗号化 ssl ／ ユーザーとパスワードは from のメールアカウントのもの
  'smtp_host'   => '',
  'smtp_port'   => 465,
  'smtp_secure' => 'ssl',  // 'ssl'（465番） / 'tls'（587番）
  'smtp_user'   => '',
  'smtp_pass'   => '',     // 他の人に知られないように管理すること

  // Google reCAPTCHA v3。シークレットキーを入力すると有効になります
  // キーの確認・発行：https://www.google.com/recaptcha/admin （種類は「スコアベース（v3）」）
  'recaptcha_site'   => '6LfiZ8AhAAAAACb1lTRqCi9Ps2aP0FdImjjsa2qw', // 現在のサイトで使われているキー
  'recaptcha_secret' => '', // 他の人に知られないように管理すること
  'recaptcha_score'  => 0.5, // 0〜1。届かない人がいれば下げ、スパムが届くなら上げる

  // ボット対策の強さ
  'min_seconds' => 3,    // フォーム表示からこの秒数より早い送信は受け付けない
  'max_per_hour' => 5,   // 同じIPアドレスから1時間に送信できる件数
  'max_urls' => 2,       // 本文に書けるURLの数
];
