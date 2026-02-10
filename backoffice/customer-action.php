<?php
session_start();
include_once('config.php');

if (!isset($_GET['id']) || !isset($_GET['action'])) {
    die("Invalid request.");
}

$id = (int) $_GET['id'];
$action = $_GET['action'];

$new_status = null;
$msg = "";

if ($action === 'block') {
    $new_status = 'blocked';
    $msg = "Customer blocked.";
} elseif ($action === 'delete') {
    $new_status = 'deleted';
    $msg = "Customer deleted.";
} elseif ($action === 'activate') {
    $new_status = 'active';
    $msg = "Customer activated.";
} else {
    die("Unknown action.");
}

$sql = "UPDATE users SET status=? WHERE id=?";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "si", $new_status, $id);
mysqli_stmt_execute($stmt);

$_SESSION['flash'] = $msg;
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
