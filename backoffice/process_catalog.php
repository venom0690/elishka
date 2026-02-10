<?php
include_once('config.php');

if (!$coni) {
    die("Connection failed: " . mysqli_connect_error());
}

$type = $_POST['type'];
$show_in_nav = isset($_POST['show_in_nav']) ? (int)$_POST['show_in_nav'] : 0;

if ($type == 'category') {
    $name        = mysqli_real_escape_string($coni, $_POST['name']);
    $description = mysqli_real_escape_string($coni, $_POST['description']);
    
    // Handle Image Upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "uploads/categories/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName    = time() . "_" . basename($_FILES['image']['name']);
        $destPath    = $uploadDir . $fileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $image = $destPath; // store full relative path
        }
    }

    $sql = "INSERT INTO categories (name, description, image_path, show_in_nav) 
            VALUES ('$name', '$description', " . ($image ? "'$image'" : "NULL") . ", $show_in_nav)";
}

elseif ($type == 'subcategory') {
    $name        = mysqli_real_escape_string($coni, $_POST['name']);
    $category_id = intval($_POST['category_id']);

    $sql = "INSERT INTO subcategories (category_id, name, show_in_nav) 
            VALUES ($category_id, '$name', $show_in_nav)";
}

elseif ($type == 'classification') {
    $type_field = mysqli_real_escape_string($coni, $_POST['classification_type']);
    $value      = mysqli_real_escape_string($coni, $_POST['classification_value']);

    $sql = "INSERT INTO classifications (type, value, show_in_nav) 
            VALUES ('$type_field', '$value', $show_in_nav)";
}

else {
    header("Location: product-categories.php?msg=error");
    exit();
}

if (mysqli_query($coni, $sql)) {
    header("Location: product-categories.php?msg=success");
} else {
    header("Location: product-categories.php?msg=error");
}

mysqli_close($coni);
?>
