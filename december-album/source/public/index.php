<?php
$photos = [
    ['file' => 'market-square.png', 'caption' => 'The market square, last December'],
    ['file' => 'gingerbread-house.png', 'caption' => 'The famous gingerbread house. Stall unknown.'],
    ['file' => 'lantern-walk.png', 'caption' => 'The lantern walk, closing night'],
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>The December Album</title>
<link rel="preload" href="assets/fonts/eczar-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/town.css">
<link rel="stylesheet" href="assets/venue.css">
<script defer src="assets/town.js"></script>
</head>
<body data-venue="december-album">
<header class="masthead">
  <div class="wrap">
    <div>
      <h1>The December Album</h1>
      <p class="dated">Kept by the town archive. Northgate, last December.</p>
    </div>
    <div class="rule"></div>
  </div>
</header>

<main class="layout">
  <div class="wrap">
    <p class="lede">Last year's Christmas market included a gingerbread house that everyone
still talks about, but nobody recalls which stall made it.
The archive keeps the original photographs, and the archivist's notes travel
inside the scans rather than in the captions.
Click a photo to open the original file.</p>

    <div class="plates">
<?php foreach ($photos as $ph): ?>
      <figure<?= basename($ph['file'], '.png') === 'gingerbread-house' ? ' class="mid scene"' : '' ?>>
        <a href="photos/<?= $ph['file'] ?>"><img src="photos/<?= $ph['file'] ?>" alt="<?= htmlspecialchars($ph['caption']) ?>" width="480" height="320"></a>
        <figcaption><?= htmlspecialchars($ph['caption']) ?>
        <a href="photos/<?= $ph['file'] ?>">original</a></figcaption>
      </figure>
<?php endforeach; ?>
    </div>
  </div>
</main>

<footer><div class="wrap">Scanned from the album of the town archive. Handle with clean mittens.</div></footer>
</body>
</html>
