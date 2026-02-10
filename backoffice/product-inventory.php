<?php
$page = "catalog";
$fun  = "inventory";
include_once('head_nav.php');
include_once('config.php');
?>

<div class="layout-page">
<?php include_once('nav_search.php'); ?>

<div class="content-wrapper">
<div class="container-xxl flex-grow-1 container-p-y">

<h4 class="fw-bold py-3 mb-4"><i class="bx bx-package me-2"></i>Inventory Overview</h4>

<?php
// ---- FETCH DATA ----
$query = "
    SELECT 
        p.id AS product_id, p.name AS product_name, p.sku, p.price, p.quantity, p.stock_status,
        c.name AS category_name,
        sc.name AS subcategory_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN subcategories sc ON p.subcategory_id = sc.id
    ORDER BY c.name, sc.name, p.name
";
$result = $coni->query($query);
if (!$result) {
    echo "<div class='alert alert-danger'>❌ SQL Error: " . htmlspecialchars($coni->error) . "</div>";
    exit;
}

$inventory = [];
while ($row = $result->fetch_assoc()) {
    $cat = $row['category_name'] ?: 'Uncategorized';
    $sub = $row['subcategory_name'] ?: '—';
    $inventory[$cat][$sub][] = $row;
}
?>

<!-- Toast Notification -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 2000">
  <div id="toastSuccess" class="toast align-items-center text-white bg-success border-0" role="alert">
    <div class="d-flex">
      <div class="toast-body">✅ Stock updated successfully!</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>





<!-- Inventory Accordion -->
<div class="accordion" id="inventoryAccordion">
<?php foreach ($inventory as $category => $subcats): ?>

    <?php
    // Calculate category-level totals
    $totalQty = 0;
    $statusCount = ['in-stock' => 0, 'out-of-stock' => 0, 'pre-order' => 0];
    foreach ($subcats as $subcategory => $products) {
        foreach ($products as $p) {
            $totalQty += (int)$p['quantity'];
            if (isset($statusCount[$p['stock_status']])) {
                $statusCount[$p['stock_status']]++;
            }
        }
    }

    $statusSummary = [];
    foreach ($statusCount as $status => $count) {
        if ($count > 0) {
            $label = ucfirst(str_replace('-', ' ', $status));
            $statusSummary[] = "<span class='" .
                ($status === 'in-stock' ? 'text-success' : ($status === 'out-of-stock' ? 'text-danger' : 'text-warning')) .
                "'>$label: $count</span>";
        }
    }
    $statusText = implode(" | ", $statusSummary);
    ?>

    <div class="accordion-item mb-3 shadow-sm">
        <h2 class="accordion-header" id="heading<?= md5($category) ?>">
            <button class="accordion-button fw-bold d-flex justify-content-between align-items-center" 
                    type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= md5($category) ?>">
                <span>🏷️ <?= htmlspecialchars($category) ?></span>
                <small class="text-muted ms-auto">
                    (<?= $totalQty ?> items) 
                </small>
            </button>
        </h2>

        <div id="collapse<?= md5($category) ?>" class="accordion-collapse collapse show" data-bs-parent="#inventoryAccordion">
            <div class="accordion-body">

            <?php foreach ($subcats as $subcategory => $products): ?>
                <h6 class="fw-bold text-primary mt-3 mb-2">📂 <?= htmlspecialchars($subcategory) ?></h6>
                <table class="table table-bordered align-middle mb-4">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Price (₹)</th>
                            <th>Quantity</th>
                            <th>Total Value (₹)</th>
                            <th>Stock Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    $subtotal = 0;
                    foreach ($products as $p): 
                        $value = $p['price'] * $p['quantity'];
                        $subtotal += $value;
                        $statusColor = ($p['stock_status'] == 'in-stock') ? 'text-success' : (($p['stock_status'] == 'out-of-stock') ? 'text-danger' : 'text-warning');
                    ?>
                        <tr id="row-<?= $p['product_id'] ?>">
                            <td><?= $p['product_id'] ?></td>
                            <td><?= htmlspecialchars($p['product_name']) ?></td>
                            <td><?= htmlspecialchars($p['sku']) ?></td>
                            <td>₹ <?= number_format($p['price'], 2) ?></td>
                            <td class="qty"><?= $p['quantity'] ?></td>
                            <td>₹ <?= number_format($value, 2) ?></td>
                            <td class="status <?= $statusColor ?>"><?= ucfirst($p['stock_status']) ?></td>
                            <td>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#edit<?= $p['product_id'] ?>">
                                    Update Stock
                                </button>
                            </td>
                        </tr>

                        <!-- Update Modal -->
                        <div class="modal fade" id="edit<?= $p['product_id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form class="updateStockForm">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Update Stock — <?= htmlspecialchars($p['product_name']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="product_id" value="<?= $p['product_id'] ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Quantity</label>
                                                <input type="number" name="quantity" class="form-control" value="<?= $p['quantity'] ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Stock Status</label>
                                                <select name="stock_status" class="form-select" required>
                                                    <option value="in-stock" <?= $p['stock_status'] == 'in-stock' ? 'selected' : '' ?>>In Stock</option>
                                                    <option value="out-of-stock" <?= $p['stock_status'] == 'out-of-stock' ? 'selected' : '' ?>>Out of Stock</option>
                                                    <option value="pre-order" <?= $p['stock_status'] == 'pre-order' ? 'selected' : '' ?>>Pre-order</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                    <tr class="fw-bold table-secondary">
                        <td colspan="5" class="text-end">Subtotal:</td>
                        <td colspan="3">₹ <?= number_format($subtotal, 2) ?></td>
                    </tr>
                    </tbody>
                </table>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>




</div>
</div>

<?php include_once('footer.php'); ?>
</div>

<!-- AJAX Script -->
<script>
document.querySelectorAll(".updateStockForm").forEach(form => {
  form.addEventListener("submit", async e => {
    e.preventDefault();

    const formData = new FormData(form);
    const productId = formData.get("product_id");

    const modal = bootstrap.Modal.getInstance(form.closest(".modal"));
    const toastEl = document.getElementById("toastSuccess");
    const toast = new bootstrap.Toast(toastEl);

    try {
      const response = await fetch("updateStock.php", {
        method: "POST",
        body: formData
      });
      const data = await response.json();

      if (data.status === "success") {
        // Update table inline
        const row = document.getElementById("row-" + productId);
        const qtyCell = row.querySelector(".qty");
        const statusCell = row.querySelector(".status");

        qtyCell.textContent = formData.get("quantity");
        statusCell.textContent = formData.get("stock_status").replace("-", " ");
        statusCell.className = "status " + 
          (formData.get("stock_status") === "in-stock" ? "text-success" :
           formData.get("stock_status") === "out-of-stock" ? "text-danger" : "text-warning");

        modal.hide();
        toast.show();
		
		
    // redirect after short delay
    setTimeout(() => {
      if (data.redirect) window.location.href = data.redirect;
    }, 1200);
	
	
      } else {
        alert("❌ " + data.message);
      }
    } catch (err) {
      alert("❌ Network error. Could not update stock.");
    }
  });
});
</script>
