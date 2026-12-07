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
      <p class="intro">Evening notices for passengers heading home for Christmas.</p>
      <p class="dated">Northgate, 23 December, after dusk</p>
      <p class="mind">Mind the snow</p>
    </div>
    <div class="scene illustration" aria-hidden="true">
      <img src="assets/scene.svg" alt="" width="760" height="480">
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
