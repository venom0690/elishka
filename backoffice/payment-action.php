<?php
session_start();
include_once('config.php');

if (!isset($_GET['id']) || !isset($_GET['action'])) {
    die("Invalid request.");
}

$payment_id = (int) $_GET['id'];
$action     = $_GET['action'];

// Fetch payment
$sql = "SELECT p.*, o.id AS order_id, o.tracking_id, o.total 
        FROM payments p 
        JOIN orders o ON p.order_id = o.id 
        WHERE p.id = ?";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "i", $payment_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if (!$res || mysqli_num_rows($res) == 0) {
    die("Payment not found.");
}
$payment = mysqli_fetch_assoc($res);

// Defaults
$note = "";
if ($action === 'refund') {
    if ($payment['payment_status'] !== 'paid') {
        $_SESSION['flash'] = "Only paid transactions can be refunded.";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }

    $refunded_amount = $payment['amount'];
    $refunded_at     = date('Y-m-d H:i:s');
    $new_status      = 'failed'; // reflect refunded separately if you prefer enum update

    $sql = "UPDATE payments 
            SET payment_status=?, refunded_amount=?, refunded_at=? 
            WHERE id=?";
    $stmt = mysqli_prepare($coni, $sql);
    mysqli_stmt_bind_param($stmt, "sdsi", $new_status, $refunded_amount, $refunded_at, $payment_id);
    mysqli_stmt_execute($stmt);

    $note = "Payment refunded ₹{$refunded_amount}";
    $_SESSION['flash'] = "Payment #P{$payment_id} refunded successfully.";

} elseif ($action === 'mark_paid') {
    $sql = "UPDATE payments SET payment_status='paid' WHERE id=?";
    $stmt = mysqli_prepare($coni, $sql);
    mysqli_stmt_bind_param($stmt, "i", $payment_id);
    mysqli_stmt_execute($stmt);

    $note = "Payment marked as paid.";
    $_SESSION['flash'] = "Payment #P{$payment_id} marked as paid.";
} else {
    $_SESSION['flash'] = "Unknown action.";
}

// Log action
$admin_id = isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : null;
$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'System';

$sql = "INSERT INTO payment_logs (payment_id, admin_id, admin_name, action, note) VALUES (?,?,?,?,?)";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "iisss", $payment_id, $admin_id, $admin_name, $action, $note);
mysqli_stmt_execute($stmt);

// Redirect back
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
