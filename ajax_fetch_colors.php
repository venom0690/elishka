<?php
header('Content-Type: application/json');
include_once('config.php');

if (!isset($_GET['product_id']) || !is_numeric($_GET['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit;
}

$product_id = (int)$_GET['product_id'];
$sql = "SELECT color_name, color_hex, image_path 
        FROM product_colors 
        WHERE product_id = $product_id AND is_active = 1";
$res = mysqli_query($coni, $sql);

$colors = [];
if ($res && mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $colors[] = [
            'name' => $row['color_name'],
            'hex' => $row['color_hex'],
            'image' => $row['image_path']
        ];
    }
}

if (count($colors) > 0) {
    echo json_encode(['success' => true, 'data' => $colors]);
} else {
    echo json_encode(['success' => false, 'message' => 'No colors found']);
}
?>
