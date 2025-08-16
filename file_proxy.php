<?php
session_start();

// Define valid locations (same as index.php)
$locations = [
    'internal' => '/storage/emulated/0/',
    'sdcard'   => '/storage/6998-15E0/',
];

// Use selected path from session or default to internal
$base_dir = $_SESSION['root_path'] ?? $locations['internal'];

// Get requested file from URL
$file = $_GET['file'] ?? '';
$full_path = realpath($base_dir . '/' . $file);

// Secure file access check
if ($full_path === false || strpos($full_path, realpath($base_dir)) !== 0 || !is_file($full_path)) {
    http_response_code(404);
    exit('❌ File not found or access denied.');
}

// Detect MIME type
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $full_path);
finfo_close($finfo);

// File info
$size = filesize($full_path);
$start = 0;
$end = $size - 1;
$length = $size;

// Handle byte-range requests (e.g., for video seek)
if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'], $matches)) {
    $start = intval($matches[1]);
    if ($matches[2] !== '') {
        $end = intval($matches[2]);
    }
    $length = $end - $start + 1;
    header('HTTP/1.1 206 Partial Content');
    header("Content-Range: bytes $start-$end/$size");
} else {
    header('HTTP/1.1 200 OK');
}

header("Content-Type: $mime");
header("Content-Length: $length");
header('Accept-Ranges: bytes');
header('Content-Disposition: inline; filename="' . basename($full_path) . '"');

// Stream the file in chunks
$fp = fopen($full_path, 'rb');
fseek($fp, $start);
while (!feof($fp) && ftell($fp) <= $end) {
    echo fread($fp, 8192);
    flush();
}
fclose($fp);
exit;