<?php
session_start();
include_once('config.php');

header('Content-Type: application/json');

if (!isset($_POST['coupon_code'])) {
    echo json_encode(['status' => 'error', 'message' => 'No coupon code provided.']);
    exit;
}

$code = mysqli_real_escape_string($coni, trim($_POST['coupon_code']));
$today = date('Y-m-d');

// Fetch coupon by code
$q = mysqli_query(
    $coni,
    "SELECT * FROM coupons 
     WHERE code='$code' 
       AND status='active' 
       AND expiry_date >= '$today' 
     LIMIT 1"
);

if ($q && mysqli_num_rows($q) > 0) {
    $coupon = mysqli_fetch_assoc($q);

    // Save coupon in session
    $_SESSION['applied_coupon'] = [
        'id'        => $coupon['id'],
        'code'      => $coupon['code'],
        'type'      => $coupon['type'],   // 'percentage' or 'flat'
        'discount'  => $coupon['value'],
        'min_order' => isset($coupon['min_order']) ? $coupon['min_order'] : 0,
        'expiry'    => $coupon['expiry_date']
    ];

    echo json_encode([
        'status'  => 'success',
        'message' => 'Coupon applied successfully!'
    ]);
} else {
    unset($_SESSION['applied_coupon']); // remove if invalid
    echo json_encode([
        'status'  => 'error',
        'message' => 'Invalid or expired coupon.'
    ]);
}
?>
