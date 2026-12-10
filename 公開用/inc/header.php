<?php /* 共通ヘッダー：各ページで $title / $desc / $page を設定してから読み込む */ ?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="format-detection" content="telephone=no, email=no, address=no">
<title><?= $title ?></title>
<meta name="description" content="<?= $desc ?>">
<meta property="og:title" content="<?= $title ?>">
<meta property="og:description" content="<?= $desc ?>">
<meta property="og:type" content="website">
<meta name="theme-color" content="#214a87">
<link rel="icon" href="assets/img/mark.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@500;600;700&family=Zen+Kaku+Gothic+New:wght@400;500;700;900&display=swap">
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="page-<?= $page ?>">
<a class="skip" href="#main">本文へ移動</a>
<header class="site-header">
  <div class="wrap header-in">
    <a class="logo" href="index.php">
      <img src="assets/img/mark.svg" alt="" width="40" height="40">
      <span><small>Aiming for the next stage</small>エトワルミエ</span>
    </a>
    <button class="menu-btn" type="button" aria-expanded="false" aria-controls="nav"><i></i><span>メニュー</span></button>
    <nav id="nav" class="nav" aria-label="メインメニュー">
      <a href="index.php#philosophy">理念</a>
      <a href="solution.php"<?= $page === 'solution' ? ' aria-current="page"' : '' ?>>基幹システム</a>
      <a href="ec.php"<?= $page === 'ec' ? ' aria-current="page"' : '' ?>>ECサイト構築</a>
      <a href="index.php#flow">導入までの流れ</a>
      <a href="index.php#company">会社概要</a>
      <a class="nav-tel" href="tel:0955-25-8107">0955-25-8107</a>
      <a class="btn btn-navy nav-cta" href="contact.php"<?= $page === 'contact' ? ' aria-current="page"' : '' ?>>お問い合わせ</a>
    </nav>
  </div>
</header>
<main id="main">
