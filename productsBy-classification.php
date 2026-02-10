<?php
// ========================================
// File: productsBy-classification.php
// Description: Displays products belonging to a given classification
// ========================================

$page = 'classification';
include_once('head_nav.php');
include_once('config.php');

// --- Get classification id ---
$class_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// --- Fetch classification info ---
$classification = null;
if ($class_id > 0) {
    $class_sql = "SELECT * FROM classifications WHERE id = $class_id";
    $class_res = mysqli_query($coni, $class_sql);
    if ($class_res && mysqli_num_rows($class_res) > 0) {
        $classification = mysqli_fetch_assoc($class_res);
    }
}

// --- Sorting setup ---
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'Position';
switch ($sort) {
    case 'Name Ascen': $orderBy = "ORDER BY p.name ASC"; break;
    case 'Name Decen': $orderBy = "ORDER BY p.name DESC"; break;
    case 'Price Ascen': $orderBy = "ORDER BY p.price ASC"; break;
    case 'Price Decen': $orderBy = "ORDER BY p.price DESC"; break;
    default: $orderBy = "ORDER BY p.id DESC";
}

// --- Pagination setup ---
$limit = 12;
$page_no = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page_no < 1) $page_no = 1;
$offset = ($page_no - 1) * $limit;

// --- Count total products ---
$total_products = 0;
if ($class_id > 0) {
    $count_sql = "
        SELECT COUNT(DISTINCT p.id) AS total
        FROM products p
        INNER JOIN product_classifications pc ON p.id = pc.product_id
        WHERE pc.classification_id = $class_id
    ";
    $count_res = mysqli_query($coni, $count_sql);
    if ($count_res && mysqli_num_rows($count_res) > 0) {
        $count_row = mysqli_fetch_assoc($count_res);
        $total_products = (int)$count_row['total'];
    }
}
$total_pages = ($total_products > 0) ? ceil($total_products / $limit) : 1;

// --- Fetch products ---
$products = [];
if ($class_id > 0) {
    $prod_sql = "
        SELECT DISTINCT p.*, 
               (SELECT pi.image_path 
                FROM product_images pi 
                WHERE pi.product_id = p.id 
                ORDER BY pi.id ASC 
                LIMIT 1) AS image_path,
               c.name AS category_name,
               s.name AS subcategory_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN subcategories s ON p.subcategory_id = s.id
        INNER JOIN product_classifications pc ON p.id = pc.product_id
        WHERE pc.classification_id = $class_id
        $orderBy 
        LIMIT $offset, $limit
    ";
    $prod_res = mysqli_query($coni, $prod_sql);
    if ($prod_res && mysqli_num_rows($prod_res) > 0) {
        while ($row = mysqli_fetch_assoc($prod_res)) {
            $products[] = $row;
        }
    }
}

// --- Range display ---
$from_item = ($total_products > 0) ? ($offset + 1) : 0;
$to_item = min($offset + $limit, $total_products);
?>

