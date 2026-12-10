<?php if ($page !== 'contact'): ?>
<section class="cta">
  <div class="wrap cta-in">
    <div>
      <h2><span>まずは、今のお困りごとを</span><span>お聞かせください。</span></h2>
      <p>「何から始めればいいか分からない」という段階でも大丈夫です。</p>
    </div>
    <div class="cta-act">
      <a class="btn btn-gold" href="contact.php">お問い合わせフォームへ</a>
      <a class="cta-tel" href="tel:0955-25-8107"><small>お電話でのご相談</small>0955-25-8107</a>
    </div>
  </div>
</section>
<?php endif; ?>
</main>
<footer class="site-footer">
  <div class="wrap footer-in">
    <div>
      <a class="logo logo-white" href="index.php">
        <img src="assets/img/mark-white.svg" alt="" width="40" height="40">
        <span><small>Aiming for the next stage</small>エトワルミエ</span>
      </a>
      <address>〒859-3215 長崎県佐世保市早岐1-7-22<br>TEL <a href="tel:0955-25-8107">0955-25-8107</a>　FAX 0955-25-8109</address>
    </div>
    <nav aria-label="フッターメニュー">
      <a href="index.php">トップ</a>
      <a href="solution.php">基幹システム</a>
      <a href="ec.php">ECサイト構築</a>
      <a href="index.php#flow">導入までの流れ</a>
      <a href="index.php#company">会社概要</a>
      <a href="contact.php">お問い合わせ</a>
    </nav>
  </div>
  <p class="wrap copy">© ETOWARUMIE All Rights Reserved.</p>
</footer>
<?php if ($page !== 'contact'): ?>
<div class="sp-bar">
  <a href="tel:0955-25-8107">電話する</a>
  <a href="contact.php">お問い合わせ</a>
</div>
<?php endif; ?>
<script src="assets/main.js"></script>
</body>
</html>
