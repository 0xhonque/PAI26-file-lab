<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$page = $_GET['page'] ?? 'pages/welcome.txt';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Northgate Noticeboard</title>
<style>
body{font-family:Georgia,serif;background:#f2efe6;color:#2d2a24;margin:0}
header{background:#234531;color:#f2efe6;padding:1.1rem 1.6rem}
h1{margin:0;font-size:1.35rem;font-weight:normal;letter-spacing:.04em}
nav{padding:.7rem 1.6rem;border-bottom:1px solid #d9d2c0;background:#faf8f1}
nav a{color:#8f2d2d;margin-right:1.1rem;text-decoration:none}
main{max-width:620px;margin:1.8rem auto;padding:1.8rem 2rem;background:#fffdf6;border:1px solid #e2dbc8;box-shadow:0 2px 5px rgba(0,0,0,.05);white-space:pre-wrap;line-height:1.55}
footer{max-width:620px;margin:0 auto 2rem;color:#8d8571;font-size:.85rem}
</style>
</head>
<body>
<header><h1>Northgate Noticeboard</h1></header>
<nav>
<a href="?page=pages/welcome.txt">Welcome</a>
<a href="?page=pages/notice-dec18.txt">Celebration notice</a>
<a href="?page=pages/staff-memo.txt">Staff memo</a>
</nav>
<main>
<?php include $page; ?>
</main>
<footer>Northgate town square. Paper notices preferred since 1962.</footer>
</body>
</html>
