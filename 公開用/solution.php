<?php
$page  = 'solution';
$title = '基幹システム「ETOWAシステム」｜株式会社エトワルミエ';
$desc  = '売上・仕入・在庫・製造をまとめて管理する自社開発の「ETOWAシステム」。ご要望に応じたカスタマイズで、管理業務の時間短縮と見える化を実現します。';
include __DIR__ . '/inc/header.php';

// 機能一覧
$functions = [
  'マスタ管理' => [
    ['顧客', '取引先情報を管理し、取引状況の確認や、見積・領収書などの発行ができます。'],
    ['商品', 'システムで取り扱う商品情報を管理します。'],
    ['所要量', '所要量を登録して資材・部材表を作成。入庫・配送の履歴などを元に、標準原価と実際原価を計算できます。'],
    ['倉庫', '商品の入荷、出荷、在庫状況を、登録した倉庫ごとに管理できます。'],
    ['配送業者', '商品発送時の配送業者を設定・管理できます。'],
    ['仕入先', '資材・材料の仕入先情報を管理します。'],
    ['資材／材料', '商品を組み立てる際の必要量や原価、リードタイムを管理します。'],
    ['担当者', 'システムを利用するユーザー情報と利用権限を設定できます。'],
  ],
  '販売管理' => [
    ['見積', '登録済みの顧客・商品情報を使って、見積の作成、発行、管理ができます。'],
    ['受注', '見積に対する受注状況と、本受注・失注を管理できます。'],
    ['売上', '受注した商品の取引状況を管理できます。'],
    ['CRM', '購買履歴やクレーム対応を管理・分析し、アフターケアや新規販売に役立てられます。'],
    ['売掛／請求', '売掛と請求の管理、請求書の発行ができます。'],
    ['領収', '領収書の発行と管理ができます。'],
  ],
  '在庫管理' => [
    ['在庫', '商品、資材、材料の在庫を管理できます。'],
    ['入庫／入荷', '商品、資材、材料の入庫を処理し、在庫に反映します。'],
    ['出庫／出荷', '商品、資材、材料の出庫を処理し、在庫に反映します。'],
    ['ロケーション管理', 'どの倉庫のどの棚に在庫があるかを管理し、「探す」工数を減らします。'],
  ],
  '仕入管理' => [
    ['発注', '在庫状況を見ながら、欠品がないように発注できます。'],
    ['買掛／支払', '買掛と支払を管理できます。'],
  ],
];

// 料金（[名称, 金額, 種別, 補足]　種別：must=必須 / rec=最初から選択 / opt=任意 / from=「〜」付きの任意）
$prices = [
  'エトワシステム本体' => [
    ['売上・仕入・製造管理', 4800000, 'must', ''],
    ['御取引先在庫データ管理', 1500000, 'opt', ''],
  ],
  '導入コンサルティング' => [
    ['業務分析', 200000, 'rec', ''],
    ['業務フローの提案', 100000, 'rec', ''],
  ],
  '導入設定・導入研修' => [
    ['データマイニング', 200000, 'rec', ''],
    ['端末設定', 50000, 'rec', ''],
    ['利用研修', 50000, 'rec', ''],
  ],
  '機能拡張・カスタマイズ' => [
    ['既存システムとの連携ツール等', 300000, 'from', ''],
    ['独自管理項目の追加等', 200000, 'from', ''],
    ['独自フローの追加等', 200000, 'from', ''],
  ],
];
?>
<section class="page-head">
  <img src="assets/img/head-solution.webp" alt="">
  <div class="wrap">
    <h1>基幹システム</h1>
    <p>自社開発の「ETOWAシステム」を、ご要望に応じてカスタマイズ。</p>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <div class="intro">
      <h2 class="big"><span>管理業務の<em>時間短縮</em>と、</span><span>管理項目の<em>見える化</em>を。</span></h2>
      <div>
        <p class="lead">売上・仕入・在庫・製造など、販売管理を中心とした機能をひとつに。</p>
        <p>導入企業様独自の管理項目や処理フロー、機能追加にも柔軟に対応し、費用対効果のあるシステムをご提供します。</p>
      </div>
    </div>
    <div class="screens">
      <figure><img src="assets/img/screen-menu.webp" width="1024" height="768" alt="ETOWAシステムのメニュー画面"><figcaption>メニュー画面。仕事の流れが、そのまま画面の並びになっています。</figcaption></figure>
      <figure><img src="assets/img/screen-list.webp" width="1024" height="768" alt="ETOWAシステムの見積一覧画面" loading="lazy"><figcaption>見積一覧。検索と並べ替えで、目当ての見積がすぐに見つかります。</figcaption></figure>
    </div>
    <p class="after narrow">無駄な内容を省き、必要な項目だけをセットアップ。仕事の流れをベースに組んだ画面は、初めてシステムを触る方でも動かしやすい仕様です。ご要望に合わせた組み替えや追加も行っています。</p>
  </div>
