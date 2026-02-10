<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Basic fields
    $category_id        = mysqli_real_escape_string($coni, $_POST['category_id']);
    $name               = mysqli_real_escape_string($coni, $_POST['name']);
    $sku                = mysqli_real_escape_string($coni, $_POST['sku']);
    $price              = mysqli_real_escape_string($coni, $_POST['price']);
    $strike_price       = mysqli_real_escape_string($coni, $_POST['strike_price']);
    $stock_status       = mysqli_real_escape_string($coni, $_POST['stock_status']);

    // Extra fields from table
    $description        = mysqli_real_escape_string($coni, $_POST['description']);
    $shipping_threshold = mysqli_real_escape_string($coni, $_POST['shipping_threshold']);
    $shipping_charge    = mysqli_real_escape_string($coni, $_POST['shipping_charge']);
    $return_policy      = mysqli_real_escape_string($coni, $_POST['return_policy']);
    $usp                = mysqli_real_escape_string($coni, $_POST['usp']);
    $specifications     = mysqli_real_escape_string($coni, $_POST['specifications']);
    $remarks            = mysqli_real_escape_string($coni, $_POST['remarks']);

    $created_at         = date('Y-m-d H:i:s');
    $updated_at         = date('Y-m-d H:i:s');

    // Insert product details (image_path is handled via product_images table, so NULL here)
    $sql = "INSERT INTO products 
            (category_id, name, description, price, strike_price, shipping_threshold, shipping_charge, sku, stock_status, return_policy, usp, specifications, remarks, image_path, created_at, updated_at)
            VALUES 
            ('$category_id', '$name', '$description', '$price', '$strike_price', '$shipping_threshold', '$shipping_charge', '$sku', '$stock_status', '$return_policy', '$usp', '$specifications', '$remarks', NULL, '$created_at', '$updated_at')";

    if (mysqli_query($coni, $sql)) {
        $product_id = mysqli_insert_id($coni);

        // ✅ Multiple images upload (unchanged logic)
        if (!empty($_FILES['product_images']['name'][0])) {
            $total_files = count($_FILES['product_images']['name']);

            if ($total_files < 3 || $total_files > 6) {
                $error = "Please upload at least 3 and at most 6 images.";
                header("Location: product-add.php?error=" . urlencode($error));
                exit();
            }

            for ($i = 0; $i < $total_files; $i++) {
                $file_name = $_FILES['product_images']['name'][$i];
                $file_tmp  = $_FILES['product_images']['tmp_name'][$i];
                $file_ext  = pathinfo($file_name, PATHINFO_EXTENSION);

                // New image filename: sku_1.jpg, sku_2.jpg, etc.
                $new_name = $sku . "_" . ($i + 1) . "." . $file_ext;

                // Upload directory structure: uploads/products/{category_id}/
                $upload_dir = "uploads/products/" . $category_id . "/";
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $target_path = $upload_dir . $new_name;

                if (move_uploaded_file($file_tmp, $target_path)) {
                    mysqli_query($coni, "INSERT INTO product_images (product_id, image_path) VALUES ('$product_id', '$target_path')");
                } else {
                    $error = "Failed to upload image: " . htmlspecialchars($file_name);
                    header("Location: product-add.php?msg=error");
                    exit();
                }
            }
        }

        // ✅ Success redirect
        header("Location: product-add.php?msg=success");
        exit();
    } else {
        $error = "Database error: " . mysqli_error($coni);
        header("Location: product-add.php?msg=error");
        exit();
    }
}
?>
