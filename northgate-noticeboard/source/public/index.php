<?php
$page = $_GET['page'] ?? 'pages/welcome.txt';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Northgate Noticeboard</title>
<style>
:root{
  --ink:#202c3b; --pencil:#4b5d70; --frost:#eff4f8; --slip:#fff;
  --venue:#254b65; --stock:#dceaf2; --rule:#687b8e;
  --book:"Palatino Linotype",Palatino,P052,"DejaVu Serif",Georgia,serif;
  --sign:"Trebuchet MS",Arial,"Liberation Sans","DejaVu Sans",sans-serif;
}
*{box-sizing:border-box}
body{margin:0;background:var(--frost);color:var(--ink);font-family:var(--book);font-size:1.125rem;line-height:1.6}
.wrap{max-width:1120px;margin:0 auto;padding:0 clamp(1rem,3vw,2rem)}
.masthead{padding:clamp(2rem,5vw,3.5rem) 0 1rem}
h1{margin:0;font-size:clamp(2.25rem,5vw,3.25rem);line-height:1.08;font-weight:700;letter-spacing:-.01em;color:var(--venue)}
.dated{margin:.6rem 0 1.1rem;font-style:italic;color:var(--pencil);font-size:.875rem;line-height:1.4}
hr.rule{border:0;border-top:1px solid var(--rule);margin:0}
.cols{display:grid;grid-template-columns:15rem 1fr;gap:clamp(1.5rem,4vw,3rem);padding:2rem 0 4rem}
nav ul{list-style:none;margin:0;padding:0}
nav li{margin:0 0 .35rem}
nav a{display:block;padding:.45rem 0;color:var(--venue);text-decoration:none;border-bottom:1px solid transparent}
nav a:hover,nav a:focus-visible{border-bottom-color:var(--venue)}
nav a[aria-current="page"]{border-bottom-color:var(--venue)}
main{min-width:0}
.sheet{position:relative;background:var(--slip);border:1px solid var(--rule);border-top:3px solid var(--venue);padding:clamp(1.25rem,3vw,2.25rem);white-space:pre-wrap;font-size:1.0625rem;line-height:1.7;max-width:68ch}
.sheet::before,.sheet::after{content:"";position:absolute;top:-.45rem;width:.55rem;height:.55rem;
  border-radius:50%;background:#b08a4a;box-shadow:0 1px 0 #6d5323}
.sheet::before{left:1.6rem}.sheet::after{right:1.6rem}
footer{border-top:1px solid var(--rule);padding:1.1rem 0 3rem;color:var(--pencil);font-size:.875rem}
:focus-visible{outline:2px solid var(--venue);outline-offset:3px}
@media (max-width:52rem){.cols{grid-template-columns:1fr;gap:1.25rem}nav ul{display:flex;flex-wrap:wrap;gap:.25rem 1.25rem}nav a{padding:.35rem 0}}
</style>
</head>
<body>
<div class="wrap">
<header class="masthead">
  <h1>Northgate Noticeboard</h1>
  <p class="dated">Northgate, 18 December, after dusk</p>
  <hr class="rule">
</header>
<div class="cols">
  <nav aria-label="Posted notices">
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
<footer>Northgate town square. Paper notices preferred since 1962.</footer>
</div>
</body>
</html>
