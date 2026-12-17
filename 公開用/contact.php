<?php
require __DIR__ . '/inc/contact-lib.php';
// 設定ファイル（contact-config.php）がなければ、ひな形を読み込む
$cfg = require __DIR__ . (is_file(__DIR__ . '/inc/contact-config.php') ? '/inc/contact-config.php' : '/inc/contact-config.sample.php');
date_default_timezone_set('Asia/Tokyo');

ini_set('session.use_strict_mode', '1');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);

$keys  = ['company', 'name', 'kana', 'mail', 'tel', 'zip', 'addr', 'msg'];
$v     = array_fill_keys($keys, '');
$errs  = [];
$alert = '';
$step  = isset($_GET['done']) ? 'done' : 'form';

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $mode    = cf_input('mode');
  $tokenOk = !empty($_SESSION['cf_token']) && hash_equals($_SESSION['cf_token'], cf_input('token'));
  $saved   = isset($_SESSION['cf_data']) ? $_SESSION['cf_data'] : null;

  if ($mode === 'back' && $tokenOk && $saved) {
    $v = $saved;
  } elseif ($mode === 'send') {
    if (!$tokenOk || !$saved) {
      $alert = '画面の有効期限が切れました。お手数ですが、もう一度ご入力ください。';
    } else {
      $v = $saved;
      unset($_SESSION['cf_data'], $_SESSION['cf_token']); // 二重送信を防ぐ
      if (!cf_rate_ok($cfg)) {
        $alert = '短時間に多くの送信があったため、受け付けできませんでした。しばらくしてからお試しいただくか、お電話ください。';
      } elseif (cf_send($v, $cfg)) {
        header('Location: contact.php?done=1', true, 303);
        exit;
      } else {
        $alert = '送信できませんでした。お手数ですが、お電話（0955-25-8107）でお問い合わせください。';
      }
    }
  } elseif ($mode === 'confirm') {
    foreach ($keys as $k) $v[$k] = cf_input($k, $k === 'msg');
    $shown = isset($_SESSION['cf_time']) ? $_SESSION['cf_time'] : 0;
    // ボット判定：隠し項目に入力がある／トークン不一致／JavaScriptが動いていない／送信が早すぎる
    if (cf_input('extra_memo') !== '') $alert = '送信内容を確認できませんでした。もう一度お試しください。';
    elseif (!$tokenOk) $alert = '画面の有効期限が切れました。お手数ですが、もう一度お試しください。';
    elseif (cf_input('js') !== strrev($_SESSION['cf_token'])) $alert = 'ブラウザのJavaScriptを有効にして、もう一度お試しください。';
    elseif (time() - $shown < $cfg['min_seconds']) $alert = '送信が早すぎるため、確認できませんでした。数秒おいてからもう一度お試しください。';
    elseif ($errs = cf_validate($v, $cfg)) $alert = '入力内容をご確認ください。';
    elseif (!cf_recaptcha($cfg)) $alert = '送信内容を確認できませんでした。時間をおいてお試しいただくか、お電話ください。';
    else { $_SESSION['cf_data'] = $v; $step = 'confirm'; }
  }
}
if ($step !== 'done' && empty($_SESSION['cf_token'])) $_SESSION['cf_token'] = bin2hex(random_bytes(16));
if ($step === 'form') $_SESSION['cf_time'] = time();
$token = isset($_SESSION['cf_token']) ? $_SESSION['cf_token'] : '';

// 入力欄の属性をまとめて出力
function cf_attr($k) {
  global $v, $errs;
  return 'name="' . $k . '" id="f-' . $k . '"' . ($k === 'msg' ? '' : ' value="' . h($v[$k]) . '"')
    . (isset($errs[$k]) ? ' aria-invalid="true" aria-describedby="e-' . $k . '"' : '');
}
function cf_err($k) {
  global $errs;
  if (isset($errs[$k])) echo '<b class="err" id="e-' . $k . '">' . h($errs[$k]) . '</b>';
}

$page  = 'contact';
$title = 'お問い合わせ｜株式会社エトワルミエ';
$desc  = 'システム開発・ECサイト構築・ホームページ制作のご相談はこちらから。';
include __DIR__ . '/inc/header.php';
$heads = [
  'form'    => ['お問い合わせ', 'ご相談・お見積りのご依頼は、フォームまたはお電話でお気軽にどうぞ。'],
  'confirm' => ['入力内容の確認', '内容をご確認のうえ、「送信する」を押してください。'],
  'done'    => ['送信が完了しました', 'お問い合わせありがとうございます。内容を確認のうえ、ご連絡いたします。'],
];
?>
<section class="page-head page-head-plain">
  <div class="wrap"><h1><?= $heads[$step][0] ?></h1><p><?= $heads[$step][1] ?></p></div>
</section>
<section class="sec">
  <div class="wrap contact">
