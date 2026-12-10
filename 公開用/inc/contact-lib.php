<?php
// お問い合わせフォームの処理
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// 入力値の取り出し（不正な文字コード・制御文字を除去。1行項目は改行も除去）
function cf_input($key, $multiline = false) {
  $v = isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
  if (!mb_check_encoding($v, 'UTF-8')) return '';
  $v = str_replace("\r\n", "\n", $v);
  $v = preg_replace($multiline ? '/[\x00-\x09\x0B-\x1F\x7F]/' : '/[\x00-\x1F\x7F]/', '', $v);
  return trim($v);
}

// 入力内容のチェック
function cf_validate($v, $cfg) {
  $e = [];
  $limits = ['name' => 100, 'kana' => 100, 'mail' => 200, 'tel' => 30, 'zip' => 10, 'addr' => 200, 'msg' => 5000];
  foreach ($limits as $k => $n) if (mb_strlen($v[$k], 'UTF-8') > $n) $e[$k] = $n . '文字以内で入力してください。';
  if ($v['name'] === '') $e['name'] = 'お名前を入力してください。';
  if ($v['kana'] === '') $e['kana'] = 'ふりがなを入力してください。';
  if (!filter_var($v['mail'], FILTER_VALIDATE_EMAIL)) $e['mail'] = 'メールアドレスを正しく入力してください。';
  if (!preg_match('/^[0-9０-９+＋()（）\-－ー\s]{10,20}$/u', $v['tel'])) $e['tel'] = '電話番号を正しく入力してください。';
  if ($v['msg'] === '') $e['msg'] = 'ご相談内容を入力してください。';
  elseif (!preg_match('/[ぁ-んァ-ヶ一-龠]/u', $v['msg'])) $e['msg'] = 'ご相談内容は日本語で入力してください。';
  elseif (preg_match('/<a\s|\[url|\[link/i', $v['msg']) || preg_match_all('#https?://|www\.#i', $v['msg']) > $cfg['max_urls']) $e['msg'] = 'ご相談内容のURLを減らしてください（' . (int)$cfg['max_urls'] . '件まで）。';
  return $e;
}

// reCAPTCHAが有効か（サイトキーとシークレットキーの両方が必要）
function cf_recaptcha_on($cfg) { return $cfg['recaptcha_site'] !== '' && $cfg['recaptcha_secret'] !== ''; }

// reCAPTCHA v3の判定（キー未設定なら何もしない。Googleに確認できないときは受け付けない）
function cf_recaptcha($cfg) {
  if (!cf_recaptcha_on($cfg)) return true;
  $token = cf_input('recaptcha_token');
  if ($token === '') return false;
  $url  = 'https://www.google.com/recaptcha/api/siteverify';
  $post = http_build_query(['secret' => $cfg['recaptcha_secret'], 'response' => $token]);
  if (function_exists('curl_init')) {
    $c = curl_init($url);
    curl_setopt_array($c, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $post, CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 8]);
    $raw = curl_exec($c);
    curl_close($c);
  } else {
    $raw = @file_get_contents($url, false, stream_context_create(['http' => ['method' => 'POST', 'timeout' => 8, 'header' => 'Content-Type: application/x-www-form-urlencoded', 'content' => $post]]));
  }
  $res = json_decode((string)$raw, true);
  if (!is_array($res) || empty($res['success'])) {
    // キーの入力間違いなどを調べられるよう、サーバーのログに残す
    error_log('reCAPTCHA：確認に失敗 ' . (isset($res['error-codes']) ? implode(',', (array)$res['error-codes']) : '応答なし'));
    return false;
  }
  if (!isset($res['score'])) { error_log('reCAPTCHA：スコアがありません（v3のキーか確認してください）'); return false; }
  return $res['score'] >= $cfg['recaptcha_score'] && isset($res['action']) && $res['action'] === 'contact';
}

// 同じIPアドレスからの送信件数を制限（IPはハッシュ化して保存）
function cf_rate_ok($cfg) {
  $dir = sys_get_temp_dir() . '/etowa_contact';
  if (!is_dir($dir) && !@mkdir($dir, 0700)) return true;
  foreach ((array)glob($dir . '/*') as $old) if (@filemtime($old) < time() - 7200) @unlink($old);
  $fp = @fopen($dir . '/' . hash('sha256', 'etowa' . $_SERVER['REMOTE_ADDR']), 'c+');
  if (!$fp) return true;
  flock($fp, LOCK_EX);
  $log = array_filter(explode("\n", (string)stream_get_contents($fp)), function ($t) { return (int)$t > time() - 3600; });
  $ok = count($log) < $cfg['max_per_hour'];
  if ($ok) {
    $log[] = time();
    ftruncate($fp, 0); rewind($fp); fwrite($fp, implode("\n", $log)); fflush($fp);
  }
  fclose($fp);
  return $ok;
}

function cf_send($v, $cfg) {
  if (!filter_var($cfg['to'], FILTER_VALIDATE_EMAIL) || !filter_var($cfg['from'], FILTER_VALIDATE_EMAIL)) {
    error_log('お問い合わせフォーム：contact-config.php の to / from が未設定です');
    return false;
  }
  mb_language('uni');
  mb_internal_encoding('UTF-8');
  $body = "ホームページからお問い合わせがありました。\n\n"
    . "お名前：{$v['name']}\nふりがな：{$v['kana']}\nメールアドレス：{$v['mail']}\n電話番号：{$v['tel']}\n"
    . "郵便番号：{$v['zip']}\nご住所：{$v['addr']}\n\nご相談内容：\n{$v['msg']}\n\n"
    . "----\n送信日時：" . date('Y-m-d H:i:s') . "\nIPアドレス：{$_SERVER['REMOTE_ADDR']}\n";
  return mb_send_mail($cfg['to'], 'ホームページからのお問い合わせ', $body, "From: {$cfg['from']}\r\nReply-To: {$v['mail']}");
}
