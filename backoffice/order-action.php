<?php
session_start();
include_once('config.php');

if (!isset($_GET['id']) || !isset($_GET['action'])) {
    die("Invalid request.");
}

$order_id = (int) $_GET['id'];
$action   = $_GET['action'];

// Fetch current order + payment
$sql = "SELECT o.id, o.status, p.id AS payment_id, p.payment_method, p.payment_status 
        FROM orders o
        LEFT JOIN payments p ON o.id = p.order_id
        WHERE o.id = ?";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if (!$res || mysqli_num_rows($res) == 0) {
    die("Order not found.");
}
$order = mysqli_fetch_assoc($res);

// Decide new statuses
$new_status = $order['status'];
$new_payment_status = $order['payment_status'];

if ($action === 'complete') {
    $new_status = 'completed';
    if ($order['payment_method'] !== 'cod') {
        $new_payment_status = 'paid';
    }
} elseif ($action === 'cancel') {
    $new_status = 'cancelled';
    $new_payment_status = 'failed';
} elseif ($action === 'ship') {
    $new_status = 'shipped';
} else {
    die("Unknown action.");
}

// Update orders
$sql = "UPDATE orders SET status=? WHERE id=?";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);
mysqli_stmt_execute($stmt);

// Update payments if exists
if ($order['payment_id']) {
    $sql = "UPDATE payments SET payment_status=? WHERE id=?";
    $stmt = mysqli_prepare($coni, $sql);
    mysqli_stmt_bind_param($stmt, "si", $new_payment_status, $order['payment_id']);
    mysqli_stmt_execute($stmt);
}

// Log action
$admin_id = isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : null;
$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'System';

$sql = "INSERT INTO order_logs (order_id, admin_id, admin_name, action, note) VALUES (?,?,?,?,?)";
$stmt = mysqli_prepare($coni, $sql);
$note = "Order status changed to {$new_status}";
mysqli_stmt_bind_param($stmt, "iisss", $order_id, $admin_id, $admin_name, $action, $note);
mysqli_stmt_execute($stmt);

// Redirect back
$_SESSION['flash'] = "Order #{$order_id} updated to {$new_status}.";
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
