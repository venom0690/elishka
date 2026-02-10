<?php
$page = "catalog";
$fun = "add";
include_once('head_nav.php');
include_once('config.php');

// Fetch categories
$categoryQuery     = "SELECT id, name FROM categories ORDER BY name ASC";
$categoryResult    = mysqli_query($coni, $categoryQuery);

// Fetch subcategories
$subcategoryQuery  = "SELECT id, category_id, name FROM subcategories ORDER BY name ASC";
$subcategoryResult = mysqli_query($coni, $subcategoryQuery);

// Fetch classifications
$classificationsQuery   = "SELECT id, type, value FROM classifications ORDER BY type, value";
$classificationsResult  = mysqli_query($coni, $classificationsQuery);

$classifications = [];
while ($row = mysqli_fetch_assoc($classificationsResult)) {
    $classifications[$row['type']][] = $row;
}
?>

<div class="layout-page">

    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <?php if (isset($_GET['msg'])): ?>
                <div class="alert <?= ($_GET['msg'] == 'success') ? 'alert-success' : 'alert-danger' ?>" role="alert">
                    <?= ($_GET['msg'] == 'success') ? '✅ Product added successfully!' : '❌ Failed to add product. Please try again.' ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-xl">
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bx bx-plus-circle me-2"></i>Add New Product</h5>
                            <small class="text-muted">Elleishka Bags & Clutches</small>
                        </div>

                        <div class="card-body">
                            <form action="add_product.php" method="POST" id="productForm" enctype="multipart/form-data">

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="text-primary form-label" for="category"><i class="bx bx-category me-1"></i>Category</label>
                                        <select id="category" name="category_id" class="form-select" required>
                                            <option value="">-- Select Category --</option>
                                            <?php while ($row = mysqli_fetch_assoc($categoryResult)): ?>
                                                <option value="<?= htmlspecialchars($row['id']) ?>">
                                                    <?= htmlspecialchars($row['name']) ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="text-primary form-label" for="subcategories"><i class="bx bx-list-ul me-1"></i>Subcategories</label>
                                        <select id="subcategories" name="subcategories[]" class="form-select" multiple>
                                            <?php mysqli_data_seek($subcategoryResult, 0); ?>
                                            <?php while ($row = mysqli_fetch_assoc($subcategoryResult)): ?>
                                                <option value="<?= $row['id'] ?>" data-category="<?= $row['category_id'] ?>">
                                                    <?= htmlspecialchars($row['name']) ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                        <small class="text-muted">Hold Ctrl (Cmd) to select multiple</small>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label text-primary" for="product-name"><i class="bx bx-tag me-1"></i>Product Name</label>
                                        <input type="text" id="product-name" name="name" class="form-control" placeholder="Enter product name" required />
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-primary" for="product-sku"><i class="bx bx-barcode me-1"></i>SKU</label>
                                        <input type="text" id="product-sku" name="sku" class="form-control" placeholder="SKU12345" required />
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label text-primary" for="product-price"><i class="bx bx-money me-1"></i>Actual Price (₹)</label>
                                        <input type="number" id="product-price" name="price" class="form-control" placeholder="1500" min="1" step="0.01" required />
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label text-primary" for="product-strike-price"><i class="bx bx-money me-1"></i>Strike Price (₹)</label>
                                        <input type="number" id="product-strike-price" name="strike_price" class="form-control" placeholder="e.g., 2300" min="1" step="0.01" />
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-primary" for="stock-status"><i class="bx bx-store-alt me-1"></i>Stock Status</label>
                                        <select id="stock-status" name="stock_status" class="form-select" required>
                                            <option value="">Select Status</option>
                                            <option value="in-stock">In Stock</option>
                                            <option value="out-of-stock">Out of Stock</option>
                                            <option value="pre-order">Pre-order</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label text-primary" for="return-policy"><i class="bx bx-refresh me-1"></i>Return & Exchange Policy</label>
                                        <select id="return-policy" name="return_policy" class="form-select" required>
                                            <option value="">Select Policy</option>
                                            <option value="no-returns">No Returns / Exchange</option>
                                            <option value="7-days">7 Days Return / Exchange</option>
                                            <option value="15-days">15 Days Return / Exchange</option>
                                            <option value="custom">Custom Policy</option>
                                        </select>
                                    </div>
                                </div>
								
								<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label text-primary" for="shipping-threshold">
            <i class="bx bx-up-arrow-alt me-1"></i> Free Shipping Threshold (₹)
        </label>
        <input type="number" id="shipping-threshold" name="shipping_threshold" class="form-control" 
               placeholder="e.g., 1000" min="0" step="0.01" required />
        <small class="text-primary text-muted">Orders below this amount qualify for free shipping.</small>
    </div>

    <div class="col-md-6">
        <label class="form-label text-primary" for="shipping-charge">
            <i class="bx bx-truck me-1"></i> Shipping Charge (₹)
        </label>
        <input type="number" id="shipping-charge" name="shipping_charge" class="form-control" 
               placeholder="e.g., 150" min="0" step="0.01" required />
        <small class="text-primary text-muted">Applied if order value is below threshold.</small>
    </div>
</div>


                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-primary" for="product-usp"><i class="bx bx-star me-1"></i>Product USP</label>
                                        <textarea id="product-usp" name="usp" class="form-control" placeholder="Unique selling point" required></textarea>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label text-primary" for="product-description"><i class="bx bx-detail me-1"></i>Product Description</label>
                                        <textarea id="product-description" name="description" class="form-control" placeholder="Detailed product description" required></textarea>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-primary" for="product-specifications"><i class="bx bx-list-ul me-1"></i>Specifications</label>
                                        <textarea id="product-specifications" name="specifications" class="form-control" placeholder="Material, Size, Color, etc." required></textarea>
                                    </div>

                                    <div class="col-md-6">
                                        <label class=" text-primary form-label" for="remarks"><i class="bx bx-note me-1"></i>Remarks (Optional)</label>
                                        <textarea id="remarks" name="remarks" class="form-control" placeholder="Internal notes for admin"></textarea>
                                    </div>
                                </div>
								
                                <h6 class="text-primary mt-4">Product Classifications</h6>
                                <div class="row g-3 mb-3">
                                    <?php foreach ($classifications as $type => $items): ?>
                                        <div class="col-md-12">
                                            <label class="form-label"><strong><?= ucfirst($type) ?></strong></label><br>
                                            <?php foreach ($items as $item): ?>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox" name="classifications[]" value="<?= $item['id'] ?>" id="class_<?= $item['id'] ?>" />
                                                    <label class="form-check-label" for="class_<?= $item['id'] ?>"><?= htmlspecialchars($item['value']) ?></label>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <!-- ✅ Product Images (allow 6 uploads) -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <label class="form-label text-primary" for="product-images">
                                            <i class="bx bx-image me-1"></i> Upload Product Images (Max 6)
                                        </label>
                                        <input type="file" id="product-images" name="product_images[]" class="form-control" accept="image/*" multiple required />
                                        <small class="text-primary text-muted">You can upload up to 6 images. Hold Ctrl (Cmd) to select multiple files.</small>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bx bx-check-circle me-1"></i> Add Product
                                </button>

                            </form>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
	
<?php include_once('footer.php'); ?>
