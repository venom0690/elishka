<?php
include_once('config.php');

if (!isset($_GET['id'])) {
    header('Location: product-categories.php');
    exit();
}

$id = (int)$_GET['id'];
mysqli_query($coni, "DELETE FROM subcategories WHERE id = $id");  // Adjust table name accordingly
header('Location: product-categories.php');
exit;

?>

