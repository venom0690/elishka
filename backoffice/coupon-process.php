<?php
include_once('config.php');

if(!isset($_POST['action'])){
    echo "Invalid request"; 
    exit;
}

$action = $_POST['action'];

if($action=='fetch'){
    // Fetch a single coupon for editing
    $id = intval($_POST['id']);
    $res = mysqli_query($coni, "SELECT * FROM coupons WHERE id=$id");
    if($row = mysqli_fetch_assoc($res)){
        echo json_encode(['success'=>true,'coupon'=>$row]);
    } else {
        echo json_encode(['success'=>false]);
    }
    exit;
}

if($action=='save'){
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $code = mysqli_real_escape_string($coni, $_POST['code']);
    $type = mysqli_real_escape_string($coni, $_POST['type']);
    $discount = floatval($_POST['discount']);
    $min_order = isset($_POST['min_order']) ? floatval($_POST['min_order']) : 0;
    $expiry = !empty($_POST['expiry_date']) ? mysqli_real_escape_string($coni,$_POST['expiry_date']) : NULL;
    $reason = isset($_POST['reason']) ? mysqli_real_escape_string($coni,$_POST['reason']) : '';

    if($id>0){
        // Modify existing coupon
        $update = "UPDATE coupons SET code='$code', type='$type', discount=$discount, min_order=$min_order, expiry_date=".($expiry?"'$expiry'":"NULL").", updated_at=NOW() WHERE id=$id";
        if(mysqli_query($coni,$update)){
            if(!empty($reason)){
                mysqli_query($coni,"INSERT INTO coupon_logs (coupon_id, action, reason, created_at) VALUES ($id,'modify','$reason',NOW())");
            }
            echo "Coupon updated successfully";
        } else {
            echo "Error updating coupon: ".mysqli_error($coni);
        }
    } else {
        // Create new coupon
        $insert = "INSERT INTO coupons (code,type,discount,min_order,expiry_date,status,created_at) 
                   VALUES ('$code','$type',$discount,$min_order,".($expiry?"'$expiry'":"NULL").",'active',NOW())";
        if(mysqli_query($coni,$insert)){
            $newId = mysqli_insert_id($coni);
            if(!empty($reason)){
                mysqli_query($coni,"INSERT INTO coupon_logs (coupon_id, action, reason, created_at) VALUES ($newId,'create','$reason',NOW())");
            }
            echo "Coupon created successfully";
        } else {
            echo "Error creating coupon: ".mysqli_error($coni);
        }
    }
    exit;
}

if($action=='withdraw'){
    $id = intval($_POST['id']);
    $reason = isset($_POST['reason']) ? mysqli_real_escape_string($coni,$_POST['reason']) : '';

    // Set coupon status to inactive
    $update = "UPDATE coupons SET status='inactive', updated_at=NOW() WHERE id=$id";
    if(mysqli_query($coni,$update)){
        if(!empty($reason)){
            mysqli_query($coni,"INSERT INTO coupon_logs (coupon_id, action, reason, created_at) VALUES ($id,'withdraw','$reason',NOW())");
        }
        echo "Coupon withdrawn successfully";
    } else {
        echo "Error withdrawing coupon: ".mysqli_error($coni);
    }
    exit;
}
?>
