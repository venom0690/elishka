<?php
$page = "catalog";
$fun = "edit";
include_once('head_nav.php');
include_once('config.php');

// Validate product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<div class='alert alert-danger'>Invalid product ID.</div>");
}
$product_id = (int)$_GET['id'];

// Fetch categories
$categoryResult = mysqli_query($coni, "SELECT id, name FROM categories ORDER BY name ASC");

// Fetch subcategories
$subcategoryResult = mysqli_query($coni, "SELECT id, category_id, name FROM subcategories ORDER BY name ASC");
$subcategoriesByCategory = [];
while ($row = mysqli_fetch_assoc($subcategoryResult)) {
    $subcategoriesByCategory[$row['category_id']][] = $row;
}

// Fetch classifications
$classificationsResult = mysqli_query($coni, "SELECT id, type, value FROM classifications ORDER BY type, value");
$classifications = [];
while ($row = mysqli_fetch_assoc($classificationsResult)) {
    $classifications[$row['type']][] = $row;
}

// Fetch product
$productQuery = "SELECT * FROM products WHERE id = $product_id";
$product = mysqli_fetch_assoc(mysqli_query($coni, $productQuery));
if (!$product) die("<div class='alert alert-danger'>Product not found.</div>");

// Fetch assigned classifications
$assignedClasses = [];
$res = mysqli_query($coni, "SELECT classification_id FROM product_classifications WHERE product_id = $product_id");
while ($r = mysqli_fetch_assoc($res)) $assignedClasses[] = $r['classification_id'];
?>

<div class="layout-page">
<?php include_once('nav_search.php'); ?>
<div class="content-wrapper">
<div class="container-xxl flex-grow-1 container-p-y">

