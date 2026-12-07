<?php
$page = $_GET['page'] ?? 'pages/coming-soon.txt';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>The Holly Picture House</title>
<style>
:root{
  --ink:#202c3b; --slip:#fff; --pencil:#4b5d70;
  --venue:#51253d; --stock:#f5d9b0; --rule:#687b8e;
  --book:"Palatino Linotype",Palatino,P052,"DejaVu Serif",Georgia,serif;
  --sign:"Trebuchet MS",Arial,"Liberation Sans","DejaVu Sans",sans-serif;
}
*{box-sizing:border-box}
body{margin:0;background:var(--venue);color:#f7ece2;font-family:var(--book);font-size:1.125rem;line-height:1.6}
.wrap{max-width:900px;margin:0 auto;padding:0 clamp(1rem,3vw,2rem)}
.masthead{padding:clamp(2rem,5vw,3.25rem) 0 1rem;text-align:center}
h1{margin:0;font-size:clamp(1.85rem,4.4vw,2.75rem);line-height:1.1;font-weight:700;color:var(--stock);
  letter-spacing:.01em}
.dated{margin:.55rem 0 1.1rem;font-style:italic;color:#dcc3d0;font-size:.875rem}
hr.rule{border:0;border-top:1px solid #7c4f66;margin:0}
nav ul{list-style:none;display:flex;flex-wrap:wrap;justify-content:center;gap:.25rem 1.75rem;margin:0;
  padding:.75rem 0;font-family:var(--sign);font-size:.9375rem;border-bottom:3px double #7c4f66}
nav a{color:var(--stock);text-decoration:none;padding:.3rem 0;border-bottom:1px solid transparent}
nav a:hover,nav a:focus-visible{border-bottom-color:var(--stock)}
main{padding:2.25rem 0 1.5rem}
.bill{position:relative;background:var(--stock);color:#2d1620;border:1px solid #c8a777;
  padding:clamp(1.25rem,3vw,2.25rem);max-width:38rem;margin:0 auto;white-space:pre-wrap;
  overflow-wrap:anywhere;
  font-size:1.0625rem;line-height:1.7}
.bill p{margin:0 0 .85rem}
.bill p:last-child{margin-bottom:0}
.bill::before,.bill::after{content:"";position:absolute;top:50%;width:1.4rem;height:1.4rem;
  margin-top:-.7rem;border-radius:50%;background:var(--venue)}
.bill::before{left:-.75rem}.bill::after{right:-.75rem}
footer{text-align:center;padding:0 0 3rem;color:#dcc3d0;font-size:.875rem}
:focus-visible{outline:2px solid var(--stock);outline-offset:3px}
.bill :focus-visible{outline-color:var(--venue)}
a{color:var(--stock)}
</style>
</head>
<body>
<div class="wrap">
<header class="masthead">
  <h1>The Holly Picture House</h1>
  <p class="dated">Northgate, 31 December, after dusk</p>
  <div class="cap">
    <nav aria-label="Picture house pages">
      <ul>
        <li><a href="?page=programme.php">Tonight</a></li>
        <li><a href="?page=pages/prices.txt">Prices</a></li>
        <li><a href="?page=pages/coming-soon.txt">Coming soon</a></li>
      </ul>
    </nav>
  </div>
</header>
<main>
  <div class="bill"><?php include $page; ?></div>
</main>
<footer>Cocoa at intermission. The last screening closes the year.</footer>
</div>
</body>
</html>
