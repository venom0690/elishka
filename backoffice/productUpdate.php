<?php
include 'config.php';
ob_start();
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_OFF);
mysqli_autocommit($coni, false);

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: products-list.php");
    exit;
}

function clean($coni, $value) {
    return mysqli_real_escape_string($coni, trim($value));
}

function getColorNameFromHex($hex) {
    $colors = array(
        "#000000" => "Black", "#FFFFFF" => "White", "#FF0000" => "Red",
        "#00FF00" => "Lime", "#0000FF" => "Blue", "#FFFF00" => "Yellow",
        "#FFA500" => "Orange", "#800080" => "Purple", "#FFC0CB" => "Pink",
        "#808080" => "Gray", "#A52A2A" => "Brown", "#008000" => "Green",
        "#00FFFF" => "Cyan", "#FFD700" => "Gold", "#F08080" => "Light Coral",
        "#B22222" => "Firebrick", "#FF1493" => "Deep Pink", "#708090" => "Slate Gray",
        "#ADD8E6" => "Light Blue", "#D2691E" => "Chocolate", "#FF4500" => "Orange Red",
        "#E6E6FA" => "Lavender", "#4682B4" => "Steel Blue"
    );
    $hex = strtoupper(trim($hex));
    if (substr($hex, 0, 1) != "#") $hex = "#" . $hex;
    if (isset($colors[$hex])) return $colors[$hex];

    $closest = "Custom Color";
    $min = 999999;
    list($r1, $g1, $b1) = sscanf($hex, "#%02x%02x%02x");
    foreach ($colors as $code => $name) {
        list($r2, $g2, $b2) = sscanf($code, "#%02x%02x%02x");
        $dist = sqrt(pow($r1 - $r2, 2) + pow($g1 - $g2, 2) + pow($b1 - $b2, 2));
        if ($dist < $min) {
            $min = $dist;
            $closest = $name;
        }
    }
    return $closest;
}

