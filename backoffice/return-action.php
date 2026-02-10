<?php
session_start();
include_once('config.php');

if (!isset($_GET['id']) || !isset($_GET['action'])) {
    die("Invalid request.");
}

$return_id = (int) $_GET['id'];
$action    = $_GET['action'];

// Fetch return
$sql = "SELECT * FROM returns WHERE id=?";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "i", $return_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if (!$res || mysqli_num_rows($res) == 0) {
    die("Return not found.");
}
$return = mysqli_fetch_assoc($res);

// Decide status
$new_status = $return['status'];
if ($action === 'approve') {
    $new_status = 'in_process';
} elseif ($action === 'reject') {
    $new_status = 'rejected';
} elseif ($action === 'complete') {
    $new_status = 'completed';
} else {
    die("Unknown action.");
}

// Update
$sql = "UPDATE returns SET status=? WHERE id=?";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "si", $new_status, $return_id);
mysqli_stmt_execute($stmt);

// Log action
$admin_id = isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : null;
$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'System';

$note = "Return status changed to {$new_status}";

$sql = "INSERT INTO return_logs (return_id, admin_id, admin_name, action, note) VALUES (?,?,?,?,?)";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "iisss", $return_id, $admin_id, $admin_name, $action, $note);
mysqli_stmt_execute($stmt);

// Redirect
$_SESSION['flash'] = "Return #R{$return_id} updated to {$new_status}.";
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
