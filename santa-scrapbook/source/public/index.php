<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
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
body{font-family:'Iowan Old Style',Georgia,serif;background:#faf3ea;color:#3a2a24;margin:0}
header{background:#a12b23;color:#fdf6ec;padding:1.2rem 1.6rem}
h1{margin:0;font-size:1.5rem;font-weight:normal;font-style:italic;letter-spacing:.03em}
main{max-width:600px;margin:1.8rem auto;padding:0 1rem}
section{background:#fffdf8;border:1px solid #ecd9c3;border-radius:6px;padding:1.4rem 1.6rem;margin-bottom:1.2rem;box-shadow:0 2px 5px rgba(90,40,20,.07)}
h2{margin:0 0 .6rem;font-size:1.05rem;font-weight:normal;text-transform:uppercase;letter-spacing:.08em;color:#8a5a2b}
.story{color:#6d503c}
.note{color:#a12b23}
.stamp{border:2px dashed #a12b23;color:#a12b23;padding:.7rem 1rem;margin-top:.8rem;font-family:'Courier New',monospace}
form{display:flex;gap:.6rem;align-items:center;flex-wrap:wrap}
input[type=submit]{background:#2e6b45;color:#fff;border:0;border-radius:4px;padding:.45rem 1rem;cursor:pointer}
a{color:#2e6b45}
ul{margin:.4rem 0 0;padding-left:1.2rem}
</style>
</head>
<body>
<header><h1>Santa's Postcard Scrapbook</h1></header>
<main>
<section>
<h2>Send a postcard</h2>
<p class="story">Santa's scrapbook keeps the cards children send to the town.
Every card that arrives is filed under the name the sender chose.</p>
<form method="post" enctype="multipart/form-data">
<input type="file" name="card" required>
<input type="submit" value="Send it">
</form>
<?php if ($msg): ?><p class="note"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
<?php if ($saved): ?>
<p>Kept in the scrapbook as <strong><?= htmlspecialchars($saved) ?></strong>.
<a href="view.php?card=<?= rawurlencode($saved) ?>">Read the card as plain text</a>.</p>
<?php endif; ?>
<?php if ($stamp): ?>
<div class="stamp">The curator opened this card and found it was not a picture.
It is returned to the sender with the curator's stamp:<br><strong><?= htmlspecialchars($stamp) ?></strong></div>
<?php endif; ?>
<p class="story">No card ready? <a href="letter.txt">Take a sample wish</a> and send it on.</p>
</section>
<section>
<h2>The scrapbook</h2>
<?php if ($cards): ?>
<ul><?php foreach ($cards as $c): ?>
<li><a href="view.php?card=<?= rawurlencode(basename($c)) ?>"><?= htmlspecialchars(basename($c)) ?></a></li>
<?php endforeach; ?></ul>
<?php else: ?>
<p class="story">The scrapbook is empty. It waits.</p>
<?php endif; ?>
</section>
</main>
</body>
</html>
