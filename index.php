<?php
session_start();

// Set storage options
$locations = [
    'internal' => '/storage/emulated/0/',
    'sdcard'   => '/storage/6998-15E0/',
];

// If dropdown changed
if (isset($_GET['target']) && isset($locations[$_GET['target']])) {
    $_SESSION['root_path'] = $locations[$_GET['target']];
    // Avoid infinite redirect by not redirecting back to self repeatedly
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// Default root path if not already set
if (!isset($_SESSION['root_path'])) {
    $_SESSION['root_path'] = $locations['internal'];
}

// Inject root path before loading TFM
$_REQUEST['root_path'] = $_SESSION['root_path'];

// Mark selected option
$selected_internal = ($_SESSION['root_path'] === $locations['internal']) ? 'selected' : '';
$selected_sdcard   = ($_SESSION['root_path'] === $locations['sdcard']) ? 'selected' : '';

// Dropdown for switching
echo <<<HTML
<form method="get">
  <label for="target"><strong>Select Storage:</strong></label>
  <select name="target" id="target" onchange="this.form.submit()">
    <option value="internal" $selected_internal>📱 Internal</option>
    <option value="sdcard" $selected_sdcard>💾 SD Card</option>
  </select>
</form>
<hr>
HTML;

// Load TinyFileManager
include 'tinyfilemanager.php';
?>