<?php
if (isset($_GET['cors'])) {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Encoding, Content-Type');
    exit(0);
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0, s-maxage=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Connection: keep-alive');
header('Content-Type: text/plain');

// Baca data POST biar koneksi tidak hang
$input = fopen("php://input", "rb");
while (!feof($input)) {
    fread($input, 1024 * 1024);
}
fclose($input);
?>