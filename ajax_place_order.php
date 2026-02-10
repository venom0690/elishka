<?php
ob_clean();
error_reporting(0);
session_start();
include_once('config.php');
header('Content-Type: application/json');

// === Ensure cart exists ===
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit;
}

// === Collect billing details ===
$f_name    = isset($_POST['f_name']) ? trim($_POST['f_name']) : '';
$l_name    = isset($_POST['l_name']) ? trim($_POST['l_name']) : '';
$email     = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone     = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$street1   = isset($_POST['street1']) ? trim($_POST['street1']) : '';
$city      = isset($_POST['city']) ? trim($_POST['city']) : '';
$postcode  = isset($_POST['postcode']) ? trim($_POST['postcode']) : '';
$ordernote = isset($_POST['ordernote']) ? trim($_POST['ordernote']) : '';

$ship_different  = isset($_POST['ship_different']);
$ship_street1    = isset($_POST['ship_street1']) ? trim($_POST['ship_street1']) : '';
$ship_city       = isset($_POST['ship_city']) ? trim($_POST['ship_city']) : '';
$ship_postcode   = isset($_POST['ship_postcode']) ? trim($_POST['ship_postcode']) : '';

$payment_method  = isset($_POST['paymentmethod']) ? $_POST['paymentmethod'] : 'cod';
$txn_id   = isset($_POST['txn_id']) ? trim($_POST['txn_id']) : '';
$txn_date = isset($_POST['txn_date']) ? trim($_POST['txn_date']) : '';
$txn_time = isset($_POST['txn_time']) ? trim($_POST['txn_time']) : '';

// === Validate required fields ===
if ($f_name==='' || $l_name==='' || $email==='' || $phone==='' || $street1==='' || $city==='' || $postcode==='') {
    echo json_encode(['success'=>false, 'message'=>'Missing billing details']);
    exit;
}

// === Determine / Create User ===
$user_id = null;
$plain_password = null;

$check_user = mysqli_query($coni, "SELECT id FROM users WHERE email='" . mysqli_real_escape_string($coni, $email) . "' LIMIT 1");
if ($check_user && mysqli_num_rows($check_user) > 0) {
    $existing = mysqli_fetch_assoc($check_user);
    $user_id = $existing['id'];
    $_SESSION['user_id'] = $user_id;
} else {
    $plain_password = 'EL@' . date('mdy_Hi');
    $enc_pass = md5($plain_password);
    $sql = "INSERT INTO users 
        (first_name,last_name,email,phone,password,address,city,postcode,is_guest,status,created_at)
        VALUES (?,?,?,?,?,?,?,?,0,'active',NOW())";
    $stmt = mysqli_prepare($coni, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssssss", 
            $f_name, $l_name, $email, $phone, $enc_pass, $street1, $city, $postcode
        );
        mysqli_stmt_execute($stmt);
        $user_id = mysqli_insert_id($coni);
        $_SESSION['user_id'] = $user_id;
    }
}

// === Calculate totals ===
$subtotal = 0;
$shipping_total = 0;
foreach ($_SESSION['cart'] as $pid => $citem) {
    $subtotal += $citem['price'] * $citem['qty'];
    $shipping_total += $citem['shipping'] * $citem['qty'];
}
$total = $subtotal + $shipping_total;
$tracking_id = 'TRK' . mt_rand(100000,999999);

// === Billing & Shipping ===
$billing_name     = $f_name . ' ' . $l_name;
$shipping_address  = $ship_different ? $ship_street1 : $street1;
$shipping_city     = $ship_different ? $ship_city : $city;
$shipping_postcode = $ship_different ? $ship_postcode : $postcode;

// === Insert Order ===
$sql = "INSERT INTO orders 
(user_id, tracking_id, subtotal, shipping, total, ordernote,
 billing_name, billing_email, billing_phone, billing_address, billing_city, billing_postcode,
 shipping_address, shipping_city, shipping_postcode, status, created_at)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?, 'pending', NOW())";
