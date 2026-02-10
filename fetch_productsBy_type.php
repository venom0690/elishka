<?php
include_once('config.php');

$type   = isset($_GET['type']) ? mysqli_real_escape_string($coni, $_GET['type']) : '';
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$sort   = isset($_GET['sort']) ? $_GET['sort'] : 'Position';
$limit  = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
$offset = ($page - 1) * $limit;

switch ($sort) {
  case 'Name Ascen': $orderBy = "ORDER BY p.name ASC"; break;
  case 'Name Decen': $orderBy = "ORDER BY p.name DESC"; break;
  case 'Price Ascen': $orderBy = "ORDER BY p.price ASC"; break;
  case 'Price Decen': $orderBy = "ORDER BY p.price DESC"; break;
  default: $orderBy = "ORDER BY p.id DESC";
}

$sql = "
  SELECT DISTINCT p.*,
         (SELECT pi.image_path FROM product_images pi
          WHERE pi.product_id = p.id
          ORDER BY pi.id ASC LIMIT 1) AS image_path
  FROM products p
  INNER JOIN product_classifications pc ON pc.product_id = p.id
  INNER JOIN classifications c ON c.id = pc.classification_id
  WHERE c.type = '" . $type . "'
  " . $orderBy . "
  LIMIT " . $offset . ", " . $limit;

$res = mysqli_query($coni, $sql);

if ($res && mysqli_num_rows($res) > 0) {
  while ($prod = mysqli_fetch_assoc($res)) {
    $img = !empty($prod['image_path']) ? 'backoffice/' . htmlspecialchars($prod['image_path']) : 'assets/img/no-image.png';
?>
<div class="col-lg-4 col-sm-6 product-item">
  <div class="single-product-item text-center">
    <figure class="product-thumb">
      <a href="product-detail.php?id=<?php echo $prod['id']; ?>">
        <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" class="img-fluid" loading="lazy">
      </a>
    </figure>

    <div class="product-details">
      <h2><a href="product-detail.php?id=<?php echo $prod['id']; ?>"><?php echo htmlspecialchars($prod['name']); ?></a></h2>
      <span class="price">₹<?php echo number_format($prod['price'], 2); ?></span>
      <?php if (!empty($prod['strike_price'])) { ?>
        <span class="old-price">₹<?php echo number_format($prod['strike_price'], 2); ?></span>
      <?php } ?>
      <p class="products-desc"><?php echo substr(strip_tags($prod['description']), 0, 100) . '...'; ?></p>
      <a href="cart.php?add=<?php echo $prod['id']; ?>&qty=1" class="btn btn-add-to-cart">+ Add to Cart</a>
    </div>

    <div class="product-meta">
      <button type="button" class="btn-quickview" data-id="<?php echo $prod['id']; ?>" data-toggle="modal" data-target="#quickView">
        <span data-toggle="tooltip" title="Quick View"><i class="fa fa-compress"></i></span>
      </button>
      <a href="wishlist.php?add=<?php echo $prod['id']; ?>" title="Add to Wishlist"><i class="fa fa-heart-o"></i></a>
      <a href="compare.php?add=<?php echo $prod['id']; ?>" title="Compare"><i class="fa fa-tags"></i></a>
    </div>
  </div>
</div>
<?php
  }
} else {
  echo '0';
}
?>
