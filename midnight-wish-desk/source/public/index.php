<?php
$receipt = null;
$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['wish'])) {
    $name = basename($_FILES['wish']['name']);
    if ($name === '' || strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'txt') {
        $msg = 'The wish desk keeps letters as plain text (.txt).';
    } else {
        move_uploaded_file($_FILES['wish']['tmp_name'], "wishes/$name");
        $receipt = "wishes/$name";
    }
}
$cry = $_GET['cry'] ?? null;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>The Midnight Wish Desk</title>
<style>
:root{
  --ink:#202c3b; --pencil:#4b5d70; --slip:#fff; --dusk:#202e49;
  --venue:#745021; --stock:#fae2a9; --rule:#687b8e;
  --book:"Palatino Linotype",Palatino,P052,"DejaVu Serif",Georgia,serif;
  --sign:"Trebuchet MS",Arial,"Liberation Sans","DejaVu Sans",sans-serif;
}
*{box-sizing:border-box}
body{margin:0;background:var(--dusk);color:#eff4f8;font-family:var(--book);font-size:1.125rem;line-height:1.6}
.wrap{max-width:960px;margin:0 auto;padding:0 clamp(1rem,3vw,2rem)}
.masthead{padding:clamp(2rem,5vw,3.25rem) 0 1rem}
h1{margin:0;font-size:clamp(2rem,4.6vw,2.9rem);line-height:1.1;font-weight:700;color:var(--stock)}
.dated{margin:.55rem 0 1.1rem;font-style:italic;color:#c3cede;font-size:.875rem}
hr.rule{border:0;border-top:1px solid #46536b;margin:0}
.counter{background:#182338;border:1px solid #46536b;margin:2rem 0 1.25rem;padding:clamp(1.25rem,3vw,2rem)}
h2{margin:0 0 .5rem;font-size:1.5rem;line-height:1.25;font-weight:700;color:var(--stock)}
.story{margin:0 0 1.1rem;color:#c3cede;font-size:1rem;line-height:1.6;max-width:46ch}
form{display:flex;flex-wrap:wrap;gap:.75rem 1rem;align-items:center;margin:0 0 1rem}
label{font-family:var(--sign);font-size:.9375rem;font-weight:700}
input[type=file]{font-family:var(--sign);font-size:.9375rem;max-width:18rem;flex:0 0 auto}
button{font-family:var(--sign);font-size:.9375rem;font-weight:700;background:var(--stock);color:#2a1c08;border:0;border-radius:4px;padding:.7rem 1.1rem;min-height:44px;cursor:pointer}
button:hover{background:#fff3cf}
.note{margin:0 0 1rem;color:#f0b9a2;font-family:var(--sign);font-size:.9375rem}
.receipt{margin:1rem 0 0;padding:1rem 1.1rem;background:var(--stock);color:#2a1c08;border:1px solid #c9ab6c;
  border-top:1px dashed #8a6f34;font-family:var(--sign);font-size:.9375rem;line-height:1.5;max-width:24rem}
.receipt code{display:inline-block;margin-top:.35rem;font-family:var(--sign);font-weight:700;word-break:break-all}
.crier{border-top:1px solid var(--stock)}
.crier h2{color:#e8d2a4}
input[type=text]{font-family:var(--sign);font-size:.9375rem;min-height:44px;flex:1 1 14rem;min-width:0;
  background:#0f1826;border:1px solid #46536b;border-radius:4px;padding:.55rem .7rem;color:#eff4f8}
.read{margin:1rem 0 0;padding:1rem 1.1rem;background:#0f1826;border-left:3px solid var(--stock);
  font-family:var(--sign);font-size:.9375rem;line-height:1.6;white-space:pre-wrap;word-break:break-word}
a{color:var(--stock);text-underline-offset:3px}
footer{border-top:1px solid #46536b;margin-top:1.5rem;padding:1rem 0 3rem;color:#a9b6c9;font-size:.875rem}
:focus-visible{outline:2px solid var(--stock);outline-offset:3px}
</style>
</head>
<body>
<div class="wrap">
<header class="masthead">
  <h1>The Midnight Wish Desk</h1>
  <p class="dated">Northgate, 31 December, after dusk</p>
  <hr class="rule">
</header>

<section class="counter">
  <h2>Leave a wish</h2>
  <p class="story">Write a wish for the new year. The desk keeps your letter and stamps
  a receipt with the place where it is kept.</p>
  <form method="post" enctype="multipart/form-data">
    <label for="wish">Wish letter</label>
    <input id="wish" type="file" name="wish" required>
    <button type="submit">Leave your wish</button>
  </form>
  <?php if ($msg): ?><p class="note"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
  <?php if ($receipt): ?>
    <div class="receipt">RECEIPT. Your letter is kept at
    <code><?= htmlspecialchars($receipt) ?></code></div>
  <?php endif; ?>
</section>

<main class="counter crier">
  <h2>The town crier</h2>
  <p class="story">For the midnight announcement, the crier reads aloud any page he is
  handed. He has already practiced his opening.</p>
  <p><a href="?cry=pages/opening.txt">What the crier reads at opening</a></p>
  <form method="get">
    <label for="cry">Page for the crier</label>
    <input id="cry" type="text" name="cry" placeholder="pages/opening.txt">
    <button type="submit">Hand it to the crier</button>
  </form>
  <?php if ($cry !== null): ?>
    <div class="read"><?php include $cry; ?></div>
  <?php endif; ?>
</main>

<footer>Northgate. The desk is open until the bells finish.</footer>
</div>
</body>
</html>
