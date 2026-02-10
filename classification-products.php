<?php
$page = 'home';
include_once('head_nav.php');
include_once('config.php');
// --- Fetch products with their first image and classification ---
$sql = "
    SELECT 
        p.id, p.name, p.description, p.price, p.strike_price, 
        p.stock_status, p.usp, p.specifications,
        c.value AS classification,
        (SELECT image_path 
         FROM product_images 
         WHERE product_id = p.id 
         ORDER BY id ASC LIMIT 1) AS main_image
    FROM products p
    LEFT JOIN product_classifications pc ON p.id = pc.product_id
    LEFT JOIN classifications c ON pc.classification_id = c.id
    ORDER BY p.created_at DESC
";
$result = $coni->query($sql);
?>



<!--== Search Box Area Start ==-->
<div class="body-popup-modal-area">
    <span class="modal-close"><img src="assets/img/cancel.png" alt="Close" class="img-fluid"/></span>
    <div class="modal-container d-flex">
        <div class="search-box-area">
            <div class="search-box-form">
                <form action="#" method="post">
                    <input type="search" placeholder="type keyword and hit enter"/>
                    <button class="btn" type="button"><i class="fa fa-search"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>
<!--== Search Box Area End ==-->

<!--== Page Title Area Start ==-->
<div id="page-title-area">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="page-title-content">
                    <h1>Category |  Subcategory | Classification</h1>
                    <ul class="breadcrumb">
                        <li><a href="index.php">Products</a></li>
                        <li><a href="index.html" class="active">tag line for the classification</a></li>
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
		
		
		<!-- Sidebar Area Start -->
