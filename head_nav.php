<?php
// /path/to/header.php
include_once('config.php');

// Ensure session started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure cart_count always exists
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// Fetch categories
$categories = mysqli_query($coni, "SELECT id, name FROM categories WHERE show_in_nav = 1 ORDER BY name ASC");

// Fetch classifications grouped by type
$classifications = [];
$classRes = mysqli_query($coni, "SELECT id, type, value FROM classifications WHERE show_in_nav = 1 ORDER BY type, value ASC");
while ($c = mysqli_fetch_assoc($classRes)) {
    $classifications[$c['type']][] = $c;
}

if (!$categories) {
    die("Query failed: " . mysqli_error($coni));
}
?>
<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Elleishka Bags & Clutches | Luxury Handbags Online India</title>
    <link rel="icon" href="assets/img/efavicon.png" type="image/x-icon"/>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700|Playfair+Display:400,700&display=swap" rel="stylesheet">
    <link href="assets/css/vendor/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/vendor/font-awesome.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

<!--== Header Top ==-->
<div class="header-top" style="background-color:#d17c83; color:#fff; padding:8px 0; font-size:14px;">
    <div class="ruby-container d-flex justify-content-between align-items-center">
        <div class="header-top_contacts">
            <a href="tel:+918591174473" style="color:#fff; margin-right:15px;"><i class="fa fa-phone"></i> +91 85911 74473</a>
            <a href="https://wa.me/918591174473" target="_blank" style="color:#fff; margin-right:15px;"><i class="fa-brands fa-whatsapp"></i> +91 85911 74473</a>
            <a href="mailto:info@elleishka.in" style="color:#fff;"><i class="fa fa-envelope"></i> info@elleishka.in</a>
        </div>
        <div>
            <a href="#" target="_blank" style="color:#fff; margin-left:10px;"><i class="fab fa-facebook-f"></i></a>
            <a href="#" target="_blank" style="color:#fff; margin-left:10px;"><i class="fab fa-twitter"></i></a>
            <a href="#" target="_blank" style="color:#fff; margin-left:10px;"><i class="fab fa-instagram"></i></a>
            <a href="#" target="_blank" style="color:#fff; margin-left:10px;"><i class="fab fa-linkedin-in"></i></a>
        </div>
    </div>
</div>

<!--== Main Header ==-->
<header id="header-area" class="header__3">
    <div class="ruby-container">
        <div class="row align-items-center">
            <div class="col-3 col-lg-2 m-auto">
                <a href="index.php" class="logo-area">
                    <img src="assets/img/logorbg.png" width="50%" height="50%" alt="Elleishka Logo" class="img-fluid"/>
                </a>
            </div>
            <div class="col-6 col-lg-8 m-auto">
                <nav id="mainmenu">
                    <ul>
                        <li><a href="index.php">Home</a></li>
						
    <!-- Shop Dropdown -->
<li class="dropdown-show">
  <a href="#">Categories</a>
  <ul class="mega-menu-wrap dropdown-nav">

    <!-- Categories Loop -->
    <?php
    $cat_sql = "SELECT id, name FROM categories WHERE show_in_nav = 1 ORDER BY name ASC";
    $categories = mysqli_query($coni, $cat_sql);

    if ($categories && mysqli_num_rows($categories) > 0):
      while ($cat = mysqli_fetch_assoc($categories)):
        $catId = intval($cat['id']);
        $catName = htmlspecialchars($cat['name']);
    ?>
      <li class="mega-menu-item">
        <a href="productsBy-category.php?id=<?= $catId ?>" class="mega-item-title">
          <?= strtoupper($catName) ?>
        </a>
        <ul>
          <!-- Always show Shop All under each category -->
          <li>
            <a href="productsBy-category.php?id=<?= $catId ?>">
              <i class="fa fa-link me-1" style="color:#d17c83;"></i>
              Shop All <?= $catName ?>
            </a>
          </li>

          <?php
          $sub_sql = "
            SELECT id, name 
            FROM subcategories 
            WHERE category_id = {$catId} 
              AND show_in_nav = 1 
            ORDER BY name ASC";
          $subres = mysqli_query($coni, $sub_sql);

          if ($subres && mysqli_num_rows($subres) > 0):
            while ($sub = mysqli_fetch_assoc($subres)): ?>
              <li>
                <a href="productsBy-subcategory.php?id=<?= intval($sub['id']) ?>">
                  <?= htmlspecialchars($sub['name']); ?>
                </a>
              </li>
            <?php endwhile;
          endif; ?>
        </ul>
      </li>
    <?php endwhile; endif; ?>

    <!-- Classification Types Section -->
    <?php if (!empty($classifications)): ?>
      <?php foreach ($classifications as $type => $values): ?>
        <li class="mega-menu-item">
          <a href="#" class="mega-item-title">
            <?= strtoupper(htmlspecialchars($type)) ?>
          </a>
          <ul>
            <li>
              <a href="productsBy-type.php?type=<?= urlencode($type) ?>">
                <i class="fa fa-link me-1" style="color:#d17c83;"></i>
                Shop All <?= htmlspecialchars($type) ?>
              </a>
            </li>
            <?php foreach ($values as $c): ?>
              <li>
                <a href="productsBy-classification.php?id=<?= intval($c['id']); ?>">
                  <?= htmlspecialchars($c['value']); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </li>
      <?php endforeach; ?>
    <?php endif; ?>

  </ul>
