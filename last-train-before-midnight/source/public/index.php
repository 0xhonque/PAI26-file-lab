<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$page = $_GET['page'] ?? 'pages/current.txt';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Northgate Station</title>
<style>
body{font-family:'Helvetica Neue',Arial,sans-serif;background:#eef1f2;color:#22303a;margin:0}
header{background:#173a5c;color:#eef1f2;padding:1.1rem 1.6rem;display:flex;justify-content:space-between;align-items:baseline}
h1{margin:0;font-size:1.3rem;font-weight:600;letter-spacing:.12em}
.badge{font-size:.75rem;color:#f0d890;letter-spacing:.08em}
nav{background:#dfe6ea;padding:.6rem 1.6rem;border-bottom:3px solid #173a5c}
nav a{color:#173a5c;margin-right:1.2rem;text-decoration:none;font-weight:600;font-size:.9rem}
main{max-width:620px;margin:1.8rem auto;padding:1.6rem 2rem;background:#fff;border:1px solid #cfd9de;border-top:6px solid #b3402f;box-shadow:0 2px 5px rgba(20,40,60,.08);font-family:Georgia,serif;white-space:pre-wrap;line-height:1.55}
footer{max-width:620px;margin:0 auto 2rem;color:#7b8a93;font-size:.85rem}
</style>
</head>
<body>
<header><h1>NORTHGATE STATION</h1><span class="badge">MIND THE SNOW</span></header>
<nav>
<a href="?page=pages/current.txt">Evening services</a>
<a href="?page=pages/fares.txt">Fares</a>
<a href="?page=pages/coffee.txt">Station coffee</a>
</nav>
<main>
<?php include $page; ?>
</main>
<footer>Northgate Station. Cold platform, warm soup.</footer>
</body>
</html>