<div class="col-lg-3 mt-5 mt-lg-0">
    <div id="sidebar-area-wrap">

        <!-- Shop By Sidebar Start -->
        <div class="single-sidebar-wrap">
            <h2 class="sidebar-title">Shop By</h2>
            <div class="sidebar-body">
                <div class="shopping-option">

                    <!-- Bag Type Filter -->
                    <div class="shopping-option-item">
                        <h4>Type</h4>
                        <ul class="sidebar-list">
                            <li><a href="#">Tote Bags (12)</a></li>
                            <li><a href="#">Shoulder Bags (8)</a></li>
                            <li><a href="#">Handbags (10)</a></li>
                            <li><a href="#">Clutches (14)</a></li>
                            <li><a href="#">Sling Bags (6)</a></li>
                            <li><a href="#">Evening Bags (5)</a></li>
                        </ul>
                    </div>

                    <!-- Color Filter -->
                    <div class="shopping-option-item">
                        <h4>Color</h4>
                        <ul class="color-option-select d-flex flex-wrap">
                            <li class="color-item black">
                                <div class="color-hvr">
                                    <span class="color-fill"></span>
                                    <span class="color-name">Black</span>
                                </div>
                            </li>
                            <li class="color-item red">
                                <div class="color-hvr">
                                    <span class="color-fill"></span>
                                    <span class="color-name">Red</span>
                                </div>
                            </li>
                            <li class="color-item beige">
                                <div class="color-hvr">
                                    <span class="color-fill"></span>
                                    <span class="color-name">Beige</span>
                                </div>
                            </li>
                            <li class="color-item silver">
                                <div class="color-hvr">
                                    <span class="color-fill"></span>
                                    <span class="color-name">Silver</span>
                                </div>
                            </li>
                            <li class="color-item gold">
                                <div class="color-hvr">
                                    <span class="color-fill"></span>
                                    <span class="color-name">Gold</span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Price Filter -->
                    <div class="shopping-option-item">
                        <h4>Price</h4>
                        <ul class="sidebar-list">
                            <li><a href="#">₹500 – ₹999 (7)</a></li>
                            <li><a href="#">₹1000 – ₹1999 (12)</a></li>
                            <li><a href="#">₹2000 – ₹2999 (9)</a></li>
                            <li><a href="#">₹3000 – ₹4999 (6)</a></li>
                            <li><a href="#">₹5000 & Above (4)</a></li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
        <!-- Shop By Sidebar End -->

        <!-- Wish List Sidebar Start -->
        <div class="single-sidebar-wrap">
            <h2 class="sidebar-title">My Wish List</h2>
            <div class="sidebar-body">
                <div class="small-product-list">

                    <div class="single-product-item">
                        <figure class="product-thumb">
                            <a href="#"><img class="mr-2 img-fluid" src="assets/img/bag-1.jpg" alt="Tote Bag"/></a>
                        </figure>
                        <div class="product-details">
                            <h2><a href="#">Classic Black Tote</a></h2>
                            <span class="price">₹2,499</span>
                            <a href="#" class="btn-add-to-cart">+ Add to Cart</a>
                        </div>
                    </div>

                    <div class="single-product-item">
                        <figure class="product-thumb">
                            <a href="#"><img class="mr-2 img-fluid" src="assets/img/clutch-1.jpg" alt="Evening Clutch"/></a>
                        </figure>
                        <div class="product-details">
                            <h2><a href="#">Gold Embellished Clutch</a></h2>
                            <span class="price">₹3,199</span>
                            <a href="#" class="btn-add-to-cart">+ Add to Cart</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- Wish List Sidebar End -->

        <!-- Most Viewed Products Sidebar Start -->
        <div class="single-sidebar-wrap">
            <h2 class="sidebar-title">Most Viewed</h2>
            <div class="sidebar-body">
                <div class="small-product-list">

                    <div class="single-product-item">
                        <figure class="product-thumb">
                            <a href="#"><img class="mr-2 img-fluid" src="assets/img/clutch-2.jpg" alt="Party Clutch"/></a>
                        </figure>
                        <div class="product-details">
                            <h2><a href="#">Sequin Party Clutch</a></h2>
                            <span class="price">₹1,899</span>
                            <a href="#" class="btn-add-to-cart">Add to Wishlist</a>
                        </div>
                    </div>

                    <div class="single-product-item">
                        <figure class="product-thumb">
                            <a href="#"><img class="mr-2 img-fluid" src="assets/img/bag-2.jpg" alt="Handbag"/></a>
                        </figure>
                        <div class="product-details">
                            <h2><a href="#">Leather Handbag</a></h2>
                            <span class="price">₹4,299</span>
                            <a href="#" class="btn-add-to-cart">Add to Wishlist</a>
                        </div>
                    </div>

                    <div class="single-product-item">
                        <figure class="product-thumb">
                            <a href="#"><img class="mr-2 img-fluid" src="assets/img/sling-1.jpg" alt="Sling Bag"/></a>
                        </figure>
                        <div class="product-details">
                            <h2><a href="#">Pastel Sling Bag</a></h2>
                            <span class="price">₹1,299</span>
                            <a href="#" class="btn-add-to-cart">Add to Wishlist</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- Most Viewed Products Sidebar End -->

    </div>
</div>
<!-- Sidebar Area End -->

			
					
			

        <!-- Shop Page Content Start -->
