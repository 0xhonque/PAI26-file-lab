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
<link rel="preload" href="assets/fonts/eczar-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/town.css">
<link rel="stylesheet" href="assets/venue.css">
<script defer src="assets/town.js"></script>
</head>
<body data-venue="santa-scrapbook">
<header class="masthead">
  <div class="wrap">
    <div>
      <h1>Santa's&nbsp;Postcard Scrapbook</h1>
      <p class="intro">Christmas greetings, kept by the town post.</p>
      <p class="dated">Northgate, 31 December, after dusk</p>
    </div>
    <div class="scene illustration" aria-hidden="true">
      <img src="assets/scene.svg" alt="" width="760" height="480">
    </div>
    <div class="rule"></div>
  </div>
</header>

<div class="layout">
  <div class="wrap">
    <main class="gatefold">
      <section class="face">
        <h2>Send a postcard</h2>
        <p class="story">Santa's scrapbook keeps the cards children send to the town.
        Every card that arrives is filed under the name the sender chose.</p>
        <form method="post" enctype="multipart/form-data" data-form>
          <label for="card">Picture postcard</label>
          <input id="card" type="file" name="card" required>
          <button type="submit">Send it</button>
          <p data-status role="status"></p>
        </form>
        <?php if ($msg): ?><p class="note" data-result="error"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
        <?php if ($saved): ?>
          <p class="take">Kept in the scrapbook as <?= htmlspecialchars($saved) ?>.
          <a href="view.php?card=<?= rawurlencode($saved) ?>">Read the card as plain text</a></p>
        <?php endif; ?>
        <?php if ($stamp): ?>
          <div class="stamp" data-result="ok">The curator opened this card and found it was not a picture. It is returned to the sender with the curator's stamp: <strong><?= htmlspecialchars($stamp) ?></strong></div>
        <?php endif; ?>
        <p class="take">No card ready? <a href="letter.txt">Take a sample wish</a> and send it on.</p>
      </section>
      <div class="seam" aria-hidden="true"></div>
      <section class="face">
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
  </div>
</div>

<footer><div class="wrap">Northgate, card post to the town archive.</div></footer>
</body>
</html>
