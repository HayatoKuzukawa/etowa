<?php
$page  = 'ec';
$title = 'ECサイト構築｜株式会社エトワルミエ';
$desc  = 'EC-CUBEやShopify、BASEなど、規模や目的に合わせてECサイトを構築します。導入費用・ランニングコストの目安も掲載しています。';
include __DIR__ . '/inc/header.php';
$functions = [
  'フロント機能' => [
    ['商品紹介', '商品の一覧やサムネイルの表示、並び替えなどを行います。'],
    ['商品注文', 'ショッピングカートを用いて、スムーズな購入を促します。'],
    ['お客様ページ', '会員の登録や変更、お気に入り登録、退会ができます。'],
    ['その他', 'パスワードの設定や変更、商品の検索、フォームを設置します。'],
  ],
  '管理機能' => [
    ['TOPページ', '受注や売上状況の数字・グラフ、会員数などを表示します。'],
    ['商品管理', '商品詳細の登録や変更、削除、カテゴリ化、CSVの書き出しができます。'],
    ['受注管理', '受注情報の一括変更や状況の把握、CSVの書き出しができます。'],
    ['会員情報', '顧客の登録、編集、検索やCSVの書き出し、ポイント制度の活用ができます。'],
  ],
];
?>
<section class="page-head">
  <img src="assets/img/head-ec.webp" alt="">
  <div class="wrap">
    <h1>ECサイト構築</h1>
    <p>ニーズに合わせたECサイトを、企画から構築まで。</p>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <div class="intro">
      <h2 class="big"><span>買う人の目線で、</span><span><em>効果的なページ</em>を。</span></h2>
      <div>
        <p class="lead">デザイン・機能も自由に、思い描くECサイトを制作します。</p>
        <p>カスタマイズが自由なオープンソースCMSのEC-CUBEや、Shopify、STORES、BASE、カラーミーショップなどの各種ASP。規模や目的に合わせて新規構築を行います。</p>
      </div>
    </div>
  </div>
</section>

<section class="sec sec-pale">
  <div class="wrap">
    <h2>3つの方法から選べます</h2>
    <div class="types">
      <article>
        <p class="kind">自社EC型</p><h3>オープンソース型</h3>
        <p>代表的なEC-CUBEを用いて開発します。ライセンス費用がかからず、デザインもカスタマイズも自由。独自のサーバー内に構築できます。</p>
        <dl><div><dt>向いている方</dt><dd>独自の機能やデザインにこだわりたい</dd></div><div><dt>導入費用の平均</dt><dd><b>¥3,000,000</b></dd></div><div><dt>毎月の平均</dt><dd><b>¥35,000</b></dd></div></dl>
      </article>
      <article>
        <p class="kind">自社EC型</p><h3>ASP型</h3>
        <p>Shopify、BASE、STORESなど、既存のサービスを利用します。デザインの自由度は限られますが、知識がなくても比較的簡単に運用できます。</p>
        <dl><div><dt>向いている方</dt><dd>費用を抑えて早く始めたい</dd></div><div><dt>導入費用の平均</dt><dd><b>¥800,000</b></dd></div><div><dt>毎月の平均</dt><dd><b>¥15,000</b></dd></div></dl>
      </article>
      <article>
        <p class="kind">モール型</p><h3>モール出店</h3>
        <p>Amazonや楽天市場などに出店します。モール自体の集客力を活かせる一方で、ブランドづくりが難しく、他店との競争もあります。</p>
        <dl><div><dt>向いている方</dt><dd>まず多くの人の目に触れさせたい</dd></div><div><dt>費用</dt><dd><b>別途ご相談</b></dd></div></dl>
      </article>
    </div>
  </div>
</section>

<section class="sec" id="price">
  <div class="wrap">
    <h2>ご利用料金</h2>
    <div class="price2">
      <div>
        <h3>オープンソース型</h3>
        <dl>
          <div class="ph"><dt>導入費用</dt></div>
          <div><dt>EC-CUBE導入費用</dt><dd>¥1,200,000〜</dd></div>
          <div><dt>デザイン・コーディング・ディレクション費用<small>6ページの想定となります</small></dt><dd>¥800,000〜</dd></div>
          <div class="ph"><dt>ランニングコスト</dt></div>
          <div><dt>保守サポート</dt><dd>¥20,000〜／月</dd></div>
          <div><dt>サーバー利用料</dt><dd>¥3,000〜／月</dd></div>
        </dl>
      </div>
      <div>
        <h3>ASP型</h3>
        <dl>
          <div class="ph"><dt>導入費用</dt></div>
          <div><dt>ASP型 導入費用</dt><dd>¥200,000〜</dd></div>
          <div><dt>デザイン・コーディング・ディレクション費用<small>6ページの想定となります</small></dt><dd>¥400,000〜</dd></div>
          <div class="ph"><dt>ランニングコスト</dt></div>
          <div><dt>保守サポート</dt><dd>¥10,000〜／月</dd></div>
        </dl>
      </div>
    </div>
    <p class="note">データ登録や写真撮影などは別途となります。保守サポート・サーバー利用料は規模により異なります。</p>
  </div>
</section>

<section class="sec sec-pale">
  <div class="wrap">
    <h2>EC-CUBEの機能一覧</h2>
    <div class="funcs">
      <?php foreach ($functions as $name => $rows): ?>
      <details open>
        <summary><?= $name ?><small><?= count($rows) ?>項目</small></summary>
        <dl><?php foreach ($rows as $r): ?><div><dt><?= $r[0] ?></dt><dd><?= $r[1] ?></dd></div><?php endforeach; ?></dl>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
