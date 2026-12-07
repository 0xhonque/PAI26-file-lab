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
      <p class="intro">The last programme of the year, with cocoa at intermission.</p>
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
      <div class="scene illustration" aria-hidden="true">
        <img src="assets/scene.svg" alt="" width="760" height="480">
      </div>
    </div>
    <div class="bill"><?php include $page; ?></div>
  </div>
</main>

<footer><div class="wrap">Cocoa at intermission. The last screening closes the year.</div></footer>
</body>
</html>
