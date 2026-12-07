<?php
$photos = [
    ['file' => 'market-square.png', 'caption' => 'The market square, last December'],
    ['file' => 'gingerbread-house.png', 'caption' => 'The famous gingerbread house. Stall unknown.'],
    ['file' => 'lantern-walk.png', 'caption' => 'The lantern walk, closing night'],
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>The December Album</title>
<style>
:root{
  --ink:#202c3b; --paper:#efe9f4; --pencil:#4b5d70;
  --venue:#39334e; --stock:#e9e2f2; --rule:#687b8e;
  --book:"Palatino Linotype",Palatino,P052,"DejaVu Serif",Georgia,serif;
  --sign:"Trebuchet MS",Arial,"Liberation Sans","DejaVu Sans",sans-serif;
}
*{box-sizing:border-box}
body{margin:0;background:#e9e2f2;color:var(--ink);font-family:var(--book);font-size:1.125rem;line-height:1.6}
.wrap{max-width:1100px;margin:0 auto;padding:0 clamp(1rem,3vw,2rem)}
.masthead{padding:clamp(2rem,5vw,3.25rem) 0 1rem}
h1{margin:0;font-size:clamp(2rem,4.6vw,2.9rem);line-height:1.1;font-weight:700;color:var(--venue)}
.sub{margin:.35rem 0 0;font-style:italic;color:var(--pencil);font-size:.9375rem}
.dated{margin:.55rem 0 1.1rem;font-style:italic;color:var(--pencil);font-size:.875rem}
hr.rule{border:0;border-top:1px solid var(--rule);margin:0}
.lede{margin:2rem 0 2.25rem;max-width:62ch;font-size:1.0625rem;line-height:1.7}
.plates{display:grid;grid-template-columns:1fr 1.6fr 1fr;gap:clamp(1rem,2.5vw,1.75rem);align-items:start;padding-bottom:2.5rem}
figure{position:relative;margin:0;background:var(--venue);padding:.6rem}
figure > a{display:block;position:relative}
figure > a::before,figure > a::after{content:"";position:absolute;width:1.1rem;height:1.1rem;
  border:2px solid #f5d9b0;opacity:.9}
figure > a::before{top:-.3rem;left:-.3rem;border-right:0;border-bottom:0}
figure > a::after{bottom:-.3rem;right:-.3rem;border-left:0;border-top:0}
figure img{display:block;width:100%;height:auto}
figcaption{padding:.6rem .15rem .1rem;color:#efe9f4;font-family:var(--sign);font-size:.875rem;line-height:1.5}
figcaption a{display:inline-block;margin-top:.2rem;color:#f5d9b0;text-underline-offset:3px}
.mid{margin-top:clamp(0rem,2vw,2.5rem)}
footer{border-top:1px solid var(--rule);padding:1rem 0 3rem;color:var(--pencil);font-size:.875rem}
a{color:var(--venue)}
:focus-visible{outline:2px solid var(--venue);outline-offset:3px}
figure a:focus-visible{outline-color:#f5d9b0}
@media (max-width:60rem){
  .plates{grid-template-columns:1fr 1fr}
  .mid{grid-column:1/-1;grid-row:1;margin-top:0}
}
@media (max-width:34rem){.plates{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="wrap">
<header class="masthead">
  <h1>The December Album</h1>
  <p class="sub">kept by the town archive</p>
  <p class="dated">Northgate, last December</p>
  <hr class="rule">
</header>

<p class="lede">Last year's Christmas market included a gingerbread house that everyone
still talks about, but nobody recalls which stall made it.
The archive keeps the original photographs, and the archivist's notes travel
inside the scans rather than in the captions.
Click a photo to open the original file.</p>

<main class="plates">
<?php foreach ($photos as $ph): ?>
  <figure<?= basename($ph['file'], '.png') === 'gingerbread-house' ? ' class="mid"' : '' ?>>
    <a href="photos/<?= $ph['file'] ?>"><img src="photos/<?= $ph['file'] ?>" alt="<?= htmlspecialchars($ph['caption']) ?>"></a>
    <figcaption><?= htmlspecialchars($ph['caption']) ?>
    <a href="photos/<?= $ph['file'] ?>">original</a></figcaption>
  </figure>
<?php endforeach; ?>
</main>

<footer>Scanned from the album of the town archive. Handle with clean mittens.</footer>
</div>
</body>
</html>
