<?php
session_start();
include_once('config.php');

// Absolute root path (GoDaddy requires real paths)
$ROOT = __DIR__ . '/';

$offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;
$limit  = 8;

$q = "
  SELECT id, name, description, price, strike_price, image_path
  FROM products
  WHERE stock_status='in-stock'
  ORDER BY created_at DESC
  LIMIT $offset, $limit";
$r = mysqli_query($coni, $q);

while ($p = mysqli_fetch_assoc($r)) {

    // --------------------------------------------------------------------------------
    // SAFE IMAGE & THUMBNAIL INITIALIZATION (GoDaddy compatible)
    // --------------------------------------------------------------------------------

    $imagePath = trim($p['image_path']);

    if (empty($imagePath)) {
        // No product image → use default
        $imgWeb  = 'assets/img/default-product.jpg';
        $imgAbs  = $ROOT . 'assets/img/default-product.jpg';
        $base    = 'default';
    } else {
        $imgWeb  = 'backoffice/' . $imagePath;
        $imgAbs  = $ROOT . 'backoffice/' . $imagePath;

        $base = pathinfo($imagePath, PATHINFO_FILENAME);
        if (empty($base)) $base = 'default';
    }

    // Thumbnail paths (web + absolute)
    $thumbWeb = 'backoffice/thumbs/' . $base . '.webp';
    $thumbAbs = $ROOT . 'backoffice/thumbs/' . $base . '.webp';

    // Fallback JPG thumb if WebP unsupported
    $thumbJPGWeb = 'backoffice/thumbs/' . $base . '.jpg';
    $thumbJPGAbs = $ROOT . 'backoffice/thumbs/' . $base . '.jpg';

    // Create thumbs directory safely
    if (!is_dir($ROOT . 'backoffice/thumbs')) {
        @mkdir($ROOT . 'backoffice/thumbs', 0750, true);
    }

    // --------------------------------------------------------------------------------
    // THUMBNAIL GENERATION (SAFE ON GODADDY)
    // --------------------------------------------------------------------------------
    if (!empty($imagePath) && file_exists($imgAbs)) {

        // Create WebP thumb if not exists and supported
        if (!file_exists($thumbAbs) && !file_exists($thumbJPGAbs)) {

            // Load original image safely
            $fileData = @file_get_contents($imgAbs);
            if ($fileData !== false) {
                $srcImg = @imagecreatefromstring($fileData);

                if ($srcImg) {
                    $w = imagesx($srcImg);
                    $h = imagesy($srcImg);

                    $newW = 360;
                    $newH = 360;

                    $thumb = imagecreatetruecolor($newW, $newH);
                    imagecopyresampled($thumb, $srcImg, 0, 0, 0, 0, $newW, $newH, $w, $h);

                    // Try WebP first
                    if (function_exists('imagewebp')) {
                        @imagewebp($thumb, $thumbAbs, 80);
                    } else {
                        // Fallback JPG for GoDaddy
                        @imagejpeg($thumb, $thumbJPGAbs, 80);
                    }

                    @imagedestroy($thumb);
                    @imagedestroy($srcImg);
                }
            }
        }
    }

    // --------------------------------------------------------------------------------
    // CHOOSE WHICH IMAGE TO DISPLAY
    // --------------------------------------------------------------------------------
    if (file_exists($thumbAbs)) {
        $displayImg = $thumbWeb;
    } elseif (file_exists($thumbJPGAbs)) {
        $displayImg = $thumbJPGWeb;
    } else {
        $displayImg = $imgWeb;
    }

?>
<div class="col-sm-6 col-lg-3 product-item">
  <div class="single-product-item">

    <figure class="product-thumb">
      <a href="product-detail.php?id=<?php echo $p['id']; ?>">

        <div class="equal-thumb">
            <img loading="lazy"
                 src="<?php echo htmlspecialchars($displayImg); ?>"
                 alt="<?php echo htmlspecialchars($p['name']); ?>"
                 class="img-fluid">
        </div>

      </a>
    </figure>

    <div class="product-details">

      <h2>
        <a href="product-detail.php?id=<?php echo $p['id']; ?>">
          <?php echo htmlspecialchars($p['name']); ?>
        </a>
      </h2>

      <p class="short-desc" style="text-align:center;">
        <?php
        $words = explode(' ', $p['description']);
        $short = implode(' ', array_slice($words, 0, 10));
        echo htmlspecialchars($short);
        if (count($words) > 10) echo '...';
        ?>
      </p>

      <div class="price-container">
        <span class="price">₹<?php echo number_format($p['price'], 2); ?></span>

        <?php if (!empty($p['strike_price']) && $p['strike_price'] > $p['price']) { ?>
          <span class="strike-price">
            <s>₹<?php echo number_format($p['strike_price'], 2); ?></s>
          </span>
        <?php } ?>
      </div>

      <div class="product-actions">
        <a href="cart.php?add=<?php echo $p['id']; ?>&qty=1"
           class="btn btn-sm btn-success">
          <i class="fa fa-shopping-cart"></i> Add to Cart
        </a>

        <a href="wishlist.php?add=<?php echo $p['id']; ?>"
           class="btn btn-sm btn-outline-danger">
          <i class="fa fa-heart"></i> Wishlist
        </a>
      </div>

    </div>
  </div>
</div>
<?php } ?>
