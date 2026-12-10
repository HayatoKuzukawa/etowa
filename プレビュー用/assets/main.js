// スマホ用メニューの開閉
(function () {
  var btn = document.querySelector('.menu-btn'), nav = document.getElementById('nav'), root = document.documentElement;
  function set(open) {
    btn.setAttribute('aria-expanded', open);
    btn.querySelector('span').textContent = open ? '閉じる' : 'メニュー';
    root.classList.toggle('nav-open', open);
  }
  btn.addEventListener('click', function () { set(btn.getAttribute('aria-expanded') !== 'true'); });
  nav.addEventListener('click', function (e) { if (e.target.closest('a')) set(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && root.classList.contains('nav-open')) { set(false); btn.focus(); } });
  window.matchMedia('(min-width:1080px)').addEventListener('change', function () { set(false); });
})();

// 料金シミュレーション（基幹システムのページのみ）
(function () {
  var form = document.getElementById('sim');
  if (!form) return;
  var lic = 3, out = document.getElementById('lic'), sum = document.getElementById('sum'), minus = form.querySelector('[data-step="-1"]');
  function calc() {
    var total = 1500000 + (lic - 3) * 500000, from = false;
    form.querySelectorAll('input:checked').forEach(function (el) {
      total += Number(el.dataset.price);
      if ('from' in el.dataset) from = true;
    });
    out.textContent = lic;
    minus.disabled = lic <= 3;
    sum.textContent = '¥' + total.toLocaleString('ja-JP') + (from ? '〜' : '');
  }
  form.addEventListener('change', calc);
  form.addEventListener('click', function (e) {
    var b = e.target.closest('[data-step]');
    if (b) { lic = Math.max(3, lic + Number(b.dataset.step)); calc(); }
  });
  form.addEventListener('submit', function (e) { e.preventDefault(); });
  form.reset();
  calc();
})();

// お問い合わせフォームのボット対策
(function () {
  var form = document.getElementById('contact-form');
  if (!form) return;
  var cap = form.querySelector('[data-recaptcha]'), btn = form.querySelector('button[type=submit]'), busy = false;
  // ブラウザの「戻る」で戻ってきたときに、もう一度送れるようにする
  window.addEventListener('pageshow', function () { busy = false; btn.textContent = '入力内容を確認する'; });
  form.addEventListener('submit', function (e) {
    form.elements.js.value = form.elements.token.value.split('').reverse().join('');
    if (!cap) return;
    e.preventDefault();
    if (busy) return;
    busy = true;
    btn.textContent = '確認中…';
    var done = false;
    function go(t) {
      if (done) return;
      done = true;
      form.elements.recaptcha_token.value = t || '';
      form.submit();
    }
    setTimeout(go, 10000); // Googleから応答がないときは待ち続けない（サーバー側で案内を表示）
    if (!window.grecaptcha) { go(); return; }
    grecaptcha.ready(function () {
      grecaptcha.execute(cap.dataset.recaptcha, { action: 'contact' }).then(go, function () { go(); });
    });
  });
})();
