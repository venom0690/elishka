<?php
$page = "product";
include_once('head_nav.php');
include_once('config.php');

// Validate product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product ID");
}

$product_id = (int) $_GET['id'];

// Fetch product details
$query = "SELECT * FROM products WHERE id = " . $product_id . " LIMIT 1";
$result = mysqli_query($coni, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Product not found");
}

$product = mysqli_fetch_assoc($result);

// Fetch product images
$image_query = "SELECT image_path FROM product_images WHERE product_id = " . $product_id . " ORDER BY id ASC";
$image_result = mysqli_query($coni, $image_query);

$images = array();
if ($image_result && mysqli_num_rows($image_result) > 0) {
    while ($row = mysqli_fetch_assoc($image_result)) {
        $images[] = $row['image_path'];
    }
} else {
    $images[] = "assets/img/default-product.jpg"; // fallback image
}
?>

<!--== Page Title Area Start ==-->
<div id="page-title-area">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="page-title-content">
                    <ul class="breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#">Product</a></li>
                        <li><a href="#" class="active"><?php echo htmlspecialchars($product['name']); ?></a></li>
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
                <div class="single-product-page-content">
                    <div class="row">

                        <!-- Product Images Start -->
                        <div class="col-lg-5">
                            <div class="product-thumbnail-wrap">

                                <!-- Main Carousel -->
                                <div id="product-main-carousel" class="owl-carousel">
                                    <?php foreach ($images as $img): ?>
                                        <div class="single-thumb-item">
                                            <img class="img-fluid"
                                                 src="backoffice/<?php echo htmlspecialchars($img); ?>"
                                                 alt="<?php echo htmlspecialchars($product['name']); ?>"/>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Thumbnail Carousel -->
                                <div id="product-thumb-carousel" class="owl-carousel mt-3">
                                    <?php foreach ($images as $img): ?>
                                        <div class="single-thumb-item">
                                            <img class="img-fluid"
                                                 src="backoffice/<?php echo htmlspecialchars($img); ?>"
                                                 alt="thumb-<?php echo htmlspecialchars($product['name']); ?>"/>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                            </div>
                        </div>
                        <!-- Product Images End -->

                        <!-- Product Details Start -->
                        <div class="col-lg-7 mt-5 mt-lg-0">
                            <div class="product-details">
                                <h2><?php echo htmlspecialchars($product['name']); ?></h2>

                                <span class="price">₹<?php echo number_format($product['price'], 2); ?></span>
                                <?php if (!empty($product['strike_price']) && $product['strike_price'] > $product['price']): ?>
                                    <span class="strike-price"><s>₹<?php echo number_format($product['strike_price'], 2); ?></s></span>
                                <?php endif; ?>

                                <div class="product-info-stock-sku">
                                    <span class="product-stock-status"><?php echo ucfirst($product['stock_status']); ?></span>
                                    <span class="product-sku-status ml-5"><strong>SKU:</strong> <?php echo htmlspecialchars($product['sku']); ?></span>
                                </div>

                                <p class="products-desc">
                                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                                </p>

                                <?php if (!empty($product['usp'])): ?>
                                    <p class="products-desc"><strong>USP:</strong> <?php echo nl2br(htmlspecialchars($product['usp'])); ?></p>
                                <?php endif; ?>

                                <div class="product-quantity mt-5 d-flex align-items-center">
                                    <form method="get" action="cart.php" class="d-flex align-items-center">
                                        <input type="hidden" name="add" value="<?php echo $product['id']; ?>">
                                        <div class="quantity-field mr-3">
                                            <label for="qty">Qty</label>
                                            <input type="number" id="qty" name="qty" min="1" max="100" value="1"/>
                                        </div>

                                        <?php if (strtolower($product['stock_status']) === 'in-stock'): ?>
                                            <button type="submit" class="btn btn-add-to-cart"
                                                    onclick="trackEvent('add_to_cart', <?php echo $product['id']; ?>, 'product-detail.php')">
                                                + Add to Cart
                                            </button>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-secondary" disabled>Out of Stock</button>
                                        <?php endif; ?>
                                    </form>
                                </div>

                                <div class="product-btn-group d-none d-sm-block">
                                    <a href="wishlist.php?add=<?php echo $product['id']; ?>"
                                       class="btn btn-add-to-cart btn-whislist"
                                       onclick="trackEvent('wishlist_add', <?php echo $product['id']; ?>, 'product-detail.php')">
                                       + Add to Wishlist
                                    </a>
                                    <a href="compare.php?add=<?php echo $product['id']; ?>"
                                       class="btn btn-add-to-cart btn-compare"
                                       onclick="trackEvent('compare_add', <?php echo $product['id']; ?>, 'product-detail.php')">
                                       + Add to Compare
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- Product Details End -->

                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="product-full-info-reviews">
                                <nav class="nav" id="nav-tab">
                                    <a class="active" id="description-tab" data-toggle="tab" href="#description">Description</a>
                                    <a id="specs-tab" data-toggle="tab" href="#specs">Specifications</a>
                                    <a id="reviews-tab" data-toggle="tab" href="#reviews">Reviews</a>
                                    <a id="exchange-tab" data-toggle="tab" href="#exchange">Exchange & Return Policy</a>
                                </nav>

                                <div class="tab-content" id="nav-tabContent">
                                    <div class="tab-pane fade show active" id="description">
                                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                                    </div>
                                    <div class="tab-pane fade" id="specs">
                                        <p>
                                            <?php echo !empty($product['specifications'])
                                                ? nl2br(htmlspecialchars($product['specifications']))
                                                : "No specifications available."; ?>
                                        </p>
                                    </div>
                                    <div class="tab-pane fade" id="reviews">
                                        <p>No reviews yet. Be the first to review this product!</p>
                                    </div>
                                    <div class="tab-pane fade" id="exchange">
                                        <p>
                                            <?php
                                            if (!empty($product['return_policy'])) {
                                                echo nl2br(htmlspecialchars($product['return_policy']));
                                            } else {
                                                echo "This product follows our standard 7-day exchange/return policy.";
                                            }
                                            ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>        

                </div>
            </div>
        </div>
    </div>
