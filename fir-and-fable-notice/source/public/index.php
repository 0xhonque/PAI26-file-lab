<?php
// The sealed original. If the window notice is replaced, the shop reprints this.
$sealed = '../private/hours-original.txt';
$sealedHash = hash_file('sha256', $sealed);
$current = 'notices/hours.txt';
$tampered = !is_file($current) || hash_file('sha256', $current) !== $sealedHash;

$p = $_GET['p'] ?? 'home';
$pinned = null;
$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['note'])) {
    $name = basename($_FILES['note']['name']);
    if ($name === '' || strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'txt') {
        $msg = 'Notes go up as plain text (.txt).';
    } else {
        move_uploaded_file($_FILES['note']['tmp_name'], "notices/$name");
        $pinned = $name;
        $tampered = strpos($name, 'hours') === 0;
    }
}
$notes = glob('notices/*.txt') ?: [];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Fir &amp; Fable Bookshop</title>
<style>
:root{
  --ink:#202c3b; --pencil:#4b5d70; --slip:#fff;
  --venue:#254a41; --stock:#deeae2; --rule:#687b8e;
  --book:"Palatino Linotype",Palatino,P052,"DejaVu Serif",Georgia,serif;
  --sign:"Trebuchet MS",Arial,"Liberation Sans","DejaVu Sans",sans-serif;
}
*{box-sizing:border-box}
body{margin:0;background:var(--stock);color:var(--ink);font-family:var(--book);font-size:1.125rem;line-height:1.6}
.wrap{max-width:960px;margin:0 auto;padding:0 clamp(1rem,3vw,2rem)}
.masthead{padding:clamp(2rem,5vw,3.25rem) 0 1rem}
h1{margin:0;font-size:clamp(2rem,4.6vw,2.9rem);line-height:1.1;font-weight:700;color:var(--venue)}
.sub{margin:.35rem 0 0;font-style:italic;color:var(--pencil);font-size:.9375rem}
.dated{margin:.55rem 0 1.1rem;font-style:italic;color:var(--pencil);font-size:.875rem}
hr.rule{border:0;border-top:1px solid var(--rule);margin:0}
nav ul{list-style:none;display:flex;flex-wrap:wrap;gap:.25rem 1.5rem;margin:0;padding:.7rem 0;font-family:var(--sign);font-size:.9375rem;border-bottom:1px solid var(--rule)}
nav a{color:var(--venue);text-decoration:none;padding:.3rem 0;border-bottom:1px solid transparent}
nav a:hover,nav a:focus-visible{border-bottom-color:var(--venue)}
main{padding:2rem 0 3rem;max-width:68ch}
h2{margin:0 0 .75rem;font-size:1.5rem;line-height:1.25;font-weight:700;color:var(--venue)}
p{margin:0 0 1rem}
.note{margin:0 0 1rem;color:#8a2f3f;font-family:var(--sign);font-size:.9375rem}
.alert{margin:0 0 1.25rem;padding:1rem 1.15rem;border:1px solid #8a2f3f;border-left:3px solid #8a2f3f;
  color:#6d1f1a;font-family:var(--sign);font-size:.9375rem;line-height:1.55;white-space:pre-wrap}
.notice{background:var(--slip);border:1px solid var(--rule);border-top:3px solid var(--venue);
  padding:clamp(1.25rem,3vw,1.75rem);white-space:pre-wrap;font-size:1.0625rem;line-height:1.7;max-width:52ch}
form{display:flex;flex-wrap:wrap;gap:.75rem 1rem;align-items:center;margin:0 0 1rem}
label{font-family:var(--sign);font-size:.9375rem;font-weight:700}
input[type=file]{font-family:var(--sign);font-size:.9375rem;max-width:100%}
button{font-family:var(--sign);font-size:.9375rem;font-weight:700;background:var(--venue);color:var(--slip);
  border:0;border-radius:4px;padding:.7rem 1.1rem;min-height:44px;cursor:pointer}
button:hover{background:var(--ink)}
ul.pinned{list-style:none;margin:.35rem 0 0;padding:0;font-family:var(--sign);font-size:.9375rem}
ul.pinned li{padding:.45rem 0;border-bottom:1px solid #c7d8cd}
ul.pinned li:last-child{border-bottom:0}
a{color:var(--venue);text-underline-offset:3px}
footer{border-top:1px solid var(--rule);padding:1rem 0 3rem;color:var(--pencil);font-size:.875rem}
:focus-visible{outline:2px solid var(--venue);outline-offset:3px}
</style>
</head>
<body>
<div class="wrap">
<header class="masthead">
  <h1>Fir &amp; Fable Bookshop</h1>
  <p class="sub">corner of Pine Street, since 1987</p>
  <p class="dated">Northgate, 30 December, after dusk</p>
  <hr class="rule">
  <nav aria-label="Shop pages">
    <ul>
      <li><a href="?p=home">Home</a></li>
      <li><a href="?p=hours">Opening hours</a></li>
      <li><a href="?p=print">Printable hours</a></li>
      <li><a href="?p=notes">Notices</a></li>
    </ul>
  </nav>
</header>
<main>
<?php if ($p === 'hours' || $p === 'print'): ?>
  <h2><?= $p === 'print' ? 'Printable hours' : 'Opening hours' ?></h2>
  <?php if ($p === 'print'): ?>
    <p>For the window. Printed from notices/hours.txt.</p>
  <?php endif; ?>
  <?php if ($tampered): ?>
    <div class="alert">The window notice no longer matches the sealed copy in the safe.
Reprint from the sealed original before opening:
<?= htmlspecialchars((string) file_get_contents($sealed)) ?></div>
  <?php endif; ?>
  <div class="notice"><?= htmlspecialchars((string) @file_get_contents($current)) ?></div>

<?php elseif ($p === 'notes'): ?>
  <h2>Notices</h2>
  <p>Leave a note for the shop. Notes go up as plain text (.txt), pinned by the file name you give them.</p>
  <form method="post" enctype="multipart/form-data">
    <label for="note">Shop note</label>
    <input id="note" type="file" name="note" required>
    <button type="submit">Pin it up</button>
  </form>
  <?php if ($msg): ?><p class="note"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
  <?php if ($pinned): ?><p>Pinned to the noticeboard as notices/<?= htmlspecialchars($pinned) ?>.</p><?php endif; ?>
  <h2>Currently pinned</h2>
  <ul class="pinned">
  <?php foreach ($notes as $n): ?>
    <li><a href="?p=print"><?= htmlspecialchars(basename($n)) ?></a></li>
  <?php endforeach; ?>
  </ul>

<?php else: ?>
  <h2>Welcome</h2>
  <p>Secondhand books, cedar shelves, and a cat named Marginalia.</p>
  <p>The shop closes early on 31 December for the New Year walk.
  Check the <a href="?p=hours">opening hours notice</a> before you set out.</p>
<?php endif; ?>
</main>
<footer>Fir &amp; Fable, Pine Street. Bring the books back before the thaw.</footer>
</div>
</body>
</html>