try {
    $id                 = clean($coni, $_POST['id']);
    $category_id        = clean($coni, $_POST['category_id']);
    $subcategory_id     = isset($_POST['subcategory_id']) && $_POST['subcategory_id'] !== '' ? clean($coni, $_POST['subcategory_id']) : 'NULL';
    $name               = clean($coni, $_POST['name']);
    $sku                = clean($coni, $_POST['sku']);
    $price              = clean($coni, $_POST['price']);
    $strike_price       = isset($_POST['strike_price']) && $_POST['strike_price'] !== '' ? clean($coni, $_POST['strike_price']) : 'NULL';
    $stock_status       = clean($coni, $_POST['stock_status']);
    $return_policy      = clean($coni, $_POST['return_policy']);
    $shipping_threshold = clean($coni, $_POST['shipping_threshold']);
    $shipping_charge    = clean($coni, $_POST['shipping_charge']);
    $description        = clean($coni, $_POST['description']);
    $usp                = clean($coni, $_POST['usp']);
    $specifications     = clean($coni, $_POST['specifications']);
    $remarks            = clean($coni, $_POST['remarks']);
    $material           = isset($_POST['material']) ? clean($coni, $_POST['material']) : '';
    $primary_image_name = isset($_POST['primary_image_name']) ? clean($coni, $_POST['primary_image_name']) : '';
    $updated_at         = date('Y-m-d H:i:s');
    $delete_old_images  = isset($_POST['delete_old_images']) ? (int)$_POST['delete_old_images'] : 0;
    $delete_colors      = isset($_POST['delete_colors']) ? trim($_POST['delete_colors']) : '';

    // === 1. Update main product ===
    $sql = "
        UPDATE products SET 
            category_id = '$category_id',
            subcategory_id = $subcategory_id,
            name = '$name',
            sku = '$sku',
            price = '$price',
            strike_price = $strike_price,
            material = '$material',
            stock_status = '$stock_status',
            return_policy = '$return_policy',
            shipping_threshold = '$shipping_threshold',
            shipping_charge = '$shipping_charge',
            description = '$description',
            usp = '$usp',
            specifications = '$specifications',
            remarks = '$remarks',
            updated_at = '$updated_at'
        WHERE id = '$id'
    ";
    mysqli_query($coni, $sql);

    // === 2. Refresh classifications ===
    mysqli_query($coni, "DELETE FROM product_classifications WHERE product_id='$id'");
    if (!empty($_POST['classifications'])) {
        foreach ($_POST['classifications'] as $class_id) {
            $class_id = clean($coni, $class_id);
            mysqli_query($coni, "INSERT INTO product_classifications (product_id, classification_id) VALUES ('$id', '$class_id')");
        }
    }

    // === 3. Handle main product images ===
    $allowed_ext = array('jpg', 'jpeg', 'png', 'webp');
    $upload_dir = "uploads/products/" . $category_id . "/";
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    if ($delete_old_images === 1) {
        $oldImgs = mysqli_query($coni, "SELECT image_path FROM product_images WHERE product_id='$id'");
        while ($old = mysqli_fetch_assoc($oldImgs)) {
            if (file_exists($old['image_path'])) @unlink($old['image_path']);
        }
        mysqli_query($coni, "DELETE FROM product_images WHERE product_id='$id'");
    }

    if (!empty($_FILES['product_images']['name'][0])) {
        foreach ($_FILES['product_images']['name'] as $i => $file_name) {
            $tmp  = $_FILES['product_images']['tmp_name'][$i];
            $ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_ext)) continue;

            $new_name = $sku . "_" . time() . "_" . ($i + 1) . "." . $ext;
            $target_path = $upload_dir . $new_name;

            if (move_uploaded_file($tmp, $target_path)) {
                mysqli_query($coni, "INSERT INTO product_images (product_id, image_path) VALUES ('$id', '$target_path')");
                if ($file_name == $primary_image_name) {
                    mysqli_query($coni, "UPDATE products SET image_path='$target_path' WHERE id='$id'");
                }
            }
        }
        if ($primary_image_name == '') {
            $first = mysqli_query($coni, "SELECT image_path FROM product_images WHERE product_id='$id' ORDER BY id ASC LIMIT 1");
            if ($first && $row = mysqli_fetch_assoc($first)) {
                mysqli_query($coni, "UPDATE products SET image_path='{$row['image_path']}' WHERE id='$id'");
            }
        }
    }

    // === 4. Delete color variants ===
    if (!empty($delete_colors)) {
        $deleteIds = array_filter(array_map('intval', explode(',', $delete_colors)));
        foreach ($deleteIds as $delId) {
            $imgs = mysqli_query($coni, "SELECT image_path FROM product_color_images WHERE color_id='$delId'");
            while ($img = mysqli_fetch_assoc($imgs)) {
                if (file_exists($img['image_path'])) @unlink($img['image_path']);
            }
            mysqli_query($coni, "DELETE FROM product_color_images WHERE color_id='$delId'");
            mysqli_query($coni, "DELETE FROM product_colors WHERE id='$delId'");
        }
    }

    // === 5. Update existing color variants ===
    if (!empty($_POST['color_id_existing'])) {
        foreach ($_POST['color_id_existing'] as $idx => $color_id) {
            $color_id = clean($coni, $color_id);
            $color_name = trim($_POST['color_name_existing'][$idx]);
            $color_hex = clean($coni, $_POST['color_hex_existing'][$idx]);
            if ($color_name == '') $color_name = getColorNameFromHex($color_hex);
            $is_active = isset($_POST['color_active_existing'][$idx]) ? (int)$_POST['color_active_existing'][$idx] : 1;
            mysqli_query($coni, "UPDATE product_colors SET color_name='$color_name', color_hex='$color_hex', is_active='$is_active' WHERE id='$color_id' AND product_id='$id'");
        }
    }

    // === 6. Add new color variants & images ===
    foreach ($_FILES as $field => $fileGroup) {
        if (strpos($field, 'color_images_new_') === 0 && !empty($fileGroup['name'][0])) {
            $idx = str_replace('color_images_new_', '', $field);
            $color_hex = clean($coni, $_POST['color_hex_new'][$idx]);
            $color_name = trim($_POST['color_name_new'][$idx]);
            if ($color_name == '') $color_name = getColorNameFromHex($color_hex);

            mysqli_query($coni, "INSERT INTO product_colors (product_id, color_name, color_hex, is_active) VALUES ('$id', '$color_name', '$color_hex', 1)");
            $color_id = mysqli_insert_id($coni);

            $upload_dir = "uploads/product_colors/" . $color_id . "/";
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

            $primarySelected = isset($_POST['primary_' . $field]) ? $_POST['primary_' . $field] : '';

            foreach ($fileGroup['name'] as $i => $file_name) {
                $tmp = $fileGroup['tmp_name'][$i];
                $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed_ext)) continue;
                $new_name = uniqid('color_', true) . '.' . $ext;
                $target = $upload_dir . $new_name;

                if (move_uploaded_file($tmp, $target)) {
                    $is_primary = 0;
                    if ($primarySelected != '' && $file_name == $primarySelected) $is_primary = 1;
                    elseif ($primarySelected == '' && $i == 0) $is_primary = 1;

                    mysqli_query($coni, "INSERT INTO product_color_images (color_id, image_path, is_primary) VALUES ('$color_id', '$target', '$is_primary')");
                    if ($is_primary) {
                        mysqli_query($coni, "UPDATE product_colors SET image_path='$target' WHERE id='$color_id'");
                    }
                }
            }
        }
    }

    mysqli_commit($coni);
    header("Location: edit_product.php?id=" . $id . "&success=1");
    exit;

} catch (Exception $e) {
    mysqli_rollback($coni);
    $msg = urlencode("Error: " . $e->getMessage());
    header("Location: edit_product.php?id=" . $id . "&error=" . $msg);
    exit;
}
?>
