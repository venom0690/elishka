<?php
session_start();
include_once('config.php');

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// ✅ Add to Cart
if (isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];
    $qty = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;
    if ($qty < 1) $qty = 1;

    // ✅ Capture color (decode safely for PHP 5.6)
    $selected_color = isset($_GET['color']) ? urldecode(trim($_GET['color'])) : null;
    $color_name = null;
    $color_hex = null;

    if (!empty($selected_color)) {
        $decoded = json_decode($selected_color, true);
        if (is_array($decoded) && isset($decoded['hex'])) {
            $color_name = isset($decoded['name']) ? $decoded['name'] : 'Custom Color';
            $color_hex  = $decoded['hex'];
        } else {
            $color_hex = $selected_color;
        }
    }

    $query = "SELECT p.id, p.name, p.price, p.shipping_charge,
                     IFNULL(p.shipping_threshold, 999999) AS shipping_threshold,
                     (SELECT image_path FROM product_images WHERE product_id = p.id LIMIT 1) AS image
              FROM products p WHERE p.id='" . $product_id . "' LIMIT 1";
    $result = mysqli_query($coni, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
        $image_path = !empty($product['image']) ? $product['image'] : 'assets/img/no-image.png';

        // ✅ Generate unique cart key
        $cart_key = $product_id . ($color_hex ? '_' . md5($color_hex) : '');

        if (isset($_SESSION['cart'][$cart_key])) {
            $_SESSION['cart'][$cart_key]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$cart_key] = array(
                'id'          => $product['id'],
                'name'        => $product['name'],
                'price'       => $product['price'],
                'qty'         => $qty,
                'shipping'    => $product['shipping_charge'],
                'threshold'   => isset($product['shipping_threshold']) ? $product['shipping_threshold'] : 999999,
                'image'       => $image_path,
                'color_name'  => $color_name,
                'color_hex'   => $color_hex
            );
        }
    }

    header("Location: cart.php");
    exit;
}

// ✅ Update Quantities
if (isset($_POST['update_cart']) && isset($_POST['qty'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        $qty = (int)$qty;
        if ($qty > 0 && isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] = $qty;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
}

// ✅ Remove Item
if (isset($_GET['remove_id'])) {
    $remove_id = $_GET['remove_id'];
    if (isset($_SESSION['cart'][$remove_id])) unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit;
}

// ✅ Clear Cart
if (isset($_GET['clear']) && $_GET['clear'] == 1) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

// ✅ Coupon Handling
$applied_coupon = null;
$discount_value = 0;

if (isset($_POST['apply_coupon_radio']) && isset($_POST['selected_coupon'])) {
    $coupon_code = mysqli_real_escape_string($coni, $_POST['selected_coupon']);
    $query = "SELECT * FROM coupons WHERE code='" . $coupon_code . "' AND status='active' AND expiry_date >= CURDATE() LIMIT 1";
    $result = mysqli_query($coni, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $applied_coupon = mysqli_fetch_assoc($result);
        $_SESSION['coupon'] = $applied_coupon;
    }
}

if (isset($_POST['remove_coupon'])) {
    unset($_SESSION['coupon']);
}

if (isset($_SESSION['coupon'])) {
    $applied_coupon = $_SESSION['coupon'];
}

// ✅ Totals
$subtotal = 0;
$shipping_total = 0;
$shipping_saved = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $item) {
        $row_total = $item['price'] * $item['qty'];
        $subtotal += $row_total;

        $threshold = isset($item['threshold']) ? $item['threshold'] : 999999;
        $base_shipping = $item['shipping'] * $item['qty'];

        if ($item['price'] > $threshold) {
            $row_shipping = 0;
            $shipping_saved += $base_shipping;
        } else {
            $row_shipping = $base_shipping;
        }

        $_SESSION['cart'][$id]['computed_shipping'] = $row_shipping;
        $shipping_total += $row_shipping;
    }
}

// ✅ Apply Coupon
if (!empty($applied_coupon) && $subtotal >= $applied_coupon['min_order']) {
    if ($applied_coupon['type'] == 'percentage') {
        $discount_value = ($subtotal * $applied_coupon['discount']) / 100;
    } else {
        $discount_value = $applied_coupon['discount'];
    }
}

$total = max(0, $subtotal + $shipping_total - $discount_value);

$page = "cart";
include_once('head_nav.php');
?>

<!--== Page Title ==-->
<div id="page-title-area">
  <div class="container">
    <div class="row">
      <div class="col-12 text-center">
        <div class="page-title-content">
          <h1>Shopping Cart</h1>
          <ul class="breadcrumb">
            <li><a href="index.php">Home</a></li>
            <li class="active">Cart</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<!--== Cart Content ==-->
