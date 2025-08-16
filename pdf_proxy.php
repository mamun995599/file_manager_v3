<?php
session_start();

$locations = [
    'internal' => '/storage/emulated/0/',
    'sdcard'   => '/storage/6998-15E0/',
];

$base_dir = $_SESSION['root_path'] ?? $locations['internal'];
$file = $_GET['file'] ?? '';
$full_path = realpath($base_dir . '/' . $file);

if ($full_path === false || strpos($full_path, realpath($base_dir)) !== 0 || !is_file($full_path)) {
    http_response_code(404);
    exit('❌ File not found or access denied.');
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($full_path) . '"');
header('Content-Length: ' . filesize($full_path));
readfile($full_path);
exit;