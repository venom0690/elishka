<?php
// =================================
// ajax_check_brochure.php
// =================================
error_reporting(0);
@ob_start();
include_once(__DIR__ . '/config.php');
header('Content-Type: application/json');

$default_path = 'assets/docs/Elleishka-Corporate-Brochure.pdf';
$path = $default_path;

// Optionally load from settings table if available
$q = mysqli_query($coni, "SELECT key_value FROM settings WHERE key_name='corporate_brochure_path' LIMIT 1");
if ($q && mysqli_num_rows($q) > 0) {
    $r = mysqli_fetch_assoc($q);
    $path = $r['key_value'];
}

// Resolve absolute path
$abs = __DIR__ . '/' . $path;
if (file_exists($abs)) {
    echo json_encode(array('status' => 'ok', 'path' => $path));
} else {
    echo json_encode(array('status' => 'missing', 'path' => $path));
}
exit;
?>