<!-- ✅ SUCCESS/ERROR ALERT -->
<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        ✅ Product updated successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        ❌ <?= htmlspecialchars($_GET['error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<h4 class="fw-bold py-3 mb-4"><i class="bx bx-edit me-2"></i>Edit Product</h4>

<div class="card shadow-sm">
<div class="card-body">

<form id="productForm" enctype="multipart/form-data" method="post" action="productUpdate.php">
<input type="hidden" name="id" value="<?= $product_id ?>">
<input type="hidden" name="delete_old_images" id="delete_old_images" value="0">
<input type="hidden" name="primary_image_name" id="primary_image_name" value="">
<input type="hidden" name="delete_colors" id="delete_colors" value="">

<!-- Category & Subcategory -->
<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label text-primary">Category</label>
        <select id="category" name="category_id" class="form-select" required>
            <option value="">-- Select Category --</option>
            <?php mysqli_data_seek($categoryResult, 0);
            while ($cat = mysqli_fetch_assoc($categoryResult)): ?>
                <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-6" id="subcategory-wrapper" style="display:none;">
        <label class="form-label text-primary">Subcategory (Optional)</label>
        <select id="subcategory" name="subcategory_id" class="form-select">
            <option value="">-- Select Subcategory --</option>
        </select>
    </div>
</div>

<!-- Product Info -->
<div class="row mb-3">
    <div class="col-md-4">
        <label class="form-label text-primary">Product Name</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label text-primary">SKU</label>
        <input type="text" name="sku" class="form-control" value="<?= htmlspecialchars($product['sku']) ?>" required>
    </div>
    <div class="col-md-2">
        <label class="form-label text-primary">Price (₹)</label>
        <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" step="0.01" required>
    </div>
    <div class="col-md-2">
        <label class="form-label text-primary">Strike Price (₹)</label>
        <input type="number" name="strike_price" class="form-control" value="<?= $product['strike_price'] ?>" step="0.01">
    </div>
</div>

<!-- Material -->
<div class="row mb-3">
    <div class="col-md-12">
        <label class="form-label text-primary">Material</label>
        <input type="text" name="material" class="form-control" value="<?= htmlspecialchars($product['material']) ?>" placeholder="Enter product material (e.g., Cotton, Steel, Plastic)" required>
    </div>
</div>

<!-- Shipping -->
<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label text-primary">Free Shipping Threshold (₹)</label>
        <input type="number" name="shipping_threshold" class="form-control" step="0.01" value="<?= $product['shipping_threshold'] ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label text-primary">Shipping Charge (₹)</label>
        <input type="number" name="shipping_charge" class="form-control" step="0.01" value="<?= $product['shipping_charge'] ?>" required>
    </div>
</div>

<!-- Descriptions -->
<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label text-primary">Product USP</label>
        <textarea name="usp" class="form-control" rows="2"><?= htmlspecialchars($product['usp']) ?></textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label text-primary">Description</label>
        <textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($product['description']) ?></textarea>
    </div>
</div>

<!-- Specifications & Remarks -->
<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label text-primary">Specifications</label>
        <textarea name="specifications" class="form-control" rows="2"><?= htmlspecialchars($product['specifications']) ?></textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label text-primary">Remarks</label>
        <textarea name="remarks" class="form-control" rows="2"><?= htmlspecialchars($product['remarks']) ?></textarea>
    </div>
</div>

<!-- Stock & Return -->
<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label text-primary">Stock Status</label>
        <select name="stock_status" class="form-select" required>
            <?php foreach (['in-stock', 'out-of-stock', 'pre-order'] as $status): ?>
                <option value="<?= $status ?>" <?= $product['stock_status'] == $status ? 'selected' : '' ?>>
                    <?= ucfirst(str_replace('-', ' ', $status)) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label text-primary">Return Policy</label>
        <select name="return_policy" class="form-select" required>
            <?php foreach (['no-returns', '7-days', '15-days', 'custom'] as $policy): ?>
                <option value="<?= $policy ?>" <?= $product['return_policy'] == $policy ? 'selected' : '' ?>>
                    <?= ucfirst(str_replace('-', ' ', $policy)) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<!-- Classifications -->
<h6 class="text-primary mt-4">Product Classifications</h6>
<div class="row g-3 mb-3">
    <?php foreach ($classifications as $type => $items): ?>
        <div class="col-md-12">
            <label class="form-label"><strong><?= ucfirst($type) ?></strong></label><br>
            <?php foreach ($items as $item): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="classifications[]" value="<?= $item['id'] ?>"
                        <?= in_array($item['id'], $assignedClasses) ? 'checked' : '' ?>>
                    <label class="form-check-label"><?= htmlspecialchars($item['value']) ?></label>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</div>

<!-- Images -->
<div class="mb-3">
    <label class="form-label text-primary">Upload New Images (Optional)</label>
    <input type="file" name="product_images[]" id="product_images" accept=".jpg,.jpeg,.png,.webp" multiple>
    <div id="image-section" class="mt-3"></div>
    <div id="existing-images" class="mt-3">
        <strong>Existing Images:</strong><br>
        <?php
        $imgRes = mysqli_query($coni, "SELECT image_path FROM product_images WHERE product_id = $product_id");
        while ($img = mysqli_fetch_assoc($imgRes)) {
            echo "<img src='{$img['image_path']}' width='100' class='m-1 border rounded'>";
        }
        ?>
    </div>
</div>

<!-- === COLOR VARIANTS SECTION === -->
<h6 class="text-primary mt-4">Color Variants</h6>
<p class="text-muted">Manage, add, or delete product color variants.</p>
<div id="color-variants-wrapper">
    <?php
    $colorsRes = mysqli_query($coni, "SELECT * FROM product_colors WHERE product_id = $product_id");
    $colorIndex = 0;
    while ($color = mysqli_fetch_assoc($colorsRes)) {
        $imagesRes = mysqli_query($coni, "SELECT * FROM product_color_images WHERE color_id = {$color['id']}");
?>
<div class="color-variant border rounded p-3 mb-3">
    <input type="hidden" name="color_id_existing[]" value="<?= $color['id'] ?>">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="text-secondary mb-0">🎨 <?= htmlspecialchars($color['color_name']) ?></h6>
        <button type="button" class="btn btn-sm btn-outline-danger delete-color-variant" data-color-id="<?= $color['id'] ?>">🗑 Delete Variant</button>
    </div>
    <div class="row mb-2">
        <div class="col-md-4">
            <label class="form-label">Color Name</label>
            <input type="text" name="color_name_existing[]" value="<?= htmlspecialchars($color['color_name']) ?>" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Color Hex</label>
            <input type="color" name="color_hex_existing[]" value="<?= htmlspecialchars($color['color_hex'] ?: '#cccccc') ?>" class="form-control form-control-color">
        </div>
        <div class="col-md-4">
            <label class="form-label">Active</label>
            <select name="color_active_existing[]" class="form-select">
                <option value="1" <?= $color['is_active'] ? 'selected' : '' ?>>Yes</option>
                <option value="0" <?= !$color['is_active'] ? 'selected' : '' ?>>No</option>
            </select>
        </div>
    </div>

    <label class="form-label">Upload New Images (optional)</label>
    <input type="file" name="color_images_existing_<?= $colorIndex ?>[]" accept=".jpg,.jpeg,.png,.webp" multiple class="form-control color-upload" data-preview="preview-existing-<?= $colorIndex ?>">
    <div id="preview-existing-<?= $colorIndex ?>" class="preview mt-3 d-flex flex-wrap">
        <?php while ($img = mysqli_fetch_assoc($imagesRes)): ?>
            <div class="preview-item text-center m-2">
                <img src="<?= $img['image_path'] ?>" width="100" class="thumb border rounded mb-1">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="primary_existing_<?= $color['id'] ?>" value="<?= $img['image_path'] ?>" <?= $img['is_primary'] ? 'checked' : '' ?>>
                    <label class="form-check-label small">Primary</label>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<?php $colorIndex++; } ?>
</div>

<button type="button" id="add-new-color-variant" class="btn btn-sm btn-secondary mt-3">+ Add New Color Variant</button>

<hr>
<button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i> Update Product</button>
</form>
</div>
</div>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const alertBox = document.querySelector('.alert-success, .alert-danger');
  if (alertBox) {
    alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    setTimeout(() => alertBox.classList.remove('show'), 4000);
  }
});

