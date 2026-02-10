<?php
include_once('config.php');
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
  $sql = "DELETE FROM corporate_requests WHERE id = $id";
  if (mysqli_query($coni, $sql)) {
    header("Location: corporate_requests.php?msg=deleted");
  } else {
    header("Location: corporate_requests.php?msg=error");
  }
  exit;
}
header("Location: corporate_requests.php?msg=error");
