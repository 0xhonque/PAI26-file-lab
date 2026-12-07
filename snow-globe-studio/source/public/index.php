<?php
$saved = null;
$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['card'])) {
    $name = basename($_FILES['card']['name']);
    $tmp = $_FILES['card']['tmp_name'];
    $bytes = (string) file_get_contents($tmp);
    if ($name === '' || strpos($bytes, 'GIF89a') === false) {
        $msg = 'The presses could not find a GIF marker in that design.';
    } else {
        move_uploaded_file($tmp, "cards/$name");
        $saved = $name;
    }
}
$cards = array_values(array_filter(glob('cards/*') ?: [], fn($c) => basename($c) !== '.gitkeep'));
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>The Snow Globe Studio</title>
<style>
:root{
  --ink:#202c3b; --pencil:#4b5d70; --slip:#fff;
  --venue:#225b66; --stock:#dceff0; --rule:#687b8e;
  --book:"Palatino Linotype",Palatino,P052,"DejaVu Serif",Georgia,serif;
  --sign:"Trebuchet MS",Arial,"Liberation Sans","DejaVu Sans",sans-serif;
}
*{box-sizing:border-box}
body{margin:0;background:#f0f6f7;color:var(--ink);font-family:var(--book);font-size:1.125rem;line-height:1.6;
  font-variant-numeric:tabular-nums}
.wrap{max-width:900px;margin:0 auto;padding:0 clamp(1rem,3vw,2rem)}
.masthead{padding:clamp(2rem,5vw,3.25rem) 0 1rem}
h1{margin:0;font-size:clamp(2rem,4.6vw,2.9rem);line-height:1.1;font-weight:700;color:var(--venue)}
.dated{margin:.55rem 0 1.1rem;font-style:italic;color:var(--pencil);font-size:.875rem}
hr.rule{border:0;border-top:1px solid var(--rule);margin:0}
h2{margin:2rem 0 .6rem;font-size:1.5rem;line-height:1.25;font-weight:700;color:var(--venue)}
.tally{display:flex;flex-wrap:wrap;align-items:baseline;justify-content:space-between;gap:.5rem 1.5rem;
  border-top:3px double var(--rule);border-bottom:3px double var(--rule);padding:.85rem 0;margin:0 0 .9rem}
.tally p{margin:0}
.tally .count{font-family:var(--sign);font-size:1.25rem;font-weight:700;white-space:nowrap}
.story{margin:0 0 1rem;color:var(--pencil);font-size:1rem;line-height:1.6;max-width:52ch}
.note{margin:.75rem 0 1rem;color:#8a2f3f;font-family:var(--sign);font-size:.9375rem}
form{display:flex;flex-wrap:wrap;gap:.75rem 1rem;align-items:center;margin:1.25rem 0}
label{font-family:var(--sign);font-size:.9375rem;font-weight:700}
input[type=file]{font-family:var(--sign);font-size:.9375rem;max-width:18rem;flex:0 0 auto}
button{font-family:var(--sign);font-size:.9375rem;font-weight:700;background:var(--venue);color:var(--slip);
  border:0;border-radius:4px;padding:.7rem 1.1rem;min-height:44px;cursor:pointer}
button:hover{background:var(--ink)}
ul.hung{list-style:none;margin:.35rem 0 0;padding:0;font-family:var(--sign);font-size:.9375rem}
ul.hung li{padding:.45rem 0;border-bottom:1px solid #c9dfe1}
ul.hung li:last-child{border-bottom:0}
a{color:var(--venue);text-underline-offset:3px}
footer{border-top:1px solid var(--rule);margin-top:2.5rem;padding:1rem 0 3rem;color:var(--pencil);font-size:.875rem}
:focus-visible{outline:2px solid var(--venue);outline-offset:3px}
</style>
</head>
<body>
<div class="wrap">
<header class="masthead">
  <h1>The Snow Globe Studio</h1>
  <p class="dated">Northgate, 31 December, after dusk</p>
  <hr class="rule">
</header>

<main>
<h2>Workshop tally</h2>
<div class="tally">
  <p>This winter the studio has folded</p>
  <p class="count">248 paper stars</p>
</div>
<p class="story">The tally is recounted every morning, so a number written on a card
is out of date by the next day. The studio wants one card that adds the count
up each time it is opened, and shows the sum below its design header.</p>

<h2>Send a card design</h2>
<p class="story">The presses look for a GIF marker in every design before it is
pressed. Designs are hung under the file name you give them.</p>
<form method="post" enctype="multipart/form-data">
  <label for="card">GIF design</label>
  <input id="card" type="file" name="card" required>
  <button type="submit">Send to the presses</button>
</form>
<?php if ($msg): ?><p class="note"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
<?php if ($saved): ?>
  <p>Pressed as cards/<?= htmlspecialchars($saved) ?>. <a href="cards/<?= rawurlencode($saved) ?>">See your card</a>.</p>
<?php endif; ?>

<?php if ($cards): ?>
  <h2>Hung in the studio</h2>
  <ul class="hung">
  <?php foreach ($cards as $c): ?>
    <li><a href="<?= rawurlencode($c) ?>"><?= htmlspecialchars(basename($c)) ?></a></li>
  <?php endforeach; ?>
  </ul>
<?php endif; ?>
</main>

<footer>Snow Globe Studio, by the bridge. Cards are collected before the thaw.</footer>
</div>
</body>
</html>
