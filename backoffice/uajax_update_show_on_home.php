<?php
include_once('config.php');

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$show_on_home = isset($_POST['show_on_home']) ? intval($_POST['show_on_home']) : 0;

if ($id <= 0) {
    http_response_code(400);
    exit('Invalid ID');
}

$q = "UPDATE products SET show_on_home = $show_on_home WHERE id = $id";
if (mysqli_query($coni, $q)) {
    echo 'OK';
} else {
    http_response_code(500);
    echo 'DB Error: ' . mysqli_error($coni);
}