</section>

<section class="sec sec-pale">
  <div class="wrap">
    <h2>ETOWAシステムの特徴</h2>
    <div class="feat">
      <article><img src="assets/img/code.webp" alt="" loading="lazy"><div><h3>環境に合わせた柔軟な対応</h3><p>分析を元に、入力や管理項目を追加します。業務での「あったらいいな」にもお応えし、「どう活かすか」を軸に開発からご提案まで取り組みます。</p></div></article>
      <article><img src="assets/img/graph.webp" alt="" loading="lazy"><div><h3>オリジナルシステム開発</h3><p>パッケージや既存システムにありがちな「使いにくさ」を排除。必要な機能に絞り込み、業務スピードの大幅な改善と他社との差別化につなげます。</p></div></article>
      <article><img src="assets/img/server.webp" alt="" loading="lazy"><div><h3>クラウドストレージ</h3><p>データはクラウドで保管し、会社でも自宅でも出張先でも確認できます。暗号化による管理で、災害時などのデータの破損や消失にも備えられます。</p></div></article>
    </div>
  </div>
</section>

<section class="sec" id="functions">
  <div class="wrap">
    <h2>機能一覧</h2>
    <div class="funcs">
      <?php $i = 0; foreach ($functions as $name => $rows): ?>
      <details<?= $i++ === 0 ? ' open' : '' ?>>
        <summary><?= $name ?><small><?= count($rows) ?>機能</small></summary>
        <dl><?php foreach ($rows as $r): ?><div><dt><?= $r[0] ?></dt><dd><?= $r[1] ?></dd></div><?php endforeach; ?></dl>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec sec-pale" id="price">
  <div class="wrap">
    <h2>ご利用料金</h2>
    <p class="sub">項目を選ぶと、導入費用の目安がその場で分かります。</p>
    <form class="sim" id="sim">
      <div class="sim-list">
        <?php foreach ($prices as $group => $rows): ?>
        <fieldset>
          <legend><?= $group ?></legend>
          <?php foreach ($rows as $r): ?>
          <label class="opt"><input type="checkbox" data-price="<?= $r[1] ?>"<?= $r[2] === 'from' ? ' data-from' : '' ?><?= $r[2] === 'must' ? ' checked disabled' : ($r[2] === 'rec' ? ' checked' : '') ?>><span><?= $r[0] ?><?= $r[2] === 'must' ? '<small>必須</small>' : '' ?></span><b>¥<?= number_format($r[1]) ?><?= $r[2] === 'from' ? '〜' : '' ?></b></label>
          <?php endforeach; ?>
        </fieldset>
        <?php if ($group === 'エトワシステム本体'): ?>
        <fieldset>
          <legend>ライセンス</legend>
          <div class="opt lic"><span>利用する拠点の数（1拠点につき1ライセンス）<small>初回3ライセンス ¥1,500,000／追加1ライセンス ¥500,000</small></span>
            <div class="stepper"><button type="button" data-step="-1" aria-label="ライセンスを減らす">−</button><output id="lic">3</output><button type="button" data-step="1" aria-label="ライセンスを増やす">＋</button></div>
          </div>
        </fieldset>
        <?php endif; ?>
        <?php endforeach; ?>
      </div>
      <aside class="sim-sum" aria-live="polite">
        <p>導入費用の目安</p>
        <strong id="sum">¥6,900,000</strong>
        <dl>
          <div><dt>保守サポート</dt><dd>¥240,000／年</dd></div>
          <div><dt>サーバー利用料</dt><dd>¥60,000／年</dd></div>
        </dl>
        <p class="note">サーバー利用料は規模により月¥3,000〜5,000です。機能拡張・カスタマイズの費用は開発規模により増減します。正式な金額はお見積りにてご案内します。</p>
        <a class="btn btn-gold" href="contact.php">見積りを相談する</a>
      </aside>
    </form>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <h2>ご利用に必要な環境</h2>
    <div class="env">
      <div class="env-map" role="img" aria-label="システムサーバーと、パソコン・タブレット・スマートフォンが暗号化通信でつながる構成図">
        <span class="env-box">システムサーバー</span>
        <span class="env-link"><i>暗号化通信（HTTPS）</i></span>
        <span class="env-group"><span class="env-box">パソコン</span><span class="env-box">タブレット</span><span class="env-box">スマートフォン</span></span>
      </div>
      <dl class="spec">
        <div><dt>パソコン</dt><dd>WindowsまたはMac／ブラウザ</dd></div>
        <div><dt>タブレット・スマートフォン</dt><dd>iOS 12以上／ブラウザ</dd></div>
        <div><dt>ネットワーク</dt><dd>インターネット接続（上下帯域 1.5Mbps以上）</dd></div>
        <div><dt>システムサーバー</dt><dd>Linux系（64bit）、Apache、MySQL、PHP</dd></div>
      </dl>
    </div>
  </div>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
