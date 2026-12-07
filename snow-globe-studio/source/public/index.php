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
<link rel="preload" href="assets/fonts/eczar-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/town.css">
<link rel="stylesheet" href="assets/venue.css">
<script defer src="assets/town.js"></script>
</head>
<body data-venue="snow-globe-studio">
<header class="masthead">
  <div class="wrap">
    <div>
      <h1>The&nbsp;Snow&nbsp;Globe Studio</h1>
      <p class="intro">Paper stars and winter cards from the print shop by the bridge.</p>
      <p class="dated">Northgate, 31 December, after dusk</p>
    </div>
    <div class="scene illustration" aria-hidden="true">
      <img src="assets/scene.svg" alt="" width="760" height="480">
    </div>
    <div class="rule"></div>
  </div>
</header>

<main class="layout">
  <div class="wrap">
    <div class="workbench">
      <section class="ledger">
        <h2>Workshop tally</h2>
        <div class="tally">
          <p>This winter the studio has folded</p>
          <p class="count">248 paper stars</p>
        </div>
        <p class="story">The tally is recounted every morning, so a number written on a card
is out of date by the next day. The studio wants one card that adds the count
up each time it is opened, and shows the sum below its design header.</p>
      </section>
      <section class="intake">
        <h2>Send a card design</h2>
        <p class="story">The presses look for a GIF marker in every design before it is
        pressed. Designs are hung under the file name you give them.</p>
        <form data-form method="post" enctype="multipart/form-data">
          <label for="card">GIF design</label>
          <input id="card" type="file" name="card" required>
          <button type="submit">Send to the presses</button>
          <p data-status role="status"></p>
        </form>
<?php if ($msg): ?><p class="note" data-result="error"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
<?php if ($saved): ?>
        <p data-result="ok">Pressed as cards/<?= htmlspecialchars($saved) ?>. <a href="cards/<?= rawurlencode($saved) ?>">See your card</a>.</p>
<?php endif; ?>

<?php if ($cards): ?>
        <h2 class="hung-heading">Hung in the studio</h2>
        <ul class="hung">
<?php foreach ($cards as $c): ?>
          <li><a href="<?= rawurlencode($c) ?>"><?= htmlspecialchars(basename($c)) ?></a></li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
      </section>
    </div>
  </div>
</main>

<footer><div class="wrap">Snow Globe Studio, by the bridge. Cards are collected before the thaw.</div></footer>
</body>
</html>