</div>
<!--== Page Content Wrapper End ==-->

<!-- Explore Elleishka Exclusives Section Start -->
<section class="exclusives-section">
  <h2 class="exclusives-title">✨ Explore Elleishka Exclusives ✨</h2>
  <div class="exclusives-scroll">
    <div class="exclusives-track">
      <div class="exclusives-item">💼 Signature Handbags Curated for You</div>
      <div class="exclusives-item">🌟 Limited Edition Collections</div>
      <div class="exclusives-item">🎨 Trendsetting Designs, Timeless Craft</div>
      <div class="exclusives-item">👜 Elevate Your Style Quotient</div>
      <div class="exclusives-item">🌿 Ethical & Sustainable Materials</div>
      <div class="exclusives-item">💎 Unique Pieces, Crafted with Love</div>
      <div class="exclusives-item">🛍️ Perfect Blend of Fashion & Function</div>
      <div class="exclusives-item">✨ Stand Out with Signature Styles</div>
      <div class="exclusives-item">🎁 Thoughtfully Designed Gift Options</div>
      <div class="exclusives-item">🌸 Inspired by Art, Curated for You</div>

      <!-- duplicate for infinite effect -->
      <div class="exclusives-item">💼 Signature Handbags Curated for You</div>
      <div class="exclusives-item">🌟 Limited Edition Collections</div>
      <div class="exclusives-item">🎨 Trendsetting Designs, Timeless Craft</div>
      <div class="exclusives-item">👜 Elevate Your Style Quotient</div>
      <div class="exclusives-item">🌿 Ethical & Sustainable Materials</div>
      <div class="exclusives-item">💎 Unique Pieces, Crafted with Love</div>
      <div class="exclusives-item">🛍️ Perfect Blend of Fashion & Function</div>
      <div class="exclusives-item">✨ Stand Out with Signature Styles</div>
      <div class="exclusives-item">🎁 Thoughtfully Designed Gift Options</div>
      <div class="exclusives-item">🌸 Inspired by Art, Curated for You</div>
    </div>
  </div>
</section>
<!-- Explore Elleishka Exclusives Section End -->

<style>
.exclusives-section {
  background: #fff;
  padding: 20px 0;
  overflow: hidden;
}

.exclusives-title {
  text-align: center;
  font-size: 22px;
  font-weight: 700;
  margin-bottom: 15px;
  color: #d96c49;
}

.exclusives-scroll {
  width: 100%;
  overflow: hidden;
}

.exclusives-track {
  display: flex;
  width: max-content;
  animation: exclusives-scroll-left 35s linear infinite;
}

.exclusives-item {
  flex: 0 0 auto;
  margin: 0 25px;
  padding: 12px 20px;
  background: #f9f9f9;
  border-radius: 18px;
  box-shadow: 0 3px 6px rgba(0,0,0,0.1);
  font-size: 15px;
  font-weight: 500;
  white-space: nowrap;
  color: #333;
}

@keyframes exclusives-scroll-left {
  from { transform: translateX(0); }
  to { transform: translateX(-50%); }
}
</style>



<?php include_once('footer.php'); ?>
<script src="assets/js/tracking.js"></script>

<!-- Sync Main + Thumbnail Carousel -->
<script>
jQuery(document).ready(function($){
    var mainCarousel = $("#product-main-carousel");
    var thumbCarousel = $("#product-thumb-carousel");

    mainCarousel.owlCarousel({
        items: 1,
        nav: true,
        dots: false,
        loop: true
    }).on('changed.owl.carousel', function(e) {
        thumbCarousel.trigger('to.owl.carousel', [e.item.index, 300, true]);
    });

    thumbCarousel.owlCarousel({
        items: 4,
        margin: 10,
        nav: false,
        dots: false,
        center: false
    }).on('click', '.owl-item', function() {
        var index = $(this).index();
        mainCarousel.trigger('to.owl.carousel', [index, 300, true]);
    });
});
</script>
