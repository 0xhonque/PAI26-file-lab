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
<style>
body{font-family:Georgia,serif;background:#26221e;color:#efe8dc;margin:0}
header{background:#1a1714;padding:1.3rem 1.6rem;border-bottom:1px solid #3d362e}
h1{margin:0;font-size:1.4rem;font-weight:normal;letter-spacing:.06em;color:#e6c79a}
header .sub{color:#9a8f7e;font-size:.85rem}
main{max-width:720px;margin:1.6rem auto;padding:0 1rem}
.story{color:#c9bfae;max-width:560px}
figure{margin:1.4rem 0;background:#332d26;border:1px solid #443c32;padding:.8rem}
img{display:block;width:100%;height:auto}
figcaption{padding:.6rem .2rem 0;color:#d8cdba;font-size:.92rem}
figcaption a{color:#e6c79a;font-size:.85rem;margin-left:.6rem}
footer{max-width:720px;margin:1rem auto 2rem;padding:0 1rem;color:#8a7f6e;font-size:.85rem}
</style>
</head>
<body>
<header>
<h1>The December Album</h1>
<span class="sub">kept by the town archive</span>
</header>
<main>
<p class="story">Last year's Christmas market included a gingerbread house that everyone
still talks about, but nobody recalls which stall made it.
The archive keeps the original photographs, and the archivist's notes travel
inside the scans rather than in the captions.
Click a photo to open the original file.</p>
<?php foreach ($photos as $ph): ?>
<figure>
<a href="photos/<?= $ph['file'] ?>"><img src="photos/<?= $ph['file'] ?>" alt="<?= htmlspecialchars($ph['caption']) ?>"></a>
<figcaption><?= htmlspecialchars($ph['caption']) ?>
<a href="photos/<?= $ph['file'] ?>">original</a></figcaption>
</figure>
<?php endforeach; ?>
</main>
<footer>Scanned from the album of the town archive. Handle with clean mittens.</footer>
</body>
</html>
