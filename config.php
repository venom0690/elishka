<?php
// ===============================
// Config File - Elleishka BackOffice (Fixed)
// ===============================

// Detect environment (localhost vs production)
$is_localhost = in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])
    || strpos($_SERVER['HTTP_HOST'], 'localhost') !== false;

// Define paths and DB settings
if ($is_localhost) {
    // Local Development
    $base_url  = 'http://localhost/elleishka.in/backoffice';             
    $base_path = $_SERVER['DOCUMENT_ROOT'] . '/elleishka.in/backoffice';

  $db_host = "localhost";
$db_user = "root";
$db_pass = "root";
$db_name = "elleprod"; // adjust if different
} else {
    // ✅ Production (LIVE)
    $base_url  = 'https://www.elleishka.in/backoffice';  // ✅ Removed /UAT
    $base_path = $_SERVER['DOCUMENT_ROOT'] . '/backoffice';

    $db_host = 'localhost';
    $db_name = 'elleishka';
    $db_user = 'elleishka_admin';
    $db_pass = 'StrongPassword!@#'; // replace with actual production password
}

// Auto-generate canonical URL if not explicitly set
if (!isset($canonical_url)) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $host     = $_SERVER['HTTP_HOST'];
    $uri      = $_SERVER['REQUEST_URI'];
    $canonical_url = $protocol . $host . strtok($uri, '?');
}

// Database driver
$db_driver = 'mysql';

// Establish DB connection
//$coni = mysqli_connect( $db_host,$db_name,$db_pass,$db_user);
$coni = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$coni) {
    die('Database connection failed: ' . mysqli_connect_error());
}

// Set timezone
date_default_timezone_set("Asia/Kolkata");
?>