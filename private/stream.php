<?php
declare(strict_types=1);

require __DIR__ . '/_layout.php';
require_login();
session_write_close();

$name = (string)($_GET['f'] ?? '');
if (!preg_match('/^[A-Za-z0-9._-]+\.mp4$/', $name) || strpos($name, '..') !== false) {
    http_response_code(404);
    exit;
}

$path = __DIR__ . '/videos/' . $name;
if (!is_file($path)) {
    http_response_code(404);
    exit;
}

@set_time_limit(0);
$size = filesize($path);
$start = 0;
$end = $size - 1;

header('Content-Type: video/mp4');
header('Accept-Ranges: bytes');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private');

if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
    if ($m[1] !== '') {
        $start = (int)$m[1];
        if ($m[2] !== '') {
            $end = min((int)$m[2], $end);
        }
    } elseif ($m[2] !== '') {
        $start = max(0, $size - (int)$m[2]);
    }
    if ($start > $end || $start >= $size) {
        http_response_code(416);
        header("Content-Range: bytes */$size");
        exit;
    }
    http_response_code(206);
    header("Content-Range: bytes $start-$end/$size");
}

header('Content-Length: ' . ($end - $start + 1));

$fp = fopen($path, 'rb');
fseek($fp, $start);
$left = $end - $start + 1;
while ($left > 0 && !feof($fp)) {
    $chunk = fread($fp, min(65536, $left));
    if ($chunk === false) {
        break;
    }
    echo $chunk;
    $left -= strlen($chunk);
    flush();
}
fclose($fp);