<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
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
<style>
body{font-family:Georgia,serif;background:#101625;color:#e8e4d8;margin:0}
header{background:#0a0e1a;border-bottom:2px solid #c9a227;padding:1.2rem 1.6rem}
h1{margin:0;font-size:1.4rem;font-weight:normal;color:#c9a227;letter-spacing:.09em}
main{max-width:640px;margin:1.8rem auto;padding:0 1rem}
section{background:#1a2133;border:1px solid #2c3550;border-radius:6px;padding:1.4rem 1.6rem;margin-bottom:1.2rem}
h2{margin:0 0 .6rem;font-size:1rem;font-weight:normal;text-transform:uppercase;letter-spacing:.1em;color:#c9a227}
.story{color:#b9b2a0}
form{display:flex;gap:.6rem;align-items:center;flex-wrap:wrap}
input[type=submit]{background:#c9a227;color:#14182a;border:0;border-radius:4px;padding:.45rem 1rem;cursor:pointer}
input[name=cry]{flex:1;min-width:220px;background:#101625;border:1px solid #2c3550;color:#e8e4d8;border-radius:4px;padding:.4rem .6rem}
a{color:#d9b44a}
.note{color:#d98b6a}
code{background:#0f1524;padding:.1rem .3rem;border-radius:3px;word-break:break-all}
.receipt{border:1px dashed #c9a227;padding:.8rem 1rem;margin-top:.8rem}
.read{background:#141a2b;border:1px solid #2c3550;padding:1rem;margin-top:.8rem;white-space:pre-wrap}
</style>
</head>
<body>
<header><h1>The Midnight Wish Desk</h1></header>
<main>
<section>
<h2>Leave a wish</h2>
<p class="story">Write a wish for the new year. The desk keeps your letter and stamps
a receipt with the place where it is kept.</p>
<form method="post" enctype="multipart/form-data">
<input type="file" name="wish" required>
<input type="submit" value="Leave your wish">
</form>
<?php if ($msg): ?><p class="note"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
<?php if ($receipt): ?>
<div class="receipt">RECEIPT. Your letter is kept at<br><code><?= htmlspecialchars($receipt) ?></code></div>
<?php endif; ?>
</section>
<section>
<h2>The town crier</h2>
<p class="story">For the midnight announcement, the crier reads aloud any page he is
handed. He has already practiced his opening.</p>
<p><a href="?cry=pages/opening.txt">What the crier reads at opening</a></p>
<form method="get">
<input type="text" name="cry" placeholder="page for the crier">
<input type="submit" value="Hand it to the crier">
</form>
<?php if ($cry !== null): ?>
<div class="read"><?php include $cry; ?></div>
<?php endif; ?>
</section>
</main>
</body>
</html>
