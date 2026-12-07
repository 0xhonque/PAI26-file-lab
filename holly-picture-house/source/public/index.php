<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$page = $_GET['page'] ?? 'pages/coming-soon.txt';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>The Holly Picture House</title>
<style>
body{font-family:Georgia,serif;background:#23161a;color:#efe2d4;margin:0}
header{background:#160d10;padding:1.4rem 1.6rem;border-bottom:3px double #b3452f;text-align:center}
h1{margin:0;font-size:1.5rem;font-weight:normal;letter-spacing:.14em;color:#e8c987;text-transform:uppercase}
header .sub{color:#a88d75;font-size:.8rem;letter-spacing:.1em}
nav{text-align:center;padding:.7rem;background:#2d1d22}
nav a{color:#e8c987;margin:0 1.1rem;text-decoration:none;font-size:.9rem;letter-spacing:.05em}
main{max-width:600px;margin:1.8rem auto;padding:1.6rem 2rem;background:#2d2225;border:1px solid #473739;box-shadow:0 3px 10px rgba(0,0,0,.4);white-space:pre-wrap;line-height:1.6}
footer{max-width:600px;margin:0 auto 2rem;text-align:center;color:#8d7565;font-size:.8rem;letter-spacing:.08em}
</style>
</head>
<body>
<header>
<h1>The Holly Picture House</h1>
<span class="sub">ONE SCREEN, VELVET SEATS, COCOA AT INTERMISSION</span>
</header>
<nav>
<a href="?page=programme.php">Tonight</a>
<a href="?page=pages/prices.txt">Prices</a>
<a href="?page=pages/coming-soon.txt">Coming soon</a>
</nav>
<main>
<?php include $page; ?>
</main>
<footer>TONIGHT'S FINAL SCREENING CLOSES THE YEAR</footer>
</body>
</html>
