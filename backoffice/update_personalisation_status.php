<?php
include_once('config.php');
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$status = isset($_POST['status']) ? trim($_POST['status']) : '';

if ($id > 0 && in_array($status, array('Pending', 'Served'))) {
  $sql = "UPDATE personalisation_requests SET status = '" . mysqli_real_escape_string($coni, $status) . "' WHERE id = $id";
  if (mysqli_query($coni, $sql)) {
    echo "ok";
    exit;
  }
}
echo "error";
?>
