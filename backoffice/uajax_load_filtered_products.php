<?php
// backoffice/uajax_load_filtered_products.php
include_once('config.php');

header('Content-Type: text/html; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
$subcategory_id = isset($_POST['subcategory_id']) ? intval($_POST['subcategory_id']) : 0;
$classification_id = isset($_POST['classification_id']) ? intval($_POST['classification_id']) : 0;

// -----------------------------
// Diagnostic header (shows what was received)
// -----------------------------
echo "<!-- DEBUG: category_id=$category_id, subcategory_id=$subcategory_id, classification_id=$classification_id -->";

// Build query dynamically
$q = "SELECT p.id, p.name, p.image_path, p.category_id, p.show_on_home
      FROM products p
      WHERE 1=1";

if ($category_id > 0) {
    $q .= " AND p.category_id = $category_id";
}
if ($subcategory_id > 0) {
    // Include products that either match the subcategory OR have NULL subcategory
    $q .= " AND (p.subcategory_id = $subcategory_id OR p.subcategory_id IS NULL)";
}
if ($classification_id > 0) {
    $q .= " AND p.id IN (
        SELECT product_id FROM product_classifications
        WHERE classification_id = $classification_id
    )";
}

$q .= " ORDER BY p.id DESC";

// -----------------------------
// Execute + debug results
// -----------------------------
$res = mysqli_query($coni, $q);

if (!$res) {
    echo "<div class='alert alert-danger m-3'>
            SQL Error: " . htmlspecialchars(mysqli_error($coni)) . "<br>
            <small><b>Query:</b> $q</small>
          </div>";
    exit;
}

$rowCount = mysqli_num_rows($res);
if ($rowCount == 0) {
    echo "<div class='text-center text-muted py-5'>
            No products found.<br>
            <small><b>Query:</b> $q</small>
          </div>";
    exit;
}

echo "<!-- DEBUG: Found $rowCount products -->";

// -----------------------------
// Display product cards
// -----------------------------
while ($p = mysqli_fetch_assoc($res)) {
    $catId = intval($p['category_id']);
    $imgName = basename($p['image_path']);
    $imgDirAbs = __DIR__ . "/uploads/products/$catId/";
    $imgDirWeb = "uploads/products/$catId/";

    // Determine image path
    if (!empty($imgName) && file_exists($imgDirAbs . $imgName)) {
        $displayImg = $imgDirWeb . $imgName;
    } elseif (!empty($p['image_path']) && file_exists(__DIR__ . '/' . ltrim($p['image_path'], '/'))) {
        $displayImg = ltrim($p['image_path'], '/');
    } else {
        $displayImg = "../assets/img/default-product.jpg";
    }
    ?>
    <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 text-center border shadow-sm">
            <img src="<?php echo htmlspecialchars($displayImg); ?>"
                 alt="<?php echo htmlspecialchars($p['name']); ?>"
                 class="card-img-top" style="height:220px; object-fit:cover;">

            <div class="card-body">
                <h6 class="card-title mb-2"><?php echo htmlspecialchars($p['name']); ?></h6>

                <div class="form-check form-switch d-flex justify-content-center mb-2">
                    <input class="form-check-input show-on-home-toggle"
                           type="checkbox"
                           id="show_on_home_<?php echo $p['id']; ?>"
                           data-id="<?php echo $p['id']; ?>"
                           <?php echo ($p['show_on_home']) ? 'checked' : ''; ?>>
                    <label class="form-check-label ms-2 small" for="show_on_home_<?php echo $p['id']; ?>">
                        Show on Home
                    </label>
                </div>

                <a href="view_product.php?id=<?php echo $p['id']; ?>"
                   class="btn btn-outline-primary btn-sm">
                   <i class="bx bx-show me-1"></i> View
                </a>
            </div>
        </div>
    </div>
    <?php
}
?>
