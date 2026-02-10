<?php
// backoffice/uajax_get_subcategories.php
header('Content-Type: text/html; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Safe include config
$configPath = __DIR__ . '/config.php';
if (!file_exists($configPath)) {
    echo "<option value=''>[ERROR] config.php not found</option>";
    exit;
}
include_once($configPath);

$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;

if ($category_id <= 0) {
    echo "<option value=''>-- All Subcategories --</option>";
    exit;
}

$q = "SELECT id, name FROM subcategories WHERE category_id = $category_id ORDER BY name ASC";
$res = mysqli_query($coni, $q);

if (!$res) {
    echo "<option value=''>[SQL ERROR] " . htmlspecialchars(mysqli_error($coni)) . "</option>";
    exit;
}

if (mysqli_num_rows($res) == 0) {
    echo "<option value=''>-- No Subcategories Found --</option>";
    exit;
}

echo "<option value=''>-- All Subcategories --</option>";
while ($row = mysqli_fetch_assoc($res)) {
    $id = intval($row['id']);
    $name = htmlspecialchars($row['name']);
    echo "<option value='{$id}'>{$name}</option>";
}
