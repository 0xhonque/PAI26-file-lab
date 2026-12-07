<?php
$saved = null;
$msg = null;
$stamp = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['card'])) {
    $name = basename($_FILES['card']['name']);
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if ($name === '' || !in_array($ext, ['png', 'jpg', 'jpeg'], true)) {
        $msg = 'The scrapbook keeps pictures only. Try a .png or a .jpg.';
    } else {
        move_uploaded_file($_FILES['card']['tmp_name'], "uploads/$name");
        $saved = $name;
        // the curator reopens every card that made it in
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file("uploads/$name");
        if (strpos($mime, 'image/') !== 0) {
            $stamp = trim((string) @file_get_contents('/flag.txt'));
        }
    }
}
$cards = glob('uploads/*.{png,jpg,jpeg}', GLOB_BRACE) ?: [];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Santa's Postcard Scrapbook</title>
<style>
:root{
  --ink:#202c3b; --pencil:#4b5d70; --slip:#fff;
  --venue:#733753; --stock:#f2dde7; --rule:#687b8e;
  --book:"Palatino Linotype",Palatino,P052,"DejaVu Serif",Georgia,serif;
  --sign:"Trebuchet MS",Arial,"Liberation Sans","DejaVu Sans",sans-serif;
}
*{box-sizing:border-box}
body{margin:0;background:var(--stock);color:var(--ink);font-family:var(--book);font-size:1.125rem;line-height:1.6}
.wrap{max-width:960px;margin:0 auto;padding:0 clamp(1rem,3vw,2rem)}
.masthead{padding:clamp(2rem,5vw,3.25rem) 0 1rem}
h1{margin:0;font-size:clamp(2rem,4.6vw,2.9rem);line-height:1.1;font-weight:700;color:var(--venue)}
.dated{margin:.55rem 0 1.1rem;font-style:italic;color:var(--pencil);font-size:.875rem}
hr.rule{border:0;border-top:1px solid var(--rule);margin:0}
.card{background:var(--slip);border:1px solid var(--rule);margin:2rem 0 3rem;display:grid;grid-template-columns:1fr 1px 19rem}
.card>section{padding:clamp(1.25rem,3vw,2rem);min-width:0}
.seam{background:var(--rule)}
h2{margin:0 0 .5rem;font-size:1.5rem;line-height:1.25;font-weight:700;color:var(--venue)}
.story{margin:0 0 1.1rem;color:var(--pencil);font-size:1rem;line-height:1.6;max-width:46ch}
form{display:flex;flex-wrap:wrap;gap:.75rem 1rem;align-items:center;margin:0 0 1rem}
label{font-family:var(--sign);font-size:.9375rem;font-weight:700}
input[type=file]{font-family:var(--sign);font-size:.9375rem;max-width:18rem;flex:0 0 auto}
button{font-family:var(--sign);font-size:.9375rem;font-weight:700;background:var(--venue);color:var(--slip);border:0;border-radius:4px;padding:.7rem 1.1rem;min-height:44px;cursor:pointer}
button:hover{background:var(--ink)}
.note{margin:0 0 1rem;color:#8a2f3f;font-family:var(--sign);font-size:.9375rem}
.stamp{margin:1rem 0 0;padding:1rem 1.1rem;border:1px dashed var(--venue);color:var(--venue);font-family:var(--sign);font-size:.9375rem;line-height:1.55;background:#fff8fb}
.stamp strong{display:block;margin-top:.4rem;font-size:1rem;word-break:break-word}
ul.filed{list-style:none;margin:.5rem 0 0;padding:0;font-family:var(--sign);font-size:.9375rem}
ul.filed li{padding:.45rem 0;border-bottom:1px solid #e5cfda}
ul.filed li:last-child{border-bottom:0}
a{color:var(--venue);text-underline-offset:3px}
.take{font-size:.9375rem;font-family:var(--sign);color:var(--pencil)}
footer{border-top:1px solid var(--rule);padding:1rem 0 3rem;color:var(--pencil);font-size:.875rem}
:focus-visible{outline:2px solid var(--venue);outline-offset:3px}
@media (max-width:52rem){.card{grid-template-columns:1fr}.seam{height:1px}}
</style>
</head>
<body>
<div class="wrap">
<header class="masthead">
  <h1>Santa's Postcard Scrapbook</h1>
  <p class="dated">Northgate, 31 December, after dusk</p>
  <hr class="rule">
</header>

<main class="card">
  <section>
    <h2>Send a postcard</h2>
    <p class="story">Santa's scrapbook keeps the cards children send to the town.
    Every card that arrives is filed under the name the sender chose.</p>
    <form method="post" enctype="multipart/form-data">
      <label for="card">Picture postcard</label>
      <input id="card" type="file" name="card" required>
      <button type="submit">Send it</button>
    </form>
    <?php if ($msg): ?><p class="note"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
    <?php if ($saved): ?>
      <p class="take">Kept in the scrapbook as <?= htmlspecialchars($saved) ?>.
      <a href="view.php?card=<?= rawurlencode($saved) ?>">Read the card as plain text</a></p>
    <?php endif; ?>
    <?php if ($stamp): ?>
      <div class="stamp">The curator opened this card and found it was not a picture.
      It is returned to the sender with the curator's stamp:
      <strong><?= htmlspecialchars($stamp) ?></strong></div>
    <?php endif; ?>
    <p class="take">No card ready? <a href="letter.txt">Take a sample wish</a> and send it on.</p>
  </section>
  <div class="seam" aria-hidden="true"></div>
  <section>
    <h2>The scrapbook</h2>
    <?php if ($cards): ?>
      <ul class="filed">
      <?php foreach ($cards as $c): ?>
        <li><a href="view.php?card=<?= rawurlencode(basename($c)) ?>"><?= htmlspecialchars(basename($c)) ?></a></li>
      <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="story">The scrapbook is empty. It waits.</p>
    <?php endif; ?>
  </section>
</main>

<footer>Northgate, card post to the town archive.</footer>
</div>
</body>
</html>
