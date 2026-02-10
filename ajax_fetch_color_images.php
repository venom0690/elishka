<?php
header('Content-Type: application/json');
include_once('config.php');

// Validate inputs
if (!isset($_GET['product_id']) || !is_numeric($_GET['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing or invalid product_id']);
    exit;
}

$product_id = (int) $_GET['product_id'];
$color_hex  = isset($_GET['color_hex']) ? trim($_GET['color_hex']) : '';
$color_name = isset($_GET['color_name']) ? trim($_GET['color_name']) : '';

if (empty($color_hex) && empty($color_name)) {
    echo json_encode(['success' => false, 'message' => 'Missing color identifier']);
    exit;
}

// Normalize hex
if ($color_hex !== '') {
    $color_hex = strtolower(str_replace(';', '', $color_hex));
    if (strpos($color_hex, '#') !== 0) {
        $color_hex = '#' . $color_hex;
    }
}

// Step 1: Find color ID
$color_sql = "";
if (!empty($color_hex)) {
    $color_sql = "SELECT id, color_name, image_path FROM product_colors 
                  WHERE product_id = $product_id 
                    AND LOWER(TRIM(REPLACE(color_hex, ';',''))) = '" . mysqli_real_escape_string($coni, ltrim($color_hex, '#')) . "' 
                    OR LOWER(TRIM(color_hex)) = '" . mysqli_real_escape_string($coni, $color_hex) . "' 
                  LIMIT 1";
} else {
    $color_sql = "SELECT id, color_name, image_path FROM product_colors 
                  WHERE product_id = $product_id 
                    AND color_name = '" . mysqli_real_escape_string($coni, $color_name) . "' 
                  LIMIT 1";
}

$color_res = mysqli_query($coni, $color_sql);
if (!$color_res || mysqli_num_rows($color_res) === 0) {
    echo json_encode([
        'success' => false,
        'message' => "No matching color found for this product (color_hex: $color_hex, color_name: $color_name)"
    ]);
    exit;
}

$color = mysqli_fetch_assoc($color_res);
$color_id = (int) $color['id'];
$color_name = $color['color_name'];

// Step 2: Fetch images for this color
$img_sql = "SELECT image_path FROM product_color_images WHERE color_id = $color_id";
$img_res = mysqli_query($coni, $img_sql);

$images = [];
if ($img_res && mysqli_num_rows($img_res) > 0) {
    while ($row = mysqli_fetch_assoc($img_res)) {
        $images[] = $row['image_path'];
    }
}

// Step 3: Fallback (use main color image if no gallery images)
if (empty($images) && !empty($color['image_path'])) {
    $images[] = $color['image_path'];
}

if (empty($images)) {
    echo json_encode([
        'success' => false,
        'message' => "No images available for this color variant ($color_name)"
    ]);
    exit;
}

// Step 4: Return success
echo json_encode([
    'success' => true,
    'message' => "Images found for $color_name",
    'images'  => $images
]);
exit;
?>
