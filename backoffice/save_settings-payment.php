<?php
include_once('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_gateway = mysqli_real_escape_string($coni, $_POST['payment_gateway']);
    $api_key         = mysqli_real_escape_string($coni, $_POST['api_key']);
    $api_secret      = mysqli_real_escape_string($coni, $_POST['api_secret']);
    $mode            = mysqli_real_escape_string($coni, $_POST['mode']);
    $status          = mysqli_real_escape_string($coni, $_POST['status']);
    $updated_at      = date('Y-m-d H:i:s');

    // Check if settings already exist
    $check = mysqli_query($coni, "SELECT id FROM payment_settings ORDER BY updated_at DESC LIMIT 1");

    if ($check && mysqli_num_rows($check) > 0) {
        // Update existing
        $row = mysqli_fetch_assoc($check);
        $id  = $row['id'];
        $query = "UPDATE payment_settings SET 
                    payment_gateway='$payment_gateway',
                    api_key='$api_key',
                    api_secret='$api_secret',
                    mode='$mode',
                    status='$status',
                    updated_at='$updated_at'
                  WHERE id=$id";
    } else {
        // Insert new
        $query = "INSERT INTO payment_settings 
                    (payment_gateway, api_key, api_secret, mode, status, updated_at) 
                  VALUES 
                    ('$payment_gateway', '$api_key', '$api_secret', '$mode', '$status', '$updated_at')";
    }

    if (mysqli_query($coni, $query)) {
        header("Location: settings-payment.php?msg=success");
    } else {
        header("Location: settings-payment.php?msg=fail");
    }
}
