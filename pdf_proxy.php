<?php
// pdf_proxy.php

// 1. Define your preferred root path
 $root_path = "/data/data/com.termux/files/home/storage_all";

// Start session (if you need it for other parts of your app)
session_start();

// 2. Get the file parameter
 $file = $_GET['file'] ?? '';

// 3. Security Check: Prevent Directory Traversal
// We check the raw input for '..' to ensure no one escapes the root_path folder.
// Since root_path contains symlinks, we allow those links to be followed, 
// but we strictly forbid moving up directories via the URL.
if (strpos($file, '..') !== false || empty($file)) {
    http_response_code(403);
    exit('❌ Access denied: Invalid file path.');
}

// 4. Construct full path
// We combine root_path with the user input.
 $full_path = $root_path . '/' . $file;

// 5. Resolve real path (follows symlinks)
 $real_path = realpath($full_path);

// 6. Verification
// Check if the file exists and is actually a file (not a directory).
if ($real_path === false || !is_file($real_path)) {
    http_response_code(404);
    exit('❌ File not found.');
}

// Optional: Double check that the resolved file is accessible/readable
if (!is_readable($real_path)) {
    http_response_code(403);
    exit('❌ Permission denied.');
}

// 7. Output the PDF
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($real_path) . '"');
header('Content-Length: ' . filesize($real_path));

// Clear output buffer to prevent corruption
if (ob_get_level()) {
    ob_end_clean();
}

readfile($real_path);
exit;
?>