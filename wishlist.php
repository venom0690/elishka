<?php
session_start();
include_once('config.php'); // DB connection ($coni expected)

// --- Add to wishlist ---
if (isset($_GET['add']) && is_numeric($_GET['add'])) {
    $product_id = intval($_GET['add']);

    if (!isset($_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = array();
    }

    if (!in_array($product_id, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'][] = $product_id;
    }

    header("Location: wishlist.php");
    exit;
}

// --- Remove from wishlist ---
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $remove_id = intval($_GET['id']);
    if (isset($_SESSION['wishlist']) && ($key = array_search($remove_id, $_SESSION['wishlist'])) !== false) {
        unset($_SESSION['wishlist'][$key]);
        // Reindex array
        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
    }
    header("Location: wishlist.php");
    exit;
}

// --- Fetch products from wishlist ---
$wishlist_products = array();
if (!empty($_SESSION['wishlist'])) {
    $ids = implode(",", array_map('intval', $_SESSION['wishlist']));

    // Use MIN() to avoid GROUP BY issues in PHP 5.6 / MySQL
    $query = "
        SELECT p.id, p.name, p.price, p.stock_status, MIN(pi.image_path) AS image_path
        FROM products p
        LEFT JOIN product_images pi ON p.id = pi.product_id
        WHERE p.id IN ($ids)
        GROUP BY p.id, p.name, p.price, p.stock_status
    ";

    $result = mysqli_query($coni, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $wishlist_products[] = $row;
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
                    <h1>Wishlist</h1>
                    <ul class="breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#">Shop</a></li>
                        <li><a href="#" class="active">Wishlist</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!--== Page Title Area End ==-->

<!--== Page Content Wrapper Start ==-->
<div id="page-content-wrapper" class="p-9">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2>My Wishlist</h2>
                <div class="cart-table table-responsive">
                    <?php if (empty($wishlist_products)): ?>
                        <p>No products in wishlist.</p>
                    <?php else: ?>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class="pro-thumbnail">Thumbnail</th>
                                    <th class="pro-title">Product</th>
                                    <th class="pro-price">Price</th>
                                    <th class="pro-quantity">Stock Status</th>
                                    <th class="pro-subtotal">Add to Cart</th>
                                    <th class="pro-remove">Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($wishlist_products as $p): ?>
                                    <tr>
                                        <td class="pro-thumbnail">
                                            <a href="product.php?id=<?php echo (int)$p['id']; ?>">
                                                <img class="img-fluid"
                                                     src="backoffice/<?php echo !empty($p['image_path']) ? htmlspecialchars($p['image_path']) : 'assets/img/no-image.png'; ?>"
                                                     alt="<?php echo htmlspecialchars($p['name']); ?>" />
                                            </a>
                                        </td>
                                        <td class="pro-title">
                                            <a href="product.php?id=<?php echo (int)$p['id']; ?>">
                                                <?php echo htmlspecialchars($p['name']); ?>
                                            </a>
                                        </td>
                                        <td class="pro-price">
                                            <span>₹<?php echo number_format($p['price'], 2); ?></span>
                                        </td>
                                        <td class="pro-quantity">
                                            <?php if (!empty($p['stock_status'])): ?>
                                                <span class="text-success">In Stock</span>
                                            <?php else: ?>
                                                <span class="text-danger">Out of Stock</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="pro-subtotal">
                                            <?php if (!empty($p['stock_status'])): ?>
                                                <a href="cart.php?action=add&id=<?php echo (int)$p['id']; ?>" class="btn-add-to-cart">Add to Cart</a>
                                            <?php else: ?>
                                                <span class="text-muted">Unavailable</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="pro-remove">
                                            <a href="wishlist.php?action=remove&id=<?php echo (int)$p['id']; ?>">
                                                <i class="fa fa-trash-o"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!--== Page Content Wrapper End ==-->










<!-- USP Section Start -->
<section class="usp-section">
  <div class="usp-scroll">
    <div class="usp-track">
      <div class="usp-item">🌿 100% Vegan Friendly</div>
      <div class="usp-item">♾️ Free Shipping on All Prepaid Orders</div>
      <div class="usp-item">🎁 Customised Bags for Corporate Gifting</div>
      <div class="usp-item">🧵 Handcrafted with Premium Detailing</div>
      <div class="usp-item">🛡️ Durable & Long-Lasting Quality</div>
      <div class="usp-item">🎨 Unique Styles, Limited Editions</div>
      <div class="usp-item">💳 Secure Payments, Easy Checkout</div>
      <div class="usp-item">🔄 Hassle-Free Returns & Exchanges</div>
      <div class="usp-item">📦 Pan-India Delivery</div>

      <!-- duplicate for infinite effect -->
      <div class="usp-item">🌿 100% Vegan Friendly</div>
      <div class="usp-item">♾️ Free Shipping on All Prepaid Orders</div>
      <div class="usp-item">🎁 Customised Bags for Corporate Gifting</div>
      <div class="usp-item">🧵 Handcrafted with Premium Detailing</div>
      <div class="usp-item">🛡️ Durable & Long-Lasting Quality</div>
      <div class="usp-item">🎨 Unique Styles, Limited Editions</div>
      <div class="usp-item">💳 Secure Payments, Easy Checkout</div>
      <div class="usp-item">🔄 Hassle-Free Returns & Exchanges</div>
      <div class="usp-item">📦 Pan-India Delivery</div>
    </div>
  </div>
</section>
<!-- USP Section End -->

<style>
.usp-section {
  background: #fff;
  padding: 15px 0;
  overflow: hidden;
  position: relative;
}

.usp-scroll {
  width: 100%;
  overflow: hidden;
}

.usp-track {
  display: flex;
  width: max-content;
  animation: scroll-left 30s linear infinite;
}

.usp-item {
  flex: 0 0 auto;
  margin: 0 20px;
  background: #f9f9f9;
  padding: 10px 18px;
  border-radius: 12px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.08);
  font-size: 15px;
  font-weight: 500;
  white-space: nowrap;
}

@keyframes scroll-left {
  from { transform: translateX(0); }
  to { transform: translateX(-50%); }
}
</style>







<?php include_once('footer.php'); ?>
