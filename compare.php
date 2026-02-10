<?php
session_start();
include_once('config.php'); // DB connection ($coni expected)

// --- Add to compare ---
if (isset($_GET['add']) && is_numeric($_GET['add'])) {
    $product_id = intval($_GET['add']);

    if (!isset($_SESSION['compare'])) {
        $_SESSION['compare'] = array();
    }

    if (!in_array($product_id, $_SESSION['compare'])) {
        $_SESSION['compare'][] = $product_id;
    }

    header("Location: compare.php");
    exit;
}

// --- Remove from compare ---
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $remove_id = intval($_GET['id']);
    if (isset($_SESSION['compare']) && ($key = array_search($remove_id, $_SESSION['compare'])) !== false) {
        unset($_SESSION['compare'][$key]);
        $_SESSION['compare'] = array_values($_SESSION['compare']);
    }
    header("Location: compare.php");
    exit;
}

// --- Fetch products for comparison ---
$compare_products = array();
if (!empty($_SESSION['compare'])) {
    $ids = implode(",", array_map('intval', $_SESSION['compare']));

    $query = "
        SELECT p.id, p.name, p.price, p.description, p.stock_status, MIN(pi.image_path) AS image_path
        FROM products p
        LEFT JOIN product_images pi ON p.id = pi.product_id
        WHERE p.id IN ($ids)
        GROUP BY p.id, p.name, p.price, p.description, p.stock_status
    ";

    $result = mysqli_query($coni, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $compare_products[] = $row;
        }
    } else {
        die("Database Error: " . mysqli_error($coni));
    }
}
?>

<?php include_once('head_nav.php'); ?>

<!--== Page Title Area Start ==-->
<div id="page-title-area">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="page-title-content">
                    <h1>Compare</h1>
                    <ul class="breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="shop.php">Shop</a></li>
                        <li><a href="#" class="active">Compare</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!--== Page Title Area End ==-->

<!--== Page Content Wrapper Start ==-->
<div id="page-content-wrapper" class="p-9">
    <div class="ruby-container">
        <div class="row">
            <div class="col-lg-12">
                <div class="compare-page-content-wrap">
                    <div class="compare-table table-responsive">
                        <?php if (empty($compare_products)): ?>
                            <p>No products in compare list.</p>
                        <?php else: ?>
                            <table class="table table-bordered mb-0">
                                <tbody>
                                <!-- Product row -->
                                <tr>
                                    <td class="first-column">Product</td>
                                    <?php foreach ($compare_products as $p): ?>
                                        <td class="product-image-title">
                                            <a href="product.php?id=<?php echo (int)$p['id']; ?>" class="image">
                                                <img class="img-fluid"
                                                     src="backoffice/<?php echo !empty($p['image_path']) ? htmlspecialchars($p['image_path']) : 'assets/img/no-image.png'; ?>"
                                                     alt="<?php echo htmlspecialchars($p['name']); ?>">
                                            </a>
                                            <a href="product.php?id=<?php echo (int)$p['id']; ?>" class="title">
                                                <?php echo htmlspecialchars($p['name']); ?>
                                            </a>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <!-- Description row -->
                                <tr>
                                    <td class="first-column">Description</td>
                                    <?php foreach ($compare_products as $p): ?>
                                        <td class="pro-desc">
                                            <p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <!-- Price row -->
                                <tr>
                                    <td class="first-column">Price</td>
                                    <?php foreach ($compare_products as $p): ?>
                                        <td class="pro-price">₹<?php echo number_format($p['price'], 2); ?></td>
                                    <?php endforeach; ?>
                                </tr>

                                <!-- Stock row -->
                                <tr>
                                    <td class="first-column">Stock</td>
                                    <?php foreach ($compare_products as $p): ?>
                                        <td class="pro-stock">
                                            <?php if (!empty($p['stock_status'])): ?>
                                                <span class="text-success">In Stock</span>
                                            <?php else: ?>
                                                <span class="text-danger">Out of Stock</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <!-- Add to cart row -->
                                <tr>
                                    <td class="first-column">Add to Cart</td>
                                    <?php foreach ($compare_products as $p): ?>
                                        <td>
                                            <?php if (!empty($p['stock_status'])): ?>
                                                <a href="cart.php?action=add&id=<?php echo (int)$p['id']; ?>" class="btn-add-to-cart">Add to Cart</a>
                                            <?php else: ?>
                                                <span class="text-muted">Unavailable</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <!-- Delete row -->
                                <tr>
                                    <td class="first-column">Delete</td>
                                    <?php foreach ($compare_products as $p): ?>
                                        <td class="pro-remove">
                                            <a href="compare.php?action=remove&id=<?php echo (int)$p['id']; ?>">
                                                <i class="fa fa-trash-o"></i>
                                            </a>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--== Page Content Wrapper End ==-->

<?php include_once('footer.php'); ?>
