<?php
error_reporting(0);
ini_set('display_errors', 0);
include_once('config.php');

$offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;
$limit  = isset($_POST['limit']) ? intval($_POST['limit']) : 8;

$thumbDir = __DIR__ . '/backoffice/thumbs/';
$webThumb = 'backoffice/thumbs/';

if (!is_dir($thumbDir)) @mkdir($thumbDir, 0755, true);

$q = "SELECT id, name, description, image_path 
      FROM categories 
      ORDER BY name ASC 
      LIMIT $offset, $limit";

$res = mysqli_query($coni, $q);
if (!$res) { http_response_code(500); exit; }

while ($cat = mysqli_fetch_assoc($res)) {

    $catId = intval($cat['id']);
    $orig = !empty($cat['image_path']) 
        ? __DIR__ . '/backoffice/uploads/categories/' . basename($cat['image_path']) 
        : __DIR__ . '/assets/img/default-category.jpg';

    $display_img = 'assets/img/default-category.jpg';

    if (!empty($cat['image_path'])) {

        $weborig   = 'backoffice/uploads/categories/' . basename($cat['image_path']);
        $thumbFile = $thumbDir . 'cat_' . $catId . '.webp';

        if (file_exists($thumbFile)) {

            $display_img = $webThumb . basename($thumbFile);

        } elseif (file_exists($orig)) {

            $display_img = $weborig;

            if (extension_loaded('gd') && function_exists('imagewebp')) {
                $img = @imagecreatefromstring(@file_get_contents($orig));
                if ($img) {
                    $w = imagesx($img);
                    $h = imagesy($img);
                    $nw = 360;
                    $nh = 360;
                    $tmp = imagecreatetruecolor($nw, $nh);

                    @imagecopyresampled($tmp, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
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
          <a href="category-products.php?cat_id=<?php echo $catId; ?>">

            <!-- ⭐ Uniform image wrapper applied -->
            <div class="equal-thumb">
                <img loading="lazy"
                     src="<?php echo htmlspecialchars($display_img); ?>"
                     alt="<?php echo htmlspecialchars($cat['name']); ?>"
                     class="img-fluid">
            </div>

          </a>
        </figure>

        <div class="product-details text-center">
          <h2>
            <a href="category-products.php?cat_id=<?php echo $catId; ?>">
              <?php echo htmlspecialchars($cat['name']); ?>
            </a>
          </h2>

          <p class="short-desc">
            <?php 
              $words = explode(' ', $cat['description']);
              $short = implode(' ', array_slice($words, 0, 10));
              echo htmlspecialchars($short);
              if (count($words) > 10) echo '...';
            ?>
          </p>

          <a href="category-products.php?cat_id=<?php echo $catId; ?>" class="btn btn-primary">
            Explore Now
          </a>
        </div>

        <span class="product-bedge"><?php echo htmlspecialchars($cat['name']); ?></span>

      </div>
    </div>

<?php
}
?>