<div id="page-content-wrapper" class="p-9">
  <div class="container">
    <form method="post" action="cart.php">
      <div class="row">
        <div class="col-lg-12">
          <div class="cart-table table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Thumbnail</th>
                  <th>Product</th>
                  <th>Color</th>
                  <th>Price</th>
                  <th>Quantity</th>
                  <th>Shipping</th>
                  <th>Subtotal</th>
                  <th>Remove</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($_SESSION['cart'])): ?>
                  <?php foreach ($_SESSION['cart'] as $key => $item): 
                    $row_total = $item['price'] * $item['qty'];
                    $row_shipping = $item['computed_shipping'];
                    $threshold = isset($item['threshold']) ? $item['threshold'] : 999999;
                  ?>
                    <tr>
                      <td><img src="backoffice/<?php echo htmlspecialchars($item['image']); ?>" width="60"></td>
                      <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>

                      <!-- ✅ Show color swatch + name -->
                      <td>
                        <?php if (!empty($item['color_hex'])): ?>
                          <span style="display:inline-block;width:18px;height:18px;border-radius:50%;
                                       background:<?php echo htmlspecialchars($item['color_hex']); ?>;
                                       border:1px solid #ccc;vertical-align:middle;margin-right:5px;"></span>
                          <?php echo htmlspecialchars(!empty($item['color_name']) ? $item['color_name'] : $item['color_hex']); ?>
                        <?php else: ?>
                          <span class="text-muted">Default</span>
                        <?php endif; ?>
                      </td>

                      <td>₹<?php echo number_format($item['price'], 2); ?></td>
                      <td>
                        <input type="number" name="qty[<?php echo $key; ?>]" value="<?php echo $item['qty']; ?>" min="0" class="form-control" style="width:70px;">
                      </td>
                      <td>
                        <?php 
                        if ($item['price'] > $threshold) {
                          echo '<span style="color:green;">Free</span>';
                        } else {
                          echo '₹' . number_format($row_shipping, 2) . 
                               ' <small class="text-muted">(Free above ₹' . number_format($threshold, 2) . ')</small>';
                        }
                        ?>
                      </td>
                      <td>₹<?php echo number_format($row_total + $row_shipping, 2); ?></td>
                      <td>
                        <a href="cart.php?remove_id=<?php echo $key; ?>" onclick="return confirm('Remove this item?');">
                          <i class="fa fa-trash-o" style="font-size:20px;color:red;"></i>
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="8" class="text-center">Your cart is empty. <a href="index.php">Continue Shopping</a></td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <?php if (!empty($_SESSION['cart'])): ?>
      <div class="row">
        <!-- Coupon Section -->
        <div class="col-lg-6">
          <div class="cart-coupon"><br>
            <h5><button class="btn-add-to-cart" type="button">Available Coupons</button></h5>
            <?php
            $coupon_query = "SELECT * FROM coupons WHERE status='active' AND expiry_date >= CURDATE()";
            $coupon_result = mysqli_query($coni, $coupon_query);
            if ($coupon_result && mysqli_num_rows($coupon_result) > 0):
              while ($coupon = mysqli_fetch_assoc($coupon_result)): ?>
                <br><div>
                  <input type="radio" name="selected_coupon" value="<?php echo $coupon['code']; ?>"
                    <?php if ($applied_coupon && $applied_coupon['code'] == $coupon['code']) echo 'checked'; ?>>
                  <strong><?php echo htmlspecialchars($coupon['code']); ?></strong> -
                  <?php 
                  if ($coupon['type'] == 'percentage') {
                    echo $coupon['discount'] . '% Off';
                  } else {
                    echo '₹' . $coupon['discount'] . ' Off';
                  }
                  ?> (Min ₹<?php echo number_format($coupon['min_order'], 2); ?>)
                </div>
              <?php endwhile;
            else:
              echo "<p>No coupons available.</p>";
            endif; ?>
            <br>
            <button type="submit" name="apply_coupon_radio" class="btn-add-to-cart">Apply Coupon</button>
            <?php if ($applied_coupon): ?>
              <button type="submit" name="remove_coupon" class="btn-add-to-cart">Remove Coupon</button>
            <?php endif; ?>
          </div>
        </div>

        <!-- Totals Section -->
        <div class="col-lg-6 ml-auto">
          <div class="cart-calculator-wrapper">
            <h3>Cart Totals</h3>
            <table class="table table-bordered">
              <tr><td>Sub Total</td><td>₹<?php echo number_format($subtotal, 2); ?></td></tr>
              <tr>
                <td>Shipping</td>
                <td>
                  <?php
                  if ($shipping_total <= 0) {
                    echo '<span style="color:green;">Free</span>';
                  } else {
                    echo '₹' . number_format($shipping_total, 2);
                  }
                  ?>
                </td>
              </tr>
              <?php if ($discount_value > 0): ?>
                <tr><td>Discount</td><td>- ₹<?php echo number_format($discount_value, 2); ?></td></tr>
              <?php endif; ?>
              <tr><td><strong>Total</strong></td><td><strong>₹<?php echo number_format($total, 2); ?></strong></td></tr>
            </table>

            <?php if ($shipping_saved > 0): ?>
              <p style="color:green; font-weight:bold;">🎉 You saved ₹<?php echo number_format($shipping_saved, 2); ?> in shipping!</p>
            <?php endif; ?>

            <h5>
              <button type="submit" name="update_cart" class="btn-add-to-cart">Update Cart</button>
              <a href="checkout.php" class="btn-add-to-cart">Checkout</a>
              <a href="cart.php?clear=1" class="btn-add-to-cart">Clear Cart</a>
            </h5>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </form>
  </div>
</div>

<?php include_once('footer.php'); ?>