// === Image preview logic (main images)
const imageInput = document.getElementById('product_images');
const deleteOldInput = document.getElementById('delete_old_images');
const imageSection = document.getElementById('image-section');
const primaryImageInput = document.getElementById('primary_image_name');
imageInput.addEventListener('change', function() {
  imageSection.innerHTML = '';
  primaryImageInput.value = '';
  if (this.files.length > 0) {
    const confirmDelete = confirm("Delete old images and use new ones?");
    deleteOldInput.value = confirmDelete ? "1" : "0";
    const title = document.createElement('strong');
    title.textContent = "🆕 New Product Images Added:";
    imageSection.appendChild(title);
    const previewDiv = document.createElement('div');
    previewDiv.className = 'mt-2 d-flex flex-wrap align-items-start';
    Array.from(this.files).forEach((file, index) => {
      if (!file.type.startsWith('image/')) return;
      const reader = new FileReader();
      reader.onload = e => {
        const wrapper = document.createElement('div');
        wrapper.className = 'text-center m-2';
        const img = document.createElement('img');
        img.src = e.target.result;
        img.width = 100;
        img.className = 'border rounded d-block mb-1';
        const label = document.createElement('label');
        label.className = 'form-check-label small d-block';
        label.innerHTML = `<input type="radio" name="primary_select" value="${file.name}" class="form-check-input me-1"${index === 0 ? ' checked' : ''}> Primary`;
        if (index === 0) primaryImageInput.value = file.name;
        label.querySelector('input').addEventListener('change', function() {
          primaryImageInput.value = this.value;
        });
        wrapper.appendChild(img);
        wrapper.appendChild(label);
        previewDiv.appendChild(wrapper);
      };
      reader.readAsDataURL(file);
    });
    imageSection.appendChild(previewDiv);
    if (confirmDelete) {
      const note = document.createElement('div');
      note.className = 'text-danger mt-2';
      note.textContent = "⚠️ Old images will be deleted after update.";
      imageSection.appendChild(note);
    }
  }
});

// === COLOR VARIANT SCRIPTS ===
let colorVariantIndex = <?= $colorIndex ?>;
const deletedColors = [];
document.addEventListener('click', e => {
  if (e.target.classList.contains('delete-color-variant')) {
    const colorId = e.target.getAttribute('data-color-id');
    if (confirm('Delete this color variant and its images?')) {
      deletedColors.push(colorId);
      document.getElementById('delete_colors').value = deletedColors.join(',');
      e.target.closest('.color-variant').remove();
    }
  }
  if (e.target.classList.contains('remove-color-variant')) {
    e.target.closest('.color-variant').remove();
  }
});

