<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0, s-maxage=0');
header('Pragma: no-cache');

echo json_encode([
  'ip' => $_SERVER['REMOTE_ADDR']
]);
