<?php
// 1. DISABLE ERRORS & START SESSION
// Any text output (like warnings) corrupts the file binary.
error_reporting(0);
ini_set('display_errors', 0);
@session_start();

// 2. CONFIGURATION
 $root_path = "/data/data/com.termux/files/home/storage_all";
 $file = $_GET['file'] ?? '';

// 3. SECURITY CHECK (Prevent Directory Traversal)
if ($file === '' || strpos($file, '..') !== false) {
    http_response_code(403);
    exit('Access Denied: Invalid path.');
}

// 4. RESOLVE PATH
 $full_path = realpath($root_path . '/' . $file);

// 5. VERIFY FILE
if ($full_path === false || !is_file($full_path)) {
    http_response_code(404);
    exit('File Not Found.');
}

// 6. CLEAN BUFFER
// Removes any whitespace/corruption before the file data
while (ob_get_level() > 0) {
    ob_end_clean();
}

// 7. DETECT MIME TYPE (The crucial fix for JPGs/PDFs)
 $finfo = finfo_open(FILEINFO_MIME_TYPE);
 $mime = $finfo ? finfo_file($finfo, $full_path) : 'application/octet-stream';
if ($finfo) finfo_close($finfo);

// 8. SEND HEADERS
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($full_path));
header('Content-Disposition: inline; filename="' . basename($full_path) . '"');
header('Accept-Ranges: bytes');
header('Cache-Control: public, max-age=86400');

// 9. STREAM FILE
readfile($full_path);
exit;
?>