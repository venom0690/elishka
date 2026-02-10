<?php
$page = 'home';
include_once('head_nav.php');
include_once('config.php');

// Fetch in-stock products
$query = "SELECT * FROM products WHERE stock_status = 'in-stock' ORDER BY created_at DESC";
$result = mysqli_query($coni, $query);
?>

<!--== Search Box Area Start ==-->
<div class="body-popup-modal-area">
    <span class="modal-close"><img src="assets/img/cancel.png" alt="Close" class="img-fluid"/></span>
    <div class="modal-container d-flex">
        <div class="search-box-area">
            <div class="search-box-form">
                <form action="search.php" method="get">
                    <input type="search" name="q" placeholder="type keyword and hit enter"/>
                    <button class="btn" type="submit">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<!--== Search Box Area End ==-->

<?php
// === Banner Slider ===
$banner_query = "SELECT * FROM banners WHERE show_on_home=1 AND status='active' ORDER BY id DESC LIMIT 1";
$banner = mysqli_fetch_assoc(mysqli_query($coni, $banner_query));

if ($banner) {
    $slides_query = "SELECT * FROM banner_slides WHERE banner_id=" . intval($banner['id']) . " ORDER BY slide_no ASC";
    $slides = mysqli_query($coni, $slides_query);
?>
<section id="banner-area" class="banner__3">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div id="banner-carousel" class="owl-carousel">
                    <?php while ($slide = mysqli_fetch_assoc($slides)) { ?>
                        <div class="single-carousel-wrap home_4_slide_<?php echo intval($slide['slide_no']); ?>">
                            <div class="banner-caption">
                                <?php if (!empty($slide['subtitle'])) { ?>
                                    <h4><?php echo htmlspecialchars($slide['subtitle']); ?></h4>
                                <?php } ?>
                                <?php if (!empty($slide['title'])) { ?>
                                    <h2><?php echo htmlspecialchars($slide['title']); ?></h2>
                                <?php } ?>
                                <?php if (!empty($slide['description'])) { ?>
                                    <p><?php echo htmlspecialchars($slide['description']); ?></p>
                                <?php } ?>
                                <?php if (!empty($slide['cta_text'])) { ?>
                                    <a href="shop.php" class="btn-long-arrow">
                                        <?php echo htmlspecialchars($slide['cta_text']); ?>
                                    </a>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php } ?>


<!--== Exclusive Categories Area Start ==-->
<div id="exclusive-categories-wrapper" class="p-9">
    <div class="ruby-container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                    <h2>Explore Elleishka by Categories</h2>
                    <p>Each category unveils a unique story • Curated designs that define your style • Discover fashion reimagined.</p>
                </div>
            </div>
        </div>

        <div class="products-wrapper products-gird">
            <div class="row custom-padding">
                <?php
                $cat_query = "SELECT * FROM categories ORDER BY name ASC";
                $cat_result = mysqli_query($coni, $cat_query);

                while ($category = mysqli_fetch_assoc($cat_result)) {
                    $cat_id = $category['id'];
                    $cat_name = $category['name'];
                    $cat_desc = !empty($category['description']) ? $category['description'] : "An Elleishka exclusive – timeless pieces to elevate your journey.";
                    $cat_image = !empty($category['image_path']) ? "backoffice/" . $category['image_path'] : "assets/img/default-category.jpg";
                ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="single-product-item">
                        <figure class="product-thumb">
                            <a href="category-products.php?cat_id=<?php echo $cat_id; ?>">
                                <img src="<?php echo htmlspecialchars($cat_image); ?>" alt="<?php echo htmlspecialchars($cat_name); ?>" class="img-fluid"/>
                            </a>
                        </figure>
                        <div class="product-details text-center">
                            <h2><a href="category-products.php?cat_id=<?php echo $cat_id; ?>"><?php echo htmlspecialchars($cat_name); ?></a></h2>
                            <p class="short-desc">
                                <?php
                                $words = explode(' ', $cat_desc);
                                $short = implode(' ', array_slice($words, 0, 10));
                                echo htmlspecialchars($short);
                                if (count($words) > 10) echo '...';
                                ?>
                            </p>
                            <a href="category-products.php?cat_id=<?php echo $cat_id; ?>" class="btn btn-primary">Explore Now</a>
                        </div>
                        <span class="product-bedge"><?php echo htmlspecialchars($cat_name); ?></span>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<!--== Exclusive Categories Area End ==-->

<!--== Exclusive Classifications Area Start ==-->
<div id="exclusive-classifications-wrapper" class="p-9">
    <div class="ruby-container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                    <h2>Elleishka – By Type • By Occasion • By Style</h2>
                    <p>Explore thoughtfully designed pieces • Timeless fashion for every moment • Created to complement your lifestyle.</p>
                </div>
            </div>
        </div>

        <div class="products-wrapper products-gird">
            <div class="row custom-padding">
                <?php
                $class_query = "
                    SELECT DISTINCT c.id, c.type, c.value
                    FROM classifications c
                    INNER JOIN product_classifications pc ON pc.classification_id = c.id
                    ORDER BY c.value ASC";
                $class_result = mysqli_query($coni, $class_query);

                while ($class = mysqli_fetch_assoc($class_result)) {
                    $class_id = $class['id'];
                    $class_type = $class['type'];
                    $class_value = $class['value'];

                    // Fetch any product with this classification to show its primary image
                    $img_query = "
                        SELECT p.image_path
                        FROM products p
                        INNER JOIN product_classifications pc ON pc.product_id = p.id
                        WHERE pc.classification_id = " . intval($class_id) . " AND p.image_path IS NOT NULL
                        LIMIT 1";
                    $img_result = mysqli_query($coni, $img_query);
                    $img_row = mysqli_fetch_assoc($img_result);

                    $class_image = !empty($img_row['image_path']) ? "backoffice/" . $img_row['image_path'] : "assets/img/default-category.jpg";
                    $class_desc = "An Elleishka exclusive – explore our curated collection of " . htmlspecialchars($class_value) . " designed to elevate your style.";
                ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="single-product-item">
                        <figure class="product-thumb">
                            <a href="classification-products.php?id=<?php echo $class_id; ?>">
                                <img src="<?php echo htmlspecialchars($class_image); ?>" alt="<?php echo htmlspecialchars($class_value); ?>" class="img-fluid"/>
                            </a>
                        </figure>
                        <div class="product-details text-center">
                            <h2><a href="classification-products.php?id=<?php echo $class_id; ?>"><?php echo htmlspecialchars($class_value); ?></a></h2>
                            <p class="short-desc">
                                <?php
                                $words = explode(' ', $class_desc);
                                $short = implode(' ', array_slice($words, 0, 10));
                                echo htmlspecialchars($short);
                                if (count($words) > 10) echo '...';
                                ?>
                            </p>
                            <a href="classification-products.php?id=<?php echo $class_id; ?>" class="btn btn-primary">Explore Now</a>
                        </div>
                        <span class="product-bedge"><?php echo htmlspecialchars($class_type); ?></span>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<!--== Exclusive Classifications Area End ==-->







<!--== Featured Products Area Start ==-->
<div id="featured-products-wrapper" class="p-9">
    <div class="ruby-container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                    <h2>Elleishka Signature Collections</h2>
                    <p>Curated Luxury • Modern Silhouettes • Timeless Appeal • Unique Styles • Iconic Charm • Pure Sophistication • Designed to Impress • Crafted to Last</p>
                </div>
            </div>
        </div>

        <?php
        // ✅ Correct Query: use products.image_path, not product_images
        $query = "
            SELECT 
                p.id, 
                p.name, 
                p.description, 
                p.price, 
                p.strike_price, 
                IFNULL(p.image_path, 'assets/img/default-product.jpg') AS image_path,
                c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.stock_status = 'in-stock'
            ORDER BY p.created_at DESC
        ";
        $result = mysqli_query($coni, $query);
        ?>

        <div class="products-wrapper products-gird">
            <div class="row custom-padding">
                <?php while ($product = mysqli_fetch_assoc($result)) { ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="single-product-item">
                        <figure class="product-thumb">
                            <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                                <img src="backoffice/<?php echo htmlspecialchars($product['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="img-fluid"/>
                            </a>
                        </figure>

                        <div class="product-details">
                            <h2>
                                <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </a>
                            </h2>
                            <p class="short-desc" style="padding:0 10px; margin:5px 0; text-align:center;">
                                <?php
                                $words = explode(' ', $product['description']);
                                $short = implode(' ', array_slice($words, 0, 10));
                                echo htmlspecialchars($short);
                                if (count($words) > 10) echo '...';
                                ?>
                            </p>

                            <div class="rating">
                                <i class="fa fa-star"></i><i class="fa fa-star"></i>
                                <i class="fa fa-star"></i><i class="fa fa-star"></i>
                                <i class="fa fa-star-half"></i>
                            </div>

                            <div class="price-container">
                                <span class="price">₹<?php echo number_format($product['price'], 2); ?></span>
                                <?php if (!empty($product['strike_price']) && $product['strike_price'] > $product['price']) { ?>
                                    <span class="strike-price">
                                        <s>₹<?php echo number_format($product['strike_price'], 2); ?></s>
                                    </span>
                                <?php } ?>
                            </div>

                            <div class="product-actions">
                                <a href="cart.php?add=<?php echo $product['id']; ?>&qty=1" class="btn btn-sm btn-success">
                                    <i class="fa fa-shopping-cart"></i> Add to Cart
                                </a>
                                <a href="wishlist.php?add=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-danger">
                                    <i class="fa fa-heart"></i> Wishlist
                                </a>
                                <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary">
                                    View Details
                                </a>
                            </div>
                        </div>

                        <span class="product-bedge"><?php echo htmlspecialchars($product['category_name']); ?></span>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<!--== Featured Products Area End ==-->




<?php include_once('footer.php'); ?>
<script src="assets/js/tracking.js"></script>
