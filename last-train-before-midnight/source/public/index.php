<?php
$page = $_GET['page'] ?? 'pages/current.txt';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Northgate Station</title>
<style>
:root{
  --ink:#202c3b; --pencil:#4b5d70; --slip:#fff;
  --venue:#233e79; --stock:#dce6fa; --rule:#687b8e;
  --book:"Palatino Linotype",Palatino,P052,"DejaVu Serif",Georgia,serif;
  --sign:"Trebuchet MS",Arial,"Liberation Sans","DejaVu Sans",sans-serif;
}
*{box-sizing:border-box}
body{margin:0;background:#eef2f6;color:var(--ink);font-family:var(--book);font-size:1.125rem;line-height:1.6;
  font-variant-numeric:tabular-nums}
.wrap{max-width:960px;margin:0 auto;padding:0 clamp(1rem,3vw,2rem)}
.masthead{padding:clamp(1.75rem,4vw,2.75rem) 0 0}
.toph{display:flex;flex-wrap:wrap;align-items:baseline;justify-content:space-between;gap:.5rem 1rem}
h1{margin:0;font-family:var(--sign);font-size:clamp(1.75rem,4vw,2.5rem);line-height:1.1;font-weight:700;
  letter-spacing:.02em;color:var(--venue)}
.badge{margin:0;font-family:var(--sign);font-size:.8125rem;font-weight:700;color:#7a3524}
.dated{margin:.55rem 0 .9rem;font-style:italic;color:var(--pencil);font-size:.875rem}
.cap{border-top:3px solid var(--venue);border-bottom:1px solid var(--rule)}
nav ul{list-style:none;display:flex;flex-wrap:wrap;gap:.25rem 1.5rem;margin:0;padding:.55rem 0;font-family:var(--sign);font-size:.9375rem}
nav a{color:var(--venue);text-decoration:none;border-bottom:1px solid transparent;padding:.3rem 0}
nav a:hover,nav a:focus-visible{border-bottom-color:var(--venue)}
.board{margin:2rem 0 3rem;display:grid;grid-template-columns:1fr 15rem;gap:clamp(1.5rem,4vw,2.5rem)}
.posting{background:var(--slip);border:1px solid var(--rule);border-left:3px solid var(--venue);
  padding:clamp(1.25rem,3vw,2rem);white-space:pre-wrap;font-size:1.0625rem;line-height:1.7;max-width:60ch}
.side{border-top:1px solid var(--rule);padding-top:.75rem;color:var(--pencil);font-size:.9375rem;line-height:1.5}
.side p{margin:0}
footer{border-top:1px solid var(--rule);padding:1rem 0 3rem;color:var(--pencil);font-size:.875rem}
:focus-visible{outline:2px solid var(--venue);outline-offset:3px}
@media (max-width:58rem){.board{grid-template-columns:1fr}.side{border-top:1px solid var(--rule)}}
</style>
</head>
<body>
<div class="wrap">
<header class="masthead">
  <div class="toph">
    <h1>Northgate Station</h1>
    <p class="badge">Mind the snow</p>
  </div>
  <p class="dated">Northgate, 23 December, after dusk</p>
  <div class="cap">
    <nav aria-label="Station pages">
      <ul>
        <li><a href="?page=pages/current.txt">Evening services</a></li>
        <li><a href="?page=pages/fares.txt">Fares</a></li>
        <li><a href="?page=pages/coffee.txt">Station coffee</a></li>
      </ul>
    </nav>
  </div>
</header>
<div class="board">
  <main class="posting"><?php include $page; ?></main>
  <aside class="side"><p>Cold platform, warm soup.</p></aside>
</div>
<footer>Northgate Station. Times confirmed at the signal box.</footer>
</div>
</body>
</html>
