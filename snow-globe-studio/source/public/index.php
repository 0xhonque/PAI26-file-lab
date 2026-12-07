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
      <h1>The Snow Globe Studio</h1>
      <p class="dated">Northgate, 31 December, after dusk</p>
    </div>
    <div class="rule"></div>
  </div>
</header>

<main class="layout">
  <div class="wrap">
    <div class="ledger">
      <div>
        <h2>Workshop tally</h2>
        <div class="tally">
          <p>This winter the studio has folded</p>
          <p class="count">248 paper stars</p>
        </div>
        <p class="story">The tally is recounted every morning, so a number written on a card
is out of date by the next day. The studio wants one card that adds the count
up each time it is opened, and shows the sum below its design header.</p>
      </div>
      <div class="scene" aria-hidden="true">
        <svg viewBox="0 0 140 172" role="presentation">
          <defs>
            <clipPath id="globe"><path d="M10 98a60 60 0 0 1 120 0v44a14 14 0 0 1-14 14H24a14 14 0 0 1-14-14Z"/></clipPath>
          </defs>
          <path d="M10 98a60 60 0 0 1 120 0v44a14 14 0 0 1-14 14H24a14 14 0 0 1-14-14Z" fill="#00584f"/>
          <g clip-path="url(#globe)">
            <path d="M70 46L74.7 59.5 89 59.8 77.6 68.5 81.8 82.2 70 74 58.2 82.2 62.4 68.5 51 59.8 65.3 59.5Z" fill="#ffc44d"/>
            <path d="M70 66L74.7 59.5M70 66L77.6 68.5M70 66L70 74M70 66L62.4 68.5M70 66L65.3 59.5" fill="none" stroke="#17243c" stroke-width="2"/>
            <path d="M16 110h108v32H16z M30 142v-10a15 15 0 0 1 30 0v10z M80 142v-10a15 15 0 0 1 30 0v10z" fill="#f3f6ff" fill-rule="evenodd"/>
            <path d="M16 114h108" fill="none" stroke="#00584f" stroke-width="2"/>
            <g class="flecks" fill="#f3f6ff">
              <circle cx="38" cy="62" r="2"/>
              <circle cx="96" cy="54" r="2"/>
              <circle cx="54" cy="96" r="2"/>
              <circle cx="104" cy="100" r="2"/>
              <circle cx="30" cy="110" r="2"/>
              <circle cx="112" cy="80" r="2"/>
            </g>
          </g>
          <rect x="4" y="156" width="132" height="10" rx="4" fill="#17243c"/>
        </svg>
      </div>
    </div>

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
    <h2>Hung in the studio</h2>
    <ul class="hung">
<?php foreach ($cards as $c): ?>
      <li><a href="<?= rawurlencode($c) ?>"><?= htmlspecialchars(basename($c)) ?></a></li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>
  </div>
</main>

<footer><div class="wrap">Snow Globe Studio, by the bridge. Cards are collected before the thaw.</div></footer>
</body>
</html>
