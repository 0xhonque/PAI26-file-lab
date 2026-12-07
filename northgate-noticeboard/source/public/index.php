<?php
$page = $_GET['page'] ?? 'pages/welcome.txt';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Northgate Noticeboard</title>
<link rel="preload" href="assets/fonts/eczar-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/town.css">
<link rel="stylesheet" href="assets/venue.css">
<script defer src="assets/town.js"></script>
</head>
<body data-venue="northgate-noticeboard">
<header class="masthead">
  <div class="wrap">
    <div>
      <h1>Northgate Noticeboard</h1>
      <p class="intro">Winter gatherings and notices from the town square.</p>
      <p class="dated">Northgate, 18 December, after dusk</p>
    </div>
    <div class="scene illustration" aria-hidden="true">
      <img src="assets/scene.svg" alt="" width="760" height="480">
    </div>
    <div class="rule"></div>
  </div>
</header>

<div class="wrap">
  <div class="board">
    <nav class="rail" aria-label="Posted notices">
      <p class="rail-label">On the board</p>
      <ul>
        <li><a href="?page=pages/welcome.txt">Welcome</a></li>
        <li><a href="?page=pages/notice-dec18.txt">Celebration notice</a></li>
        <li><a href="?page=pages/staff-memo.txt">Staff memo</a></li>
      </ul>
    </nav>
    <main>
      <div class="sheet"><?php include $page; ?></div>
    </main>
  </div>
</div>

<footer><div class="wrap">Northgate town square. Paper notices preferred since 1962.</div></footer>
</body>
</html>
