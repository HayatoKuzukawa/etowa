<?php
$page  = 'home';
$title = '株式会社エトワルミエ｜佐世保のシステム開発・ECサイト構築';
$desc  = '在庫管理や販売管理、生産管理などの基幹業務システムから、ホームページ、ECサイトまで。長崎県佐世保市のエトワルミエが、使いやすさにこだわって企画・開発します。';
include __DIR__ . '/inc/header.php';
?>
<section class="hero">
  <div class="wrap hero-in">
    <div class="hero-copy">
      <h1><span>経営と業務を結び、</span><span>最大の効率化を。</span></h1>
      <p>見積から受注、在庫、請求まで。ばらばらだった仕事を、会社に合わせてつくるひとつのシステムでつなぎます。</p>
      <div class="btns">
        <a class="btn btn-gold" href="contact.php">相談してみる</a>
        <a class="btn btn-line" href="solution.php">基幹システムを見る</a>
      </div>
    </div>
    <div class="hero-fig">
      <svg viewBox="0 0 600 474" role="img" aria-label="得意先からの注文が、受注・在庫・出荷・売上・請求へとつながり、在庫が足りないときは発注から仕入先、入荷へとつながる業務の流れ図">
        <g class="f-line">
          <path d="M74 55H44M44 143H74M135 83V115M196 143H218V231H239M300 259V291M239 319H196M135 347V391M74 419H44M361 231H404M526 231H556M556 143H361M300 171V203M526 419H556"/>
        </g>
        <g class="f-dot">
          <circle r="8"><animateMotion dur="11s" repeatCount="indefinite" path="M22 143H135H218V231H300V319H135V419H22V143"/></circle>
          <circle r="8"><animateMotion dur="9s" repeatCount="indefinite" path="M300 231H578V143H300V231"/></circle>
        </g>
        <g class="f-bar"><rect x="0" y="27" width="44" height="420" rx="8"/><rect x="556" y="27" width="44" height="420" rx="8"/></g>
        <g class="f-node">
          <rect x="74" y="27" width="122" height="56" rx="8"/><rect x="74" y="115" width="122" height="56" rx="8"/><rect x="74" y="291" width="122" height="56" rx="8"/><rect x="74" y="391" width="122" height="56" rx="8"/>
          <rect x="239" y="115" width="122" height="56" rx="8"/><rect class="f-core" x="239" y="203" width="122" height="56" rx="8"/><rect x="239" y="291" width="122" height="56" rx="8"/>
          <rect x="404" y="203" width="122" height="56" rx="8"/><rect x="404" y="391" width="122" height="56" rx="8"/>
        </g>
        <g class="f-text">
          <text x="135" y="63">見積</text><text x="135" y="151">受注</text><text x="135" y="327">売上</text><text x="135" y="427">請求</text>
          <text x="300" y="151">入荷</text><text x="300" y="239">在庫</text><text x="300" y="327">出荷</text><text x="465" y="239">発注</text><text x="465" y="427">支払</text>
        </g>
        <g class="f-side"><text x="22" y="212">得</text><text x="22" y="242">意</text><text x="22" y="272">先</text><text x="578" y="212">仕</text><text x="578" y="242">入</text><text x="578" y="272">先</text></g>
      </svg>
    </div>
  </div>
</section>

<section class="sec" id="philosophy">
  <div class="wrap philo">
    <h2><span>より分かりやすく、</span><span>より使いやすく。</span></h2>
    <div>
      <p class="lead">常に利用者の視点に立って、サービスをご提案します。</p>
      <p>在庫管理や販売管理、収支管理、生産管理などの総合的な基幹業務システムの開発から、ホームページ、ECサイト、モバイルサイトまで。ご要望に沿った企画・提案はもちろん、クラウドを用いた総合システムの開発を行います。</p>
      <p>システムは「どう使うか」よりも「どう活かすか」。導入して終わりではなく、削減できた時間とコストを次の一手に使っていただくことが、私たちの目的です。</p>
    </div>
  </div>
</section>

<section class="sec sec-pale">
  <div class="wrap">
    <h2><span>こんなお困りごとは</span><span>ありませんか</span></h2>
    <ul class="worries">
      <li><p>見積書と請求書を、別々に打ち直している</p><div><b>見積・受注・請求をひとつに</b>登録済みの顧客・商品情報から見積を作成。受注、売上、請求書の発行まで続けて管理できます。</div></li>
      <li><p>在庫の場所が分からず、探す時間が長い</p><div><b>ロケーション管理</b>どの倉庫のどの棚にあるかを登録し、入出庫のたびに「探す」手間を減らします。</div></li>
      <li><p>気づいたときには資材が足りない</p><div><b>在庫連動の発注管理</b>商品・資材・材料の在庫状況を見ながら、欠品のないように発注できます。</div></li>
      <li><p>会社に戻らないと数字が確認できない</p><div><b>クラウドでの保管</b>会社でも自宅でも出張先でも、パソコンやスマートフォンから確認できます。</div></li>
      <li><p>市販のソフトが自社のやり方に合わない</p><div><b>オリジナル開発</b>独自の管理項目や処理の流れに合わせて、必要な機能だけを組み込みます。</div></li>
    </ul>
  </div>
