<?php
$page = "catalog";
$fun = "products";
include_once('head_nav.php');
include_once('config.php'); // Database connection ($coni)
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4"><i class="bx bx-box me-2"></i>All Products</h4>

            <?php if (isset($_GET['msg'])): ?>
                <?php if ($_GET['msg'] == 'deleted'): ?>
                    <div class="alert alert-success">✅ Product deleted successfully!</div>
                <?php elseif ($_GET['msg'] == 'error'): ?>
                    <div class="alert alert-danger">❌ An error occurred. Please try again.</div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category / Subcategory</th>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Price (₹)</th>
                                
                                <th>Classifications</th>
                                <th>Return Policy</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetch all products with their category and optional subcategory
                            $query = "
                                SELECT 
                                    p.id AS product_id,
                                    p.name AS product_name,
                                    p.sku,
                                    p.price,
                                    p.strike_price,
                                    p.stock_status,
                                    p.return_policy,
                                    c.name AS category_name,
                                    sc.name AS subcategory_name
                                FROM products p
                                LEFT JOIN categories c ON p.category_id = c.id
                                LEFT JOIN subcategories sc ON sc.category_id = c.id 
                                    AND (p.subcategory_id IS NULL OR sc.id = p.subcategory_id)
                                ORDER BY p.created_at DESC
                            ";
                            $result = $coni->query($query);

                            if ($result && $result->num_rows > 0):
                                while ($row = $result->fetch_assoc()):
                                    $productId = $row['product_id'];

                                    // Fetch classifications
                                    $classQuery = "
                                        SELECT cl.type, cl.value
                                        FROM product_classifications pc
                                        INNER JOIN classifications cl ON pc.classification_id = cl.id
                                        WHERE pc.product_id = $productId
                                        ORDER BY cl.type, cl.value
                                    ";
                                    $classResult = $coni->query($classQuery);
                                    $classifications = [];
                                    while ($clRow = $classResult->fetch_assoc()) {
                                        $classifications[$clRow['type']][] = $clRow['value'];
                                    }
                            ?>
                                    <tr>
                                        <td><?= $productId ?></td>
                                        <td>
                                            <?php
                                            if (!empty($row['category_name'])) {
                                                echo htmlspecialchars($row['category_name']);
                                                if (!empty($row['subcategory_name'])) {
                                                    echo " / " . htmlspecialchars($row['subcategory_name']);
                                                }
                                            } else {
                                                echo "—";
                                            }
                                            ?>
                                        </td>
                                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                                        <td><?= htmlspecialchars($row['sku']) ?></td>
                                        <td>₹ <?= number_format($row['price'], 2) ?></td>
                                        
                                        <td>
                                            <?php
                                            if (!empty($classifications)) {
                                                foreach ($classifications as $type => $values) {
                                                    echo "<strong>" . ucfirst($type) . ":</strong> " . implode(", ", $values) . "<br>";
                                                }
                                            } else {
                                                echo "—";
                                            }
                                            ?>
                                        </td>
                                        <td><?= htmlspecialchars($row['return_policy']) ?></td>
                                        <td>
                                            <a href="edit_product.php?id=<?= $productId ?>" class="btn btn-sm btn-info" title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </a>
                                            <a href="delete_product.php?id=<?= $productId ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this product?');">
                                                <i class="bx bx-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                            <?php
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="10" class="text-center">No products found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <?php include_once('footer.php'); ?>
</div>
