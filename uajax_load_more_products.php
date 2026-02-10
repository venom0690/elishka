<?php
error_reporting(0);
ini_set('display_errors', 0);
include_once('config.php');

$offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;
$limit  = isset($_POST['limit']) ? intval($_POST['limit']) : 8;
$thumbDir = __DIR__ . '/backoffice/thumbs/';
$webThumb = 'backoffice/thumbs/';
if (!is_dir($thumbDir)) @mkdir($thumbDir, 0755, true);

function logError($s){ @file_put_contents(__DIR__.'/backoffice/thumbs/errors.log', "[".date('Y-m-d H:i:s')."] $s\n", FILE_APPEND); }

$q = "SELECT p.id, p.name, p.description, p.price, p.strike_price, p.image_path, p.category_id
      FROM products p
      WHERE p.stock_status = 'in-stock'
      ORDER BY p.created_at DESC
      LIMIT $offset, $limit";
$res = mysqli_query($coni, $q);
if (!$res) { logError("SQL: ".mysqli_error($coni)); http_response_code(500); exit; }

while ($p = mysqli_fetch_assoc($res)) {
    // build original path and thumb
    $catId = intval($p['category_id']);
    $image_path = !empty($p['image_path']) ? $p['image_path'] : '';
    $original = $image_path ? __DIR__ . '/backoffice/uploads/products/' . $catId . '/' . basename($image_path) : __DIR__ . '/assets/img/default-product.jpg';

    $display_img = 'assets/img/default-product.jpg';
    if ($image_path) {
        $origWeb = 'backoffice/uploads/products/' . $catId . '/' . basename($image_path);
        $thumbFile = $thumbDir . pathinfo($image_path, PATHINFO_FILENAME) . '.webp';
        if (file_exists($thumbFile)) {
            $display_img = $webThumb . basename($thumbFile);
        } elseif (file_exists($origWeb) || file_exists($original)) {
            // use original web path if exists
            $display_img = file_exists($origWeb) ? $origWeb : $origWeb; // best effort
            // create thumb if possible
            if (extension_loaded('gd') && function_exists('imagewebp') && file_exists($original)) {
                $img = @imagecreatefromstring(@file_get_contents($original));
                if ($img) {
                    $w = imagesx($img); $h = imagesy($img);
                    $nw = 360; $nh = 360;
                    $tmp = imagecreatetruecolor($nw, $nh);
                    @imagecopyresampled($tmp, $img, 0,0,0,0,$nw,$nh,$w,$h);
                    @imagewebp($tmp, $thumbFile, 80);
                    @imagedestroy($tmp);
                    @imagedestroy($img);
                    $display_img = $webThumb . basename($thumbFile);
                }
            }
        }
    }
    ?>
    <div class="col-sm-6 col-lg-3 product-item">
      <div class="single-product-item">
        <figure class="product-thumb">
          <a href="product-detail.php?id=<?php echo $p['id']; ?>">
            <img loading="lazy" src="<?php echo htmlspecialchars($display_img); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" class="img-fluid" width="360" height="360">
          </a>
        </figure>
        <div class="product-details">
          <h2><a href="product-detail.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></a></h2>
          <p class="short-desc" style="text-align:center;"><?php $words=explode(' ', $p['description']); $short=implode(' ', array_slice($words,0,10)); echo htmlspecialchars($short); if(count($words)>10) echo '...'; ?></p>
          <div class="price-container">
            <span class="price">₹<?php echo number_format($p['price'],2); ?></span>
            <?php if (!empty($p['strike_price']) && $p['strike_price'] > $p['price']): ?><span class="strike-price"><s>₹<?php echo number_format($p['strike_price'],2); ?></s></span><?php endif; ?>
          </div>
          <div class="product-actions">
            <a href="cart.php?add=<?php echo $p['id']; ?>&qty=1" class="btn btn-sm btn-success"><i class="fa fa-shopping-cart"></i> Add to Cart</a>
            <a href="wishlist.php?add=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger"><i class="fa fa-heart"></i> Wishlist</a>
            <a href="product-detail.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i> View Details</a>
          </div>
        </div>
      </div>
    </div>
    <?php
}
?>
