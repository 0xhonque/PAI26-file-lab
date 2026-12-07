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
      <p class="dated">Northgate, 18 December, after dusk</p>
    </div>
    <div class="scene" aria-hidden="true">
      <svg viewBox="0 0 260 150" role="presentation">
        <path d="M6 16h248" fill="none" stroke="#ffc44d" stroke-width="4" stroke-linecap="round"/>
        <g fill="none" stroke="#ffc44d" stroke-width="3" stroke-linecap="round">
          <path d="M56 16v12M130 16v8M204 16v12"/>
        </g>
        <g class="lamp-dim">
          <path class="lamp-body" d="M44 30h24l5 9v30l-5 9H44l-5-9V39z"/>
          <path d="M40 30h32M39 78h34" stroke="#ffc44d" stroke-width="4" stroke-linecap="round"/>
        </g>
        <g class="lamp-mid">
          <path class="lamp-body" d="M116 24h28l6 10v36l-6 10h-28l-6-10V34z"/>
          <path d="M112 24h36M111 80h38" stroke="#17243c" stroke-width="5" stroke-linecap="round"/>
          <path d="M124 40h12v28h-12z" fill="#fff3cf"/>
        </g>
        <g class="lamp-dim">
          <path class="lamp-body" d="M192 30h24l5 9v30l-5 9h-24l-5-9V39z"/>
          <path d="M188 30h32M187 78h34" stroke="#ffc44d" stroke-width="4" stroke-linecap="round"/>
        </g>
      </svg>
    </div>
    <div class="rule"></div>
  </div>
</header>

<div class="wrap">
  <div class="board">
    <nav class="rail" aria-label="Posted notices">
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