<?php if ($step === 'done'): ?>
    <div><p>お急ぎの場合は、お電話でもご連絡ください。</p><p class="done-btn"><a class="btn btn-navy" href="index.php">トップページへ戻る</a></p></div>
<?php elseif ($step === 'confirm'): ?>
    <form class="form" method="post" action="contact.php">
      <dl class="confirm">
        <?php foreach (['company' => '会社名', 'name' => 'お名前', 'kana' => 'ふりがな', 'mail' => 'メールアドレス', 'tel' => '電話番号', 'zip' => '郵便番号', 'addr' => 'ご住所', 'msg' => 'ご相談内容'] as $k => $label): ?>
        <div><dt><?= $label ?></dt><dd><?= $v[$k] === '' ? '（未入力）' : nl2br(h($v[$k])) ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <input type="hidden" name="token" value="<?= $token ?>">
      <div class="form-btns">
        <button class="btn btn-gold" type="submit" name="mode" value="send">送信する</button>
        <button class="btn btn-back" type="submit" name="mode" value="back">入力画面に戻る</button>
      </div>
    </form>
<?php else: ?>
    <form class="form" id="contact-form" method="post" action="contact.php">
      <?php if ($alert): ?><p class="alert" role="alert"><?= h($alert) ?></p><?php endif; ?>
      <noscript><p class="alert">送信にはJavaScriptが必要です。有効にできない場合は、お電話でお問い合わせください。</p></noscript>
      <label><span>会社名</span><input type="text" <?= cf_attr('company') ?> autocomplete="organization" maxlength="100"><?php cf_err('company') ?></label>
      <div class="two">
        <label><span>お名前<em>必須</em></span><input type="text" <?= cf_attr('name') ?> autocomplete="name" maxlength="100" required><?php cf_err('name') ?></label>
        <label><span>ふりがな<em>必須</em></span><input type="text" <?= cf_attr('kana') ?> maxlength="100" required><?php cf_err('kana') ?></label>
      </div>
      <label><span>メールアドレス<em>必須</em></span><input type="email" <?= cf_attr('mail') ?> autocomplete="email" maxlength="200" required><?php cf_err('mail') ?></label>
      <label><span>電話番号<em>必須</em></span><input type="tel" <?= cf_attr('tel') ?> autocomplete="tel" maxlength="20" required><?php cf_err('tel') ?></label>
      <label><span>郵便番号</span><input class="w-s" type="text" <?= cf_attr('zip') ?> autocomplete="postal-code" inputmode="numeric" maxlength="8"></label>
      <label><span>ご住所</span><input type="text" <?= cf_attr('addr') ?> maxlength="200"><?php cf_err('addr') ?></label>
      <label><span>ご相談内容<em>必須</em></span><textarea <?= cf_attr('msg') ?> rows="7" maxlength="5000" required><?= h($v['msg']) ?></textarea><?php cf_err('msg') ?></label>
      <!-- ボット対策用の隠し項目（人には見えません） -->
      <div class="trap" aria-hidden="true"><label>この欄は入力しないでください<input type="text" name="extra_memo" tabindex="-1" autocomplete="off"></label></div>
      <input type="hidden" name="token" value="<?= $token ?>">
      <input type="hidden" name="js" value="">
      <input type="hidden" name="mode" value="confirm">
      <?php if (cf_recaptcha_on($cfg)): ?>
      <input type="hidden" name="recaptcha_token" value="">
      <script src="https://www.google.com/recaptcha/api.js?render=<?= h($cfg['recaptcha_site']) ?>" data-recaptcha="<?= h($cfg['recaptcha_site']) ?>"></script>
      <?php endif; ?>
      <button class="btn btn-gold" type="submit">入力内容を確認する</button>
    </form>
<?php endif; ?>
    <aside>
      <h2>お電話でのお問い合わせ</h2>
      <a class="big-tel" href="tel:0955-25-8107">0955-25-8107</a>
      <p>FAX 0955-25-8109</p>
      <h2>個人情報の取り扱い</h2>
      <p>個人情報保護法の精神に則り、当社にご提供いただくお客さまの個人情報を重要なものと認識し、個人情報保護方針を定め、適正な取り扱いに努めます。</p>
      <p>お客様の個人情報について、お客様の承諾が無い限り第三者に開示、提供を一切いたしません。ご提供いただいた個人情報を取り扱うにあたり、適切な管理を行っております。</p>
      <?php if (cf_recaptcha_on($cfg)): ?>
      <p>このフォームはreCAPTCHAで保護されており、Googleの<a class="txt" href="https://policies.google.com/privacy?hl=ja" target="_blank" rel="noopener">プライバシーポリシー</a>と<a class="txt" href="https://policies.google.com/terms?hl=ja" target="_blank" rel="noopener">利用規約</a>が適用されます。</p>
      <?php endif; ?>
    </aside>
  </div>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
