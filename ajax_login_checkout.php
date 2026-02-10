<?php
session_start();
include_once('config.php');
header('Content-Type: application/json');

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';


if ($email === '' || $password === '') {
    echo json_encode(['success' => false, 'message' => 'Email and password required']);
    exit;
}

// Fetch user from users table 
$sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if ($res && mysqli_num_rows($res) > 0) {
    $user = mysqli_fetch_assoc($res);

    // Compare MD5 hashes
    if (md5($password) === $user['password']) {
        // Save user session
        $_SESSION['user_id'] = $user['id'];

        // Return billing details
        $data = [
            'f_name'   => isset($user['first_name']) ? $user['first_name'] : '',
            'l_name'   => isset($user['last_name']) ? $user['last_name'] : '',
            'email'    => isset($user['email']) ? $user['email'] : '',
            'phone'    => isset($user['phone']) ? $user['phone'] : '',
            'street1'  => isset($user['address']) ? $user['address'] : '',
            'city'     => isset($user['city']) ? $user['city'] : '',
            'postcode' => isset($user['postcode']) ? $user['postcode'] : ''
        ];

        echo json_encode(['success' => true, 'data' => $data]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid password']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}