<div class="col-lg-9 order-first order-lg-last">
    <div class="shop-page-content-wrap">
        <div class="products-settings-option d-block d-md-flex">
            <div class="product-cong-left d-flex align-items-center">
                <ul class="product-view d-flex align-items-center">
                    <li class="current column-gird"><i class="fa fa-bars fa-rotate-90"></i></li>
                    <li class="box-gird"><i class="fa fa-th"></i></li>
                    <li class="list"><i class="fa fa-list-ul"></i></li>
                </ul>
                <span class="show-items">
                    Showing <?php echo $result->num_rows; ?> Products
                </span>
            </div>
        </div>

        <div class="shop-page-products-wrap">
            <div class="products-wrapper">
                <div class="row">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <div class="col-lg-4 col-sm-6">
                            <!-- Single Product Item -->
                            <div class="single-product-item text-center">
                                <figure class="product-thumb">
                                    <a href="single-product.php?id=<?php echo $row['id']; ?>">
                                        <img src="backoffice/<?php echo $row['main_image'] ?: 'assets/img/no-image.png'; ?>" 
                                             alt="<?php echo htmlspecialchars($row['name']); ?>" 
                                             class="img-fluid">
                                    </a>
                                </figure>

                                <div class="product-details">
                                    <h2>
                                        <a href="single-product.php?id=<?php echo $row['id']; ?>">
                                            <?php echo htmlspecialchars($row['name']); ?>
                                        </a>
                                    </h2>

                                    <div class="rating">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star-half"></i>
                                        <i class="fa fa-star-o"></i>
                                    </div>

                                    <span class="price">
                                        ₹<?php echo number_format($row['price'], 2); ?>
                                        <?php if (!empty($row['strike_price'])): ?>
                                            <del>₹<?php echo number_format($row['strike_price'], 2); ?></del>
                                        <?php endif; ?>
                                    </span>

                                    <p class="products-desc">
                                        <?php echo substr(strip_tags($row['description']), 0, 80) . '...'; ?>
                                    </p>

                                    <a href="cart.php?add_id=<?php echo $row['id']; ?>" 
                                       class="btn btn-add-to-cart">+ Add to Cart</a>
                                    <a href="wishlist.php?add_id=<?php echo $row['id']; ?>" 
                                       class="btn btn-add-to-cart btn-whislist">+ Wishlist</a>
                                    <a href="compare.php?add_id=<?php echo $row['id']; ?>" 
                                       class="btn btn-add-to-cart btn-compare">+ Compare</a>
                                </div>

                                <div class="product-meta">
                                    <button type="button" data-toggle="modal" data-target="#quickView<?php echo $row['id']; ?>">
                                        <span data-toggle="tooltip" data-placement="left" title="Quick View">
                                            <i class="fa fa-compress"></i>
                                        </span>
                                    </button>
                                    <a href="wishlist.php?add_id=<?php echo $row['id']; ?>" 
                                       data-toggle="tooltip" data-placement="left" title="Add to Wishlist">
                                       <i class="fa fa-heart-o"></i></a>
                                    <a href="compare.php?add_id=<?php echo $row['id']; ?>" 
                                       data-toggle="tooltip" data-placement="left" title="Compare">
                                       <i class="fa fa-tags"></i></a>
                                </div>

                                <!-- Badge -->
                                <?php if ($row['stock_status'] == 'new'): ?>
                                    <span class="product-bedge">New</span>
                                <?php elseif ($row['stock_status'] == 'sale'): ?>
                                    <span class="product-bedge sale">Sale</span>
                                <?php endif; ?>
                            </div>
                            <!-- Single Product Item -->

                            <!-- Quick View Modal -->
                            <div class="modal fade" id="quickView<?php echo $row['id']; ?>" tabindex="-1">
                              <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                  </div>
                                  <div class="modal-body">
                                    <?php
                                    $img_sql = "SELECT image_path FROM product_images WHERE product_id = ".$row['id']." ORDER BY id ASC";
                                    $img_res = $coni->query($img_sql);
                                    ?>
                                    <div id="carousel<?php echo $row['id']; ?>" class="carousel slide" data-ride="carousel">
                                      <div class="carousel-inner">
                                        <?php 
                                        $active = 'active';
                                        while($img = $img_res->fetch_assoc()): ?>
                                          <div class="carousel-item <?php echo $active; ?>">
                                            <img src="backoffice/<?php echo $img['image_path']; ?>" class="d-block w-100">
                                          </div>
                                        <?php $active = ''; endwhile; ?>
                                      </div>
                                      <a class="carousel-control-prev" href="#carousel<?php echo $row['id']; ?>" role="button" data-slide="prev">
                                        <span class="carousel-control-prev-icon"></span>
                                      </a>
                                      <a class="carousel-control-next" href="#carousel<?php echo $row['id']; ?>" role="button" data-slide="next">
                                        <span class="carousel-control-next-icon"></span>
                                      </a>
                                    </div>

                                    <p class="mt-3"><?php echo nl2br($row['description']); ?></p>
                                  </div>
                                </div>
                              </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No products found.</p>
                <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Shop Page Content End -->
        </div>
		
		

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
		
		
		
		
		
		
    </div>
</div>
<!--== Page Content Wrapper End ==-->

<?php include_once('footer.php'); ?>