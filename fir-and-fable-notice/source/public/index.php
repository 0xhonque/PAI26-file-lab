<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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
body{font-family:Georgia,serif;background:#efe9dc;color:#33302a;margin:0}
header{background:#4a5d43;color:#f4f1e8;padding:1.1rem 1.6rem}
h1{margin:0;font-size:1.45rem;font-weight:normal;letter-spacing:.02em}
header .sub{color:#d8dfc9;font-size:.85rem;font-style:italic}
nav{background:#e4ddcb;padding:.6rem 1.6rem;border-bottom:1px solid #cfc6ad}
nav a{color:#4a5d43;margin-right:1.2rem;text-decoration:none;font-size:.92rem}
main{max-width:620px;margin:1.8rem auto;padding:1.6rem 2rem;background:#fbf8f0;border:1px solid #ddd4bd;box-shadow:0 2px 5px rgba(60,60,30,.07);line-height:1.55}
h2{font-size:1.05rem;text-transform:uppercase;letter-spacing:.08em;color:#6b5b3e;font-weight:normal}
.note{color:#8f2d2d}
.alert{border:2px solid #8f2d2d;background:#fdf0ee;color:#6d1f1a;padding:1rem;margin:1rem 0;white-space:pre-wrap}
form{display:flex;gap:.6rem;align-items:center;flex-wrap:wrap}
input[type=submit]{background:#4a5d43;color:#fff;border:0;border-radius:4px;padding:.45rem 1rem;cursor:pointer}
a{color:#5a4630}
ul{padding-left:1.2rem;margin:.4rem 0}
code{background:#eee5cf;padding:.1rem .3rem;border-radius:3px}
.notice{background:#fdf6e3;border:1px solid #e3d5ae;padding:1rem;white-space:pre-wrap}
</style>
</head>
<body>
<header><h1>Fir &amp; Fable Bookshop</h1><span class="sub">corner of Pine Street, since 1987</span></header>
<nav>
<a href="?p=home">Home</a>
<a href="?p=hours">Opening hours</a>
<a href="?p=print">Printable hours</a>
<a href="?p=notes">Notices</a>
</nav>
<main>
<?php if ($p === 'hours' || $p === 'print'): ?>
<h2><?= $p === 'print' ? 'Printable hours' : 'Opening hours' ?></h2>
<?php if ($p === 'print'): ?>
<p>For the window. Printed from <code>notices/hours.txt</code>.</p>
<?php endif; ?>
<?php if ($tampered): ?>
<div class="alert">The window notice no longer matches the sealed copy in the safe.
Reprint from the sealed original before opening:<br>
<?= htmlspecialchars((string) file_get_contents($sealed)) ?></div>
<?php endif; ?>
<div class="notice"><?= htmlspecialchars((string) @file_get_contents($current)) ?></div>

<?php elseif ($p === 'notes'): ?>
<h2>Notices</h2>
<p>Leave a note for the shop. Notes go up as plain text (.txt), pinned by the file name you give them.</p>
<form method="post" enctype="multipart/form-data">
<input type="file" name="note" required>
<input type="submit" value="Pin it up">
</form>
<?php if ($msg): ?><p class="note"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
<?php if ($pinned): ?><p>Pinned to the noticeboard as <code>notices/<?= htmlspecialchars($pinned) ?></code>.</p><?php endif; ?>
<h2>Currently pinned</h2>
<ul><?php foreach ($notes as $n): ?>
<li><a href="?p=print"><?= htmlspecialchars(basename($n)) ?></a></li>
<?php endforeach; ?></ul>

<?php else: ?>
<h2>Welcome</h2>
<p>Secondhand books, cedar shelves, and a cat named Marginalia.</p>
<p>The shop closes early on 31 December for the New Year walk.
Check the <a href="?p=hours">opening hours notice</a> before you set out.</p>
<?php endif; ?>
</main>
</body>
</html>
