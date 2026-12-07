<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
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
body{font-family:'Trebuchet MS',Verdana,sans-serif;background:#eef4f6;color:#26333a;margin:0}
header{background:#2e6b7a;color:#f2f8fa;padding:1.2rem 1.6rem}
h1{margin:0;font-size:1.4rem;font-weight:normal;letter-spacing:.05em}
header .sub{color:#cfe4ea;font-size:.85rem}
main{max-width:620px;margin:1.8rem auto;padding:0 1rem}
section{background:#fff;border:1px solid #d3e2e6;border-radius:8px;padding:1.4rem 1.6rem;margin-bottom:1.2rem;box-shadow:0 2px 6px rgba(30,80,90,.08)}
h2{margin:0 0 .6rem;font-size:1rem;font-weight:600;color:#2e6b7a;text-transform:uppercase;letter-spacing:.08em}
.story{color:#4a5d64}
.note{color:#b3452f}
.tally{background:#f4fafb;border:1px dashed #2e6b7a;border-radius:6px;padding:.9rem 1.1rem}
form{display:flex;gap:.6rem;align-items:center;flex-wrap:wrap}
input[type=submit]{background:#2e6b7a;color:#fff;border:0;border-radius:4px;padding:.45rem 1rem;cursor:pointer}
a{color:#2e6b7a}
ul{margin:.4rem 0 0;padding-left:1.2rem}
</style>
</head>
<body>
<header><h1>The Snow Globe Studio</h1><span class="sub">winter cards, printed while you wait</span></header>
<main>
<section>
<h2>Workshop tally</h2>
<div class="tally"><p>This winter the studio has folded <strong>248 paper stars</strong>.</p>
<p class="story">The tally is recounted every morning, so a number written on a card
is out of date by the next day. The studio wants one card that adds the count
up each time it is opened, and shows the sum below its design header.</p></div>
</section>
<section>
<h2>Send a card design</h2>
<p class="story">The presses look for a GIF marker in every design before it is
pressed. Designs are hung under the file name you give them.</p>
<form method="post" enctype="multipart/form-data">
<input type="file" name="card" required>
<input type="submit" value="Send to the presses">
</form>
<?php if ($msg): ?><p class="note"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
<?php if ($saved): ?>
<p>Pressed as <strong>cards/<?= htmlspecialchars($saved) ?></strong>.
<a href="cards/<?= rawurlencode($saved) ?>">See your card</a>.</p>
<?php endif; ?>
</section>
<?php if ($cards): ?>
<section>
<h2>Hung in the studio</h2>
<ul><?php foreach ($cards as $c): ?>
<li><a href="<?= rawurlencode($c) ?>"><?= htmlspecialchars(basename($c)) ?></a></li>
<?php endforeach; ?></ul>
</section>
<?php endif; ?>
</main>
</body>
</html>