<!--== Page Title Area Start ==-->
<div id="page-title-area">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="page-title-content">
                    <h1>
                        <?php echo $classification ? htmlspecialchars($classification['type']) . " Products" : "Classification Products"; ?>
                    </h1>
                    <ul class="breadcrumb">
                        <li><a href="#">Elleishka – By Type • By Occasion • By Style</a></li>
                        <li><a href="#" class="active">
                            <?php echo $classification ? htmlspecialchars($classification['value']) : ""; ?>
                        </a></li>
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
                <div class="shop-page-content-wrap">

                    <!-- Sorting + View Options -->
                    <div class="products-settings-option d-block d-md-flex mb-3">
                        <div class="product-cong-left d-flex align-items-center">
                            <ul class="product-view d-flex align-items-center">
                                <li class="current column-gird"><i class="fa fa-bars fa-rotate-90"></i></li>
                                <li class="box-gird"><i class="fa fa-th"></i></li>
                                <li class="list"><i class="fa fa-list-ul"></i></li>
                            </ul>
                            <span class="show-items">
                                Items <?php echo $from_item; ?> - <?php echo $to_item; ?> of <?php echo $total_products; ?>
                            </span>
                        </div>

                        <div class="product-sort_by d-flex align-items-center mt-3 mt-md-0">
                            <form method="get" action="">
                                <input type="hidden" name="id" value="<?php echo $class_id; ?>">
                                <label for="sort">Sort By:</label>
                                <select name="sort" id="sort" onchange="this.form.submit()">
                                    <option value="Position" <?php if ($sort=='Position') echo 'selected'; ?>>Relevance</option>
                                    <option value="Name Ascen" <?php if ($sort=='Name Ascen') echo 'selected'; ?>>Name, A to Z</option>
                                    <option value="Name Decen" <?php if ($sort=='Name Decen') echo 'selected'; ?>>Name, Z to A</option>
                                    <option value="Price Ascen" <?php if ($sort=='Price Ascen') echo 'selected'; ?>>Price low to high</option>
                                    <option value="Price Decen" <?php if ($sort=='Price Decen') echo 'selected'; ?>>Price high to low</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="shop-page-products-wrap">
                        <div class="products-wrapper grid-view">
                            <div class="row">
                                <?php if (!empty($products)) { ?>
                                    <?php foreach ($products as $prod) { ?>
                                        <div class="col-lg-4 col-sm-6 product-item">
                                            <div class="single-product-item text-center">
                                                <figure class="product-thumb">
                                                    <a href="product-detail.php?id=<?php echo $prod['id']; ?>">
                                                        <?php if (!empty($prod['image_path'])) { ?>
                                                            <img src="backoffice/<?php echo htmlspecialchars($prod['image_path']); ?>" 
                                                                 alt="<?php echo htmlspecialchars($prod['name']); ?>" 
                                                                 class="img-fluid">
                                                        <?php } else { ?>
                                                            <img src="assets/img/no-image.png" alt="No image available" class="img-fluid">
                                                        <?php } ?>
                                                    </a>
                                                </figure>

                                                <div class="product-details">
                                                    <h2>
                                                        <a href="product-detail.php?id=<?php echo $prod['id']; ?>">
                                                            <?php echo htmlspecialchars($prod['name']); ?>
                                                        </a>
                                                    </h2>
                                                    <span class="price">₹<?php echo number_format($prod['price'], 2); ?></span>
                                                    <?php if (!empty($prod['strike_price'])) { ?>
                                                        <span class="old-price">₹<?php echo number_format($prod['strike_price'], 2); ?></span>
                                                    <?php } ?>
                                                    <p class="products-desc">
                                                        <?php echo substr(strip_tags($prod['description']), 0, 100) . "..."; ?>
                                                    </p>
                                                    <a href="cart.php?add=<?php echo $prod['id']; ?>&qty=1" class="btn btn-add-to-cart">+ Add to Cart</a>
                                                </div>

                                                <div class="product-meta">
                                                    <button type="button" class="btn-quickview" 
                                                            data-id="<?php echo $prod['id']; ?>" 
                                                            data-toggle="modal" 
                                                            data-target="#quickView">
                                                        <i class="fa fa-compress"></i>
                                                    </button>
                                                    <a href="wishlist.php?add=<?php echo $prod['id']; ?>"><i class="fa fa-heart-o"></i></a>
                                                    <a href="compare.php?add=<?php echo $prod['id']; ?>"><i class="fa fa-tags"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                <?php } else { ?>
                                    <div class="col-12 text-center"><p>No products found for this classification.</p></div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1) { ?>
                        <div class="pagination-area text-center mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($page_no > 1) { ?>
                                    <li><a href="productsBy-classification.php?id=<?php echo $class_id; ?>&sort=<?php echo urlencode($sort); ?>&page=<?php echo $page_no - 1; ?>">&laquo; Prev</a></li>
                                <?php } ?>
                                <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                                    <li class="<?php echo ($i == $page_no ? 'active' : ''); ?>">
                                        <a href="productsBy-classification.php?id=<?php echo $class_id; ?>&sort=<?php echo urlencode($sort); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php } ?>
                                <?php if ($page_no < $total_pages) { ?>
                                    <li><a href="productsBy-classification.php?id=<?php echo $class_id; ?>&sort=<?php echo urlencode($sort); ?>&page=<?php echo $page_no + 1; ?>">Next &raquo;</a></li>
                                <?php } ?>
                            </ul>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>
<!--== Page Content Wrapper End ==-->

<?php include_once('footer.php'); ?>

<script src="https://code.jq
