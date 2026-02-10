<?php
include 'config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: product-list.php?msg=error");
    exit;
}

$id = (int)$_GET['id'];

// Delete images
$res = mysqli_query($coni, "SELECT image_path FROM product_images WHERE product_id = $id");
while ($img = mysqli_fetch_assoc($res)) {
    if (file_exists($img['image_path'])) unlink($img['image_path']);
}

// Delete from DB
mysqli_query($coni, "DELETE FROM product_images WHERE product_id = $id");
mysqli_query($coni, "DELETE FROM product_classifications WHERE product_id = $id");
mysqli_query($coni, "DELETE FROM products WHERE id = $id");

header("Location: products-list.php?msg=deleted");
exit;
?>
