<?php
$page = $_GET['page'] ?? 'pages/current.txt';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Northgate Station</title>
<link rel="preload" href="assets/fonts/sofia-sans-semi-condensed-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/eczar-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/town.css">
<link rel="stylesheet" href="assets/venue.css">
<script defer src="assets/town.js"></script>
</head>
<body data-venue="last-train-before-midnight">
<header class="masthead">
  <div class="wrap">
    <div>
      <h1>Northgate Station</h1>
      <p class="dated">Northgate, 23 December, after dusk</p>
      <p class="mind">Mind the snow</p>
    </div>
    <div class="scene" aria-hidden="true">
      <svg viewBox="0 0 260 150" role="presentation">
        <path d="M10 136h240" fill="none" stroke="#f3f6ff" stroke-width="4" stroke-linecap="round"/>
        <g class="train">
          <path d="M14 136v-30h74c20 0 38 14 38 30z" fill="#ffc44d"/>
          <path d="M24 116h50" fill="none" stroke="#17243c" stroke-width="2" stroke-linecap="round"/>
          <circle cx="112" cy="122" r="6" fill="#f3f6ff"/>
        </g>
        <path d="M58 136V84a62 62 0 0 1 124 0v52h-10V84a52 52 0 0 0-104 0v52z" fill="#f3f6ff"/>
        <path d="M58 84h10M172 84h10" fill="none" stroke="#233db2" stroke-width="2"/>
        <path d="M120 8v12" fill="none" stroke="#f3f6ff" stroke-width="4" stroke-linecap="round"/>
      </svg>
    </div>
    <div class="rule"></div>
    <nav aria-label="Station pages">
      <ul>
        <li><a href="?page=pages/current.txt">Evening services</a></li>
        <li><a href="?page=pages/fares.txt">Fares</a></li>
        <li><a href="?page=pages/coffee.txt">Station coffee</a></li>
      </ul>
    </nav>
  </div>
</header>

<div class="wrap">
  <div class="board">
    <main class="notice posting"><?php include $page; ?></main>
    <aside class="side"><p>Cold platform, warm soup.</p></aside>
  </div>
</div>

<footer><div class="wrap">Northgate Station. Times confirmed at the signal box.</div></footer>
</body>
</html>
