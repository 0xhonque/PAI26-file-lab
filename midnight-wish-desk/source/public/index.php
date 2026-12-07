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
<link rel="preload" href="assets/fonts/eczar-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/town.css">
<link rel="stylesheet" href="assets/venue.css">
<script defer src="assets/town.js"></script>
</head>
<body data-venue="midnight-wish-desk">
<header class="masthead">
  <div class="wrap">
    <div>
      <h1>The Midnight Wish Desk</h1>
      <p class="dated">Northgate, 31 December, after dusk</p>
    </div>
    <div class="scene" aria-hidden="true">
      <svg viewBox="0 0 260 150" role="presentation">
        <circle cx="130" cy="7" r="5" fill="none" stroke="#ffc44d" stroke-width="3"/>
        <path d="M130 12c-12 0-19 7-21 17l-1 10c-1 11-7 23-15 36l-5 9h84l-5-9c-8-13-14-25-15-36l-1-10c-2-10-9-17-21-17z"
              fill="#ffc44d"/>
        <path d="M98 76h64" stroke="#17243c" stroke-width="2"/>
        <g class="clapper">
          <path d="M130 76v14" stroke="#17243c" stroke-width="2"/>
          <circle cx="130" cy="96" r="6" fill="#17243c"/>
        </g>
        <path d="M46 104h146l22 22v20H46z" fill="#f3f6ff"/>
        <path d="M192 104l22 22h-22z" fill="#cdd8ee"/>
        <path d="M192 104v22h22" fill="none" stroke="#17243c" stroke-width="2"/>
        <g stroke="#8b9cba" stroke-width="2" stroke-linecap="round">
          <path d="M62 120h118M62 130h130M62 140h88"/>
        </g>
      </svg>
    </div>
    <div class="rule"></div>
  </div>
</header>

<div class="layout">
  <div class="wrap">
    <section class="panel desk">
      <h2>Leave a wish</h2>
      <p class="story">Write a wish for the new year. The desk keeps your letter and stamps
      a receipt with the place where it is kept.</p>
      <form method="post" enctype="multipart/form-data" data-form>
        <label for="wish">Wish letter</label>
        <input id="wish" type="file" name="wish" required>
        <button type="submit">Leave your wish</button>
        <p data-status role="status"></p>
      </form>
      <?php if ($msg): ?><p class="note" data-result="error"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
      <?php if ($receipt): ?>
        <div class="receipt" data-result="ok">RECEIPT. Your letter is kept at <code><?= htmlspecialchars($receipt) ?></code></div>
      <?php endif; ?>
    </section>

    <main class="alcove on-dark">
      <h2>The town crier</h2>
      <p class="story">For the midnight announcement, the crier reads aloud any page he is
      handed. He has already practiced his opening.</p>
      <p><a href="?cry=pages/opening.txt">What the crier reads at opening</a></p>
      <form method="get" data-form>
        <label for="cry">Page for the crier</label>
        <input id="cry" type="text" name="cry" placeholder="pages/opening.txt">
        <button type="submit">Hand it to the crier</button>
        <p data-status role="status"></p>
      </form>
      <?php if ($cry !== null): ?>
        <div class="read" data-result="read"><?php include $cry; ?></div>
      <?php endif; ?>
    </main>
  </div>
</div>

<footer><div class="wrap">Northgate. The desk is open until the bells finish.</div></footer>
</body>
</html>
