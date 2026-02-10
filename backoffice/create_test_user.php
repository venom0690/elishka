<?php
include_once('config.php');

// Test credentials
$first = "John";
$last  = "Doe";
$email = "testuser@example.com";
$phone = "9876543210";
$address = "123 Test Street";
$city = "Mumbai";
$postcode = "400001";
$password_plain = "password123";

// Hash password using md5 (legacy)
$password_hash = md5($password_plain);

// Insert user into users table
$sql = "INSERT INTO users (first_name, last_name, email, phone, password, address, city, postcode, is_guest) 
        VALUES (?,?,?,?,?,?,?,?,0)";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "ssssssss", 
    $first, $last, $email, $phone, $password_hash, $address, $city, $postcode
);

if (mysqli_stmt_execute($stmt)) {
    echo "Test user created successfully!<br>";
    echo "Email: $email<br>";
    echo "Password: $password_plain<br>";
} else {
    echo "Error: " . mysqli_error($coni);
}
