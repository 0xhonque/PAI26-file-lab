<?php
$page = $_GET['page'] ?? 'pages/coming-soon.txt';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>The Holly Picture House</title>
<link rel="preload" href="assets/fonts/eczar-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/town.css">
<link rel="stylesheet" href="assets/venue.css">
<script defer src="assets/town.js"></script>
</head>
<body data-venue="holly-picture-house">
<header class="masthead">
  <div class="wrap">
    <div>
      <h1>The Holly Picture House</h1>
      <p class="dated">Northgate, 31 December, after dusk</p>
    </div>
    <nav aria-label="Picture house pages">
      <ul>
        <li><a href="?page=programme.php">Tonight</a></li>
        <li><a href="?page=pages/prices.txt">Prices</a></li>
        <li><a href="?page=pages/coming-soon.txt">Coming soon</a></li>
      </ul>
    </nav>
    <div class="rule"></div>
  </div>
</header>

<main class="layout">
  <div class="wrap">
    <div class="stage">
      <div class="scene" aria-hidden="true">
        <svg viewBox="0 0 320 68" role="presentation">
          <g class="valance-l">
            <path d="M0 12H140V50a14 14 0 0 1-28 0 14 14 0 0 1-28 0 14 14 0 0 1-28 0 14 14 0 0 1-28 0 14 14 0 0 1-28 0Z" fill="#ffc44d"/>
            <path d="M0 20H140" fill="none" stroke="#17243c" stroke-width="2"/>
          </g>
          <g class="valance-r">
            <path d="M320 12H180V50a14 14 0 0 0 28 0 14 14 0 0 0 28 0 14 14 0 0 0 28 0 14 14 0 0 0 28 0 14 14 0 0 0 28 0Z" fill="#ffc44d"/>
            <path d="M180 20H320" fill="none" stroke="#17243c" stroke-width="2"/>
          </g>
          <path d="M160 14L166 32 185 32 170 43 176 61 160 50 144 61 150 43 135 32 154 32Z" fill="#ffc44d"/>
        </svg>
      </div>
    </div>
    <div class="bill"><?php include $page; ?></div>
  </div>
</main>

<footer><div class="wrap">Cocoa at intermission. The last screening closes the year.</div></footer>
</body>
</html>