</section>

<section class="sec" id="service">
  <div class="wrap">
    <h2>できること</h2>
    <div class="svc">
      <a class="svc-main" href="solution.php">
        <div class="svc-txt">
          <h3>基幹システム</h3>
          <p>自社開発の「ETOWAシステム」をベースに、売上・仕入・在庫・製造の管理を一括で。ご要望に応じてカスタマイズします。</p>
          <ul class="tags"><li>販売管理</li><li>生産管理</li><li>在庫管理</li><li>顧客管理</li><li>営業支援</li></ul>
          <span class="more">基幹システムを詳しく見る</span>
        </div>
        <img src="assets/img/screen-menu.webp" width="1024" height="768" alt="ETOWAシステムのメニュー画面。見積から支払までの業務の流れがそのままボタンになっている" loading="lazy">
      </a>
      <a class="svc-sub" href="ec.php">
        <h3>ECサイト構築</h3>
        <p>EC-CUBEでの自社サイト、ShopifyやBASEなどのASP、モール出店まで。規模と目的に合う方法をご提案します。</p>
        <span class="more">ECサイト構築を詳しく見る</span>
      </a>
      <a class="svc-sub" href="contact.php">
        <h3>ホームページ・モバイルサイト</h3>
        <p>会社の魅力が伝わるホームページを、企画から制作まで。スマートフォンでも見やすいサイトをつくります。</p>
        <span class="more">相談する</span>
      </a>
    </div>
  </div>
</section>

<section class="sec sec-navy" id="flow">
  <div class="wrap flow">
    <div class="flow-head">
      <h2>導入までの流れ</h2>
      <p>ご契約は、ご提案の内容にご納得いただいてから。お問い合わせから保守まで、一貫して対応します。</p>
    </div>
    <ol class="steps">
      <li><h3>お問い合わせ</h3><p>お問い合わせフォーム、またはお電話でお気軽にどうぞ。</p></li>
      <li><h3>ヒアリング</h3><p>目指す方向や、お困りごとなどをお聞かせください。</p></li>
      <li><h3>ご提案・お見積り</h3><p>実現に向けた方法やシステムのご説明、お見積りをご提出します。</p></li>
      <li><h3>ご契約</h3><p>ご提案にご理解をいただいてからの進行となります。</p></li>
      <li><h3>システム開発</h3><p>ご要望に応じてカスタマイズを行います。</p></li>
      <li><h3>テスト運行</h3><p>仮で導入し、システムの動作をチェックしていただきます。</p></li>
      <li><h3>納品・本稼働</h3><p>保守・メンテナンスをスタートします。</p></li>
    </ol>
  </div>
</section>

<section class="sec">
  <div class="wrap narrow">
    <h2>よくあるご質問</h2>
    <div class="faq">
      <details><summary>パソコンが苦手な社員でも使えますか？</summary><p>必要な項目だけに絞ったシンプルな画面と、仕事の流れに沿った操作で、初めての方でも動かしやすい仕様にしています。導入時の利用研修もご用意しています。</p></details>
      <details><summary>今使っているシステムと連携できますか？</summary><p>既存システムとの連携ツールの開発に対応しています。費用は開発規模によって変わりますので、現在お使いのシステムをお聞かせください。</p></details>
      <details><summary>スマートフォンやタブレットでも使えますか？</summary><p>ブラウザで動くクラウド型のため、パソコンのほか、スマートフォンやタブレットからもご利用いただけます。</p></details>
      <details><summary>データの安全性が心配です。</summary><p>通信は暗号化され、データはクラウドに保管します。災害などによるデータの破損や消失への備えにもなります。</p></details>
    </div>
  </div>
</section>

<section class="sec sec-pale" id="company">
  <div class="wrap">
    <h2>会社概要</h2>
    <div class="company">
      <dl>
        <div><dt>社名</dt><dd>株式会社エトワルミエ</dd></div>
        <div><dt>会長</dt><dd>牧野 晴幸</dd></div>
        <div><dt>所在地</dt><dd>〒859-3215<br>長崎県佐世保市早岐1-7-22</dd></div>
        <div><dt>電話</dt><dd><a href="tel:0955-25-8107">0955-25-8107</a></dd></div>
        <div><dt>設立</dt><dd>平成30年5月15日</dd></div>
        <div><dt>業務内容</dt><dd>システム設計・開発<br>不動産の賃貸・管理<br>太陽光発電の運営</dd></div>
      </dl>
      <iframe class="map" title="エトワルミエの地図" loading="lazy" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d835.2278981251663!2d129.796715229198!3d33.137687098804044!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x356a9774a2fcfe4b%3A0x78531130ff827789!2z44CSODU5LTMyMTUg6ZW35bSO55yM5L2Q5LiW5L-d5biC5pep5bKQ77yR5LiB55uu77yX4oiS77yS77yS!5e0!3m2!1sja!2sjp!4v1591884504177!5m2!1sja!2sjp" allowfullscreen></iframe>
    </div>
  </div>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
