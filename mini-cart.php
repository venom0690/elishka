<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo '<p class="text-center">Your cart is empty</p>';
    return;
}

include("config.php");

$ids = array();
foreach ($_SESSION['cart'] as $item) {
    $ids[] = intval($item['id']);
}
$ids_str = implode(",", $ids);

$sql = "SELECT p.id, p.name, p.price, MIN(pi.image_path) AS image_path
        FROM products p
        LEFT JOIN product_images pi ON p.id = pi.product_id
        WHERE p.id IN ($ids_str)
        GROUP BY p.id, p.name, p.price";
$result = mysqli_query($coni, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $qty = $_SESSION['cart'][$row['id']]['qty'];
        ?>
        <div class="single-cart-item d-flex">
            <figure class="product-thumb">
                <a href="product.php?id=<?php echo $row['id']; ?>">
                    <img class="img-fluid"
                         src="<?php echo !empty($row['image_path']) ? 'backoffice/' . htmlspecialchars($row['image_path']) : 'assets/img/no-image.png'; ?>"
                         alt="<?php echo htmlspecialchars($row['name']); ?>">
                </a>
            </figure>
            <div class="product-details">
                <h2>
                    <a href="product.php?id=<?php echo $row['id']; ?>">
                        <?php echo htmlspecialchars($row['name']); ?>
                    </a>
                </h2>
                <div class="cal d-flex align-items-center">
                    <span class="quantity"><?php echo $qty; ?></span>
                    <span class="multiplication">X</span>
                    <span class="price">₹<?php echo number_format($row['price'], 2); ?></span>
                </div>
            </div>
            <a href="cart-action.php?action=remove&id=<?php echo $row['id']; ?>" class="remove-icon">
                <i class="fa fa-trash-o"></i>
            </a>
        </div>
        <?php
    }
}
?>
