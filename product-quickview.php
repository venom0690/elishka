<?php
include_once("config.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $sql = "SELECT * FROM products WHERE id = $id";
    $res = mysqli_query($coni, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $prod = mysqli_fetch_assoc($res);

        // Get images
        $img_sql = "SELECT * FROM product_images WHERE product_id = $id ORDER BY id ASC";
        $img_res = mysqli_query($coni, $img_sql);
        $images = [];
        if ($img_res && mysqli_num_rows($img_res) > 0) {
            while($img = mysqli_fetch_assoc($img_res)) {
                $images[] = $img['image_path'];
            }
        }
        ?>
        <div class="row">
            <div class="col-lg-5">
                <div class="product-thumb-carousel owl-carousel">
                    <?php if (!empty($images)) { 
                        foreach ($images as $img) { ?>
                            <div class="single-thumb-item">
                                <img src="backoffice/<?php echo htmlspecialchars($img); ?>" class="img-fluid" alt="">
                            </div>
                    <?php } } else { ?>
                        <img src="assets/img/no-image.png" class="img-fluid" alt="No image">
                    <?php } ?>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="product-details">
                    <h2><?php echo htmlspecialchars($prod['name']); ?></h2>
                    <span class="price">₹<?php echo number_format($prod['price'],2); ?></span>
                    <?php if (!empty($prod['strike_price'])) { ?>
                        <span class="old-price">₹<?php echo number_format($prod['strike_price'],2); ?></span>
                    <?php } ?>
                    <p class="products-desc"><?php echo nl2br(htmlspecialchars($prod['description'])); ?></p>
                    <a href="cart.php?add=<?php echo $prod['id']; ?>&qty=1" class="btn btn-add-to-cart">+ Add to Cart</a>
                </div>
            </div>
        </div>
        <?php
    } else {
        echo "<p>Product not found.</p>";
    }
} else {
    echo "<p>Invalid product.</p>";
}
?>
