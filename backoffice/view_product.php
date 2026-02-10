<?php
$page = "catalog";
$fun  = "homeProd";
include_once('head_nav.php');
include_once('config.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<div class='alert alert-danger m-4'>Invalid product ID.</div>";
    include_once('footer.php');
    exit;
}

// Build query (compatible with PHP 5.6)
$q = "
    SELECT p.*, 
           c.name AS category_name, 
           s.name AS subcategory_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN subcategories s ON p.subcategory_id = s.id
    WHERE p.id = $id
    LIMIT 1
";

$res = mysqli_query($coni, $q);
if (!$res || mysqli_num_rows($res) == 0) {
    echo "<div class='alert alert-warning m-4'>Product not found.</div>";
    include_once('footer.php');
    exit;
}

$product = mysqli_fetch_assoc($res);

// ----------------------
// Image resolution logic
// ----------------------
$catId = intval($product['category_id']);
$imgName = basename($product['image_path']);
$imgDirAbs = __DIR__ . "/uploads/products/" . $catId . "/";
$imgDirWeb = "uploads/products/" . $catId . "/";

if (!empty($imgName) && file_exists($imgDirAbs . $imgName)) {
    $displayImg = $imgDirWeb . $imgName;
} elseif (!empty($product['image_path']) && file_exists(__DIR__ . '/' . ltrim($product['image_path'], '/'))) {
    $displayImg = ltrim($product['image_path'], '/');
} else {
    $displayImg = "../assets/img/default-product.jpg";
}
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold mb-4"><i class="bx bx-show-alt me-2"></i> View Product Details</h4>

            <div class="card mb-4 shadow-sm">
                <div class="row g-0">
                    <div class="col-md-4 text-center p-4">
                        <img src="<?php echo htmlspecialchars($displayImg); ?>"
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             class="img-fluid rounded shadow-sm"
                             style="max-height:300px; object-fit:cover;">
                        <p class="mt-3 mb-0">
                            <?php if (!empty($product['show_on_home']) && $product['show_on_home'] == 1) { ?>
                                <span class="badge bg-success"><i class="bx bx-home"></i> Shown on Home</span>
                            <?php } else { ?>
                                <span class="badge bg-secondary"><i class="bx bx-hide"></i> Hidden from Home</span>
                            <?php } ?>
                        </p>
                    </div>

                    <div class="col-md-8">
                        <div class="card-body">

                            <h5 class="card-title mb-3"><?php echo htmlspecialchars($product['name']); ?></h5>

                            <dl class="row mb-0">
                                <dt class="col-sm-4">Category</dt>
                                <dd class="col-sm-8"><?php echo htmlspecialchars(!empty($product['category_name']) ? $product['category_name'] : '—'); ?></dd>

                                <dt class="col-sm-4">Subcategory</dt>
                                <dd class="col-sm-8"><?php echo htmlspecialchars(!empty($product['subcategory_name']) ? $product['subcategory_name'] : '—'); ?></dd>

                                <dt class="col-sm-4">Price</dt>
                                <dd class="col-sm-8">₹ <?php echo number_format($product['price'], 2); ?></dd>

                                <dt class="col-sm-4">SKU</dt>
                                <dd class="col-sm-8"><?php echo htmlspecialchars($product['sku']); ?></dd>

                                <dt class="col-sm-4">Stock</dt>
                                <dd class="col-sm-8">
                                    <?php echo intval($product['quantity']); ?> units
                                    (Status: <?php echo htmlspecialchars($product['stock_status']); ?>)
                                </dd>

                                <dt class="col-sm-4">Return Policy</dt>
                                <dd class="col-sm-8"><?php echo htmlspecialchars($product['return_policy']); ?></dd>

                                <dt class="col-sm-4">Material</dt>
                                <dd class="col-sm-8"><?php echo htmlspecialchars($product['material']); ?></dd>

                                <dt class="col-sm-4">Created On</dt>
                                <dd class="col-sm-8"><?php echo htmlspecialchars($product['created_at']); ?></dd>

                                <dt class="col-sm-4">Last Updated</dt>
                                <dd class="col-sm-8"><?php echo htmlspecialchars($product['updated_at']); ?></dd>
                            </dl>

                            <?php if (!empty($product['description'])) { ?>
                                <hr>
                                <h6>Description</h6>
                                <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                            <?php } ?>

                            <?php if (!empty($product['usp'])) { ?>
                                <hr>
                                <h6>USP</h6>
                                <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['usp'])); ?></p>
                            <?php } ?>

                            <?php if (!empty($product['specifications'])) { ?>
                                <hr>
                                <h6>Specifications</h6>
                                <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['specifications'])); ?></p>
                            <?php } ?>

                            <div class="mt-4">
                                <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-warning me-2">
                                    <i class="bx bx-edit"></i> Edit
                                </a>
                                <a href="products-onhome.php" class="btn btn-secondary">
                                    <i class="bx bx-arrow-back"></i> Back to List
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php include_once('footer.php'); ?>
</div>
