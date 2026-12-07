<?php
// The scrapbook shows the original bytes it kept, as text, so a reader can check them.
$card = basename($_GET['card'] ?? '');
if ($card === '' || !in_array("uploads/$card", glob('uploads/*'), true)) {
    http_response_code(404);
    exit('That card is not in the scrapbook.');
}
header('Content-Type: text/plain; charset=utf-8');
readfile("uploads/$card");