</li>


                        <!-- New: Personalisation top-level -->
                        <li><a href="personalization.php">Personalisation</a></li>

  
   



                        <!-- Corporate Gifts (keeps existing corporate.php) -->
                        <li><a href="corporate.php">Corporate Gifts</a></li>

                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </nav>
            </div>

            <div class="col-2 col-lg-2 m-auto">
                <div class="header-right-meta text-right">
                    <ul>
                        <li class="shop-cart">
                            <a href="cart.php" aria-label="Shopping Cart">
                                <i class="fa fa-shopping-bag"></i>
                                <span id="cart-count" class="count"><?= $cart_count ?></span>
                            </a>
                            <div class="mini-cart" id="mini-cart">
                                <div class="mini-cart-body">
                                    <?php if ($cart_count == 0): ?>
                                        <p class="text-center">Your cart is empty</p>
                                    <?php else:
                                        $ids = [];
                                        foreach ($_SESSION['cart'] as $item) {
                                            if (isset($item['id'])) $ids[] = (int)$item['id'];
                                        }

                                        if ($ids) {
                                            $ids_str = implode(",", $ids);
                                            $sql = "SELECT p.id, p.name, p.price, MIN(pi.image_path) AS image_path
                                                    FROM products p
                                                    LEFT JOIN product_images pi ON p.id = pi.product_id
                                                    WHERE p.id IN ($ids_str)
                                                    GROUP BY p.id, p.name, p.price";
                                            $result = mysqli_query($coni, $sql);
                                            while ($row = mysqli_fetch_assoc($result)):
                                                $qty = isset($_SESSION['cart'][$row['id']]['qty']) ? $_SESSION['cart'][$row['id']]['qty'] : 0;
                                                ?>
                                                <div class="single-cart-item d-flex">
                                                    <figure class="product-thumb">
                                                        <a href="product.php?id=<?= intval($row['id']) ?>">
                                                            <img src="<?= !empty($row['image_path']) ? 'backoffice/' . htmlspecialchars($row['image_path']) : 'assets/img/no-image.png' ?>" class="img-fluid" alt="<?= htmlspecialchars($row['name']) ?>">
                                                        </a>
                                                    </figure>
                                                    <div class="product-details">
                                                        <h2><a href="product.php?id=<?= intval($row['id']) ?>"><?= htmlspecialchars($row['name']) ?></a></h2>
                                                        <div class="cal d-flex align-items-center">
                                                            <span class="quantity"><?= $qty ?></span>
                                                            <span class="multiplication">X</span>
                                                            <span class="price">₹<?= number_format($row['price'], 2) ?></span>
                                                        </div>
                                                    </div>
                                                    <a href="#" class="remove-icon mini-remove" data-id="<?= intval($row['id']) ?>"><i class="fa fa-trash-o"></i></a>
                                                </div>
                                            <?php endwhile;
                                        }
                                    endif; ?>
                                </div>
                                <?php if ($cart_count > 0): ?>
                                    <div class="mini-cart-footer">
                                        <a href="checkout.php" class="btn-add-to-cart">Checkout</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</header>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function refreshMiniCart() {
    $.getJSON('ajax_cart.php', { action: 'mini_cart' }, function(data){
        $('#mini-cart').html(data.mini_cart_html);
        $('#cart-count').text(data.cart_count);
    });
}
$(document).on('click', '.mini-remove', function(e){
    e.preventDefault();
    let id = $(this).data('id');
    $.post('ajax_cart.php', { action: 'remove', id: id }, function(){
        refreshMiniCart();
    }, 'json');
});
</script>
