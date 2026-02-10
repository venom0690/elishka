<?php
session_start();
require_once('config.php'); // your DB connection file

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
    exit;
}

$action     = mysqli_real_escape_string($coni, $data['action']);
$product_id = isset($data['product_id']) ? intval($data['product_id']) : null;
$page       = mysqli_real_escape_string($coni, $data['page']);
$extra_info = mysqli_real_escape_string($coni, $data['extra_info']);

$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;
$session_id = session_id();

$query = "INSERT INTO tracking_events (user_id, session_id, product_id, action, page, extra_info)
          VALUES ('$user_id', '$session_id', '$product_id', '$action', '$page', '$extra_info')";

if (mysqli_query($coni, $query)) {
    echo json_encode(["status" => "ok"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => mysqli_error($coni)]);
}