document.getElementById('add-new-color-variant').addEventListener('click', () => {
  const wrapper = document.getElementById('color-variants-wrapper');
  const div = document.createElement('div');
  div.className = 'color-variant border rounded p-3 mb-3';
  div.innerHTML = `
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h6 class="text-secondary mb-0">🎨 New Color Variant</h6>
      <button type="button" class="btn btn-sm btn-danger remove-color-variant">Remove</button>
    </div>
    <div class="row mb-2">
      <div class="col-md-4"><label class="form-label">Color Name</label>
        <input type="text" name="color_name_new[]" class="form-control" required></div>
      <div class="col-md-4"><label class="form-label">Color Hex</label>
        <input type="color" name="color_hex_new[]" value="#cccccc" class="form-control form-control-color"></div>
    </div>
    <label class="form-label">Upload Images</label>
    <input type="file" name="color_images_new_${colorVariantIndex}[]" accept=".jpg,.jpeg,.png,.webp" multiple class="form-control color-upload" data-preview="preview-new-${colorVariantIndex}" required>
    <div id="preview-new-${colorVariantIndex}" class="preview mt-3 d-flex flex-wrap"></div>`;
  wrapper.appendChild(div);
  colorVariantIndex++;
});

document.addEventListener('change', e => {
  if (e.target.classList.contains('color-upload')) {
    const previewId = e.target.getAttribute('data-preview');
    const previewContainer = document.getElementById(previewId);
    previewContainer.innerHTML = '';
    const files = Array.from(e.target.files);
    files.forEach((file, idx) => {
      if (!file.type.startsWith('image/')) return;
      const reader = new FileReader();
      reader.onload = ev => {
        const div = document.createElement('div');
        div.className = 'preview-item text-center m-2';
        div.innerHTML = `
          <img src="${ev.target.result}" width="100" class="thumb border rounded mb-1">
          <div class="form-check">
            <input class="form-check-input" type="radio" name="primary_${previewId}" value="${file.name}" ${idx === 0 ? 'checked' : ''}>
            <label class="form-check-label small">Primary</label>
          </div>`;
        previewContainer.appendChild(div);
      };
      reader.readAsDataURL(file);
    });
  }
});





// === AUTO-POPULATE COLOR NAME BASED ON HEX ===
const namedColors = {
  "#000000": "Black", "#FFFFFF": "White", "#FF0000": "Red", "#00FF00": "Lime", "#0000FF": "Blue",
  "#FFFF00": "Yellow", "#FFA500": "Orange", "#800080": "Purple", "#FFC0CB": "Pink", "#808080": "Gray",
  "#A52A2A": "Brown", "#008000": "Green", "#00FFFF": "Cyan", "#FFD700": "Gold", "#F08080": "Light Coral",
  "#B22222": "Firebrick", "#FF1493": "Deep Pink", "#708090": "Slate Gray", "#ADD8E6": "Light Blue",
  "#D2691E": "Chocolate", "#FF4500": "Orange Red", "#E6E6FA": "Lavender", "#4682B4": "Steel Blue"
};

// Convert hex to RGB
function hexToRgb(hex) {
  hex = hex.replace("#", "");
  const bigint = parseInt(hex, 16);
  return { r: (bigint >> 16) & 255, g: (bigint >> 8) & 255, b: bigint & 255 };
}

// Find nearest color name
function getClosestColorName(hex) {
  const inputRgb = hexToRgb(hex);
  let closestColor = "Custom Color";
  let minDistance = Infinity;
  Object.entries(namedColors).forEach(([colorHex, colorName]) => {
    const rgb = hexToRgb(colorHex);
    const distance = Math.sqrt(
      Math.pow(rgb.r - inputRgb.r, 2) +
      Math.pow(rgb.g - inputRgb.g, 2) +
      Math.pow(rgb.b - inputRgb.b, 2)
    );
    if (distance < minDistance) {
      minDistance = distance;
      closestColor = colorName;
    }
  });
  return closestColor;
}

// Attach to all color pickers
document.addEventListener("input", e => {
  if (e.target.type === "color") {
    const colorInput = e.target;
    const row = colorInput.closest(".row");
    const colorNameInput = row.querySelector('input[name^="color_name_"]');
    if (colorNameInput) {
      colorNameInput.value = getClosestColorName(colorInput.value);
    }
  }
});

</script>

<?php include_once('footer.php'); ?>
</div>