$stmt = mysqli_prepare($coni, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "isddsssssssssss",
        $user_id, $tracking_id, $subtotal, $shipping_total,
        $total, $ordernote, $billing_name, $email, $phone, $street1, $city, $postcode,
        $shipping_address, $shipping_city, $shipping_postcode
    );
    mysqli_stmt_execute($stmt);
}
$order_id = mysqli_insert_id($coni);

// === Ensure order_items has color columns ===
$cols = [];
$res = mysqli_query($coni, "SHOW COLUMNS FROM order_items");
if ($res) {
    while ($c = mysqli_fetch_assoc($res)) $cols[] = $c['Field'];
}
if (!in_array('color_name', $cols)) mysqli_query($coni, "ALTER TABLE order_items ADD COLUMN color_name VARCHAR(255) NULL AFTER product_name");
if (!in_array('color_hex', $cols))  mysqli_query($coni, "ALTER TABLE order_items ADD COLUMN color_hex VARCHAR(20) NULL AFTER color_name");

// === Insert Order Items with color ===
foreach ($_SESSION['cart'] as $pid => $citem) {
    $line_total = $citem['price'] * $citem['qty'];
    $color_name = isset($citem['color_name']) ? trim($citem['color_name']) : null;
    $color_hex  = isset($citem['color_hex']) ? trim($citem['color_hex']) : null;

    $sql = "INSERT INTO order_items 
            (order_id, product_id, product_name, color_name, color_hex, price, qty, line_total)
            VALUES (?,?,?,?,?,?,?,?)";
    $stmt = mysqli_prepare($coni, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "iisssdid",
            $order_id, $citem['id'], $citem['name'], $color_name, $color_hex,
            $citem['price'], $citem['qty'], $line_total
        );
        mysqli_stmt_execute($stmt);
    }
}

// === Payment Handling ===
$payment_status = ($payment_method == 'cod') ? 'pending' : 'under-process';
$amount_paid    = 0.00;
$transaction_id = ($txn_id != '') ? $txn_id : strtoupper($payment_method) . mt_rand(10000000,99999999);
$payment_mode   = ($payment_method == 'upi') ? 'UPI QR' : (($payment_method == 'debit') ? 'Bank Transfer' : 'COD');

$has_extra_fields = mysqli_query($coni, "SHOW COLUMNS FROM payments LIKE 'txn_date'");
if ($has_extra_fields && mysqli_num_rows($has_extra_fields) > 0) {
    $sql = "INSERT INTO payments 
    (order_id, payment_method, payment_mode, payment_status, amount, transaction_id, txn_date, txn_time, created_at)
    VALUES (?,?,?,?,?,?,?, ?, NOW())";
    $stmt = mysqli_prepare($coni, $sql);
    mysqli_stmt_bind_param($stmt, "isssdsss",
        $order_id, $payment_method, $payment_mode, $payment_status, $amount_paid,
        $transaction_id, $txn_date, $txn_time
    );
} else {
    $sql = "INSERT INTO payments 
    (order_id, payment_method, payment_mode, payment_status, amount, transaction_id, created_at)
    VALUES (?,?,?,?,?,?, NOW())";
    $stmt = mysqli_prepare($coni, $sql);
    mysqli_stmt_bind_param($stmt, "isssds",
        $order_id, $payment_method, $payment_mode, $payment_status, $amount_paid, $transaction_id
    );
}
mysqli_stmt_execute($stmt);

// === Clear cart ===
unset($_SESSION['cart']);

// === Clean JSON response ===
echo json_encode([
    'success' => true,
    'tracking' => $tracking_id,
    'payment_status' => $payment_status,
    'transaction_id' => $transaction_id,
    'payment_method' => $payment_method,
    'payment_mode' => $payment_mode,
    'user_email' => $email,
    'user_password' => $plain_password
]);
exit;
?>
