<?php
include 'config.php';
header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD']!=='POST'){
  echo json_encode(['success'=>false,'message'=>'Invalid request']);exit;
}

$product_id = (int)$_POST['product_id'];
$user = trim($_POST['user_name']);
$rating = (int)$_POST['rating'];
$text = trim($_POST['review_text']);

if(!$product_id || !$user || !$rating || !$text){
  echo json_encode(['success'=>false,'message'=>'All fields required']);exit;
}

$sql = "INSERT INTO product_reviews(product_id,user_name,rating,review_text,approved,created_at)
        VALUES($product_id,'$user',$rating,'$text',1,NOW())";
if(mysqli_query($coni,$sql)){
  echo json_encode(['success'=>true,'data'=>['user_name'=>$user,'rating'=>$rating,'review_text'=>$text]]);
}else{
  echo json_encode(['success'=>false,'message'=>'DB error: '.mysqli_error($coni)]);
}
?>
