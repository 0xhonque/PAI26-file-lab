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
<link rel="preload" href="assets/fonts/eczar-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/town.css">
<link rel="stylesheet" href="assets/venue.css">
<script defer src="assets/town.js"></script>
</head>
<body data-venue="fir-and-fable-notice" data-route="<?= htmlspecialchars($p) ?>">
<header class="masthead">
  <div class="wrap">
    <div>
      <h1>Fir &amp; Fable Bookshop</h1>
      <p class="sub">corner of Pine Street, since 1987</p>
      <p class="dated">Northgate, 30 December, after dusk</p>
    </div>
    <nav aria-label="Shop pages">
      <ul>
        <li><a href="?p=home">Home</a></li>
        <li><a href="?p=hours">Opening hours</a></li>
        <li><a href="?p=print">Printable hours</a></li>
        <li><a href="?p=notes">Notices</a></li>
      </ul>
    </nav>
    <div class="rule"></div>
  </div>
</header>

<div class="wrap">
  <div class="board">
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
  <form method="post" enctype="multipart/form-data" data-form>
    <label for="note">Shop note</label>
    <input id="note" type="file" name="note" required>
    <button type="submit">Pin it up</button>
    <p data-status role="status"></p>
  </form>
  <?php if ($msg): ?><p class="note" data-result="error"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
  <?php if ($pinned): ?><p data-result="ok">Pinned to the noticeboard as notices/<?= htmlspecialchars($pinned) ?>.</p><?php endif; ?>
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
    <div class="strip">
      <div class="scene" aria-hidden="true">
        <svg viewBox="0 0 200 240" role="presentation">
          <rect x="26" y="14" width="148" height="208" fill="#17243c" stroke="#f3f6ff" stroke-width="6"/>
          <path d="M100 17v202M29 118h142" fill="none" stroke="#f3f6ff" stroke-width="6"/>
          <path d="M44 40v26M60 170v24" fill="none" stroke="#f3f6ff" stroke-width="2" opacity=".5" stroke-linecap="round"/>
          <path d="M20 232h160" fill="none" stroke="#f3f6ff" stroke-width="5" stroke-linecap="round"/>
          <g class="bookmark">
            <path d="M121 17h20v183l-10-10-10 10z" fill="#ffc44d"/>
            <path d="M131 139l1.93 5.35 5.68 .17-4.49 3.48 1.59 5.46-4.7-3.2-4.7 3.2 1.59-5.46-4.49-3.48 5.68-.17z" fill="#17243c"/>
          </g>
        </svg>
      </div>
    </div>
  </div>
</div>

<footer><div class="wrap">Fir &amp; Fable, Pine Street. Bring the books back before the thaw.</div></footer>
</body>
</html>
