<?php
include_once('config.php');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $stock_status = mysqli_real_escape_string($coni, $_POST['stock_status']);

    if ($pid <= 0) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Invalid product ID'
        ]);
        exit;
    }

    $sql = "UPDATE products 
            SET quantity = '$quantity', stock_status = '$stock_status', updated_at = NOW()
            WHERE id = '$pid'";

    if ($coni->query($sql)) {
        echo json_encode([
            'status' => 'success', 
            'message' => 'Stock updated successfully',
            'redirect' => 'product-inventory.php'
        ]);
    } else {
        echo json_encode([
            'status' => 'error', 
            'message' => $coni->error
        ]);
    }
    exit;
}
?>
