<?php
// ==========================
// Librespeed garbage.php FINAL
// ==========================

// Matikan cache & buffering
// @ini_set('zlib.output_compression', 'Off');
// @ini_set('output_buffering', 'Off');
// @ini_set('output_handler', '');

// header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
// header("Pragma: no-cache");
// header("Expires: 0");

// header("Content-Type: application/octet-stream");

// // Ukuran dummy data (20 MB)
// $size = 20 * 1024 * 1024; // 20 MB
// header("Content-Length: $size");

// // Output dummy data (angka nol)
// for ($i = 0; $i < $size; $i++) {
//     echo "0";
//     // Flush buffer agar streaming realtime
//     if ($i % 4096 == 0) {
//         flush();
//     }
// }

// exit;


// @ini_set('zlib.output_compression', 'Off');
// header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
// header("Pragma: no-cache");
// header("Content-Type: application/octet-stream");

// $size = 50 * 1024 * 1024; // 50 MB
// header("Content-Length: $size");

// $chunk = str_repeat("0", 1048576); // 1 MB chunk
// $chunks = $size / 1048576;

// for ($i = 0; $i < $chunks; $i++) {
//     echo $chunk;
//     flush();
// }

// Matikan cache & buffering
@ini_set('zlib.output_compression', 'Off');
@ini_set('output_buffering', 'Off');
@ini_set('output_handler', '');

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

header("Content-Type: application/octet-stream");

// Ukuran dummy data (20 MB)
$size = 20 * 1024 * 1024; // 20 MB
header("Content-Length: $size");

// Output dummy data (angka nol)
for ($i = 0; $i < $size; $i++) {
    echo "0";
    // Flush buffer agar streaming realtime
    if ($i % 4096 == 0) {
        flush();
    }
}

exit;


?>