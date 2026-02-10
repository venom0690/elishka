<?php
// ===============================
// index.php - Full Debug Version
// ===============================
error_reporting(E_ALL);
ini_set('display_errors', 1);
@ob_start();
$page = 'home';

include_once('head_nav.php');
include_once(__DIR__ . '/config.php');

// ====== Error Logging Setup ======
if (function_exists('ini_set')) {
    ini_set('log_errors', 1);
    $logFile = '/tmp/errors_frontend_' . date('Ymd') . '.log';
    if (!is_writable(dirname($logFile))) {
        $logFile = __DIR__ . '/backoffice/errors_frontend.log';
    }
    ini_set('error_log', $logFile);
}
// Test line to confirm logging works — will show in log file
trigger_error("Debug test: frontend error logging active", E_USER_WARNING);

// ====== Thumbnail & Directories ======
$thumbDir = __DIR__ . '/backoffice/thumbs/';
$webThumbPath = 'backoffice/thumbs/';
if (!is_dir($thumbDir)) @mkdir($thumbDir, 0755, true);

function logError($msg) {
    @file_put_contents(__DIR__ . '/backoffice/thumbs/errors.log', "[" . date('Y-m-d H:i:s') . "] $msg\n", FILE_APPEND);
}

// ====== Pagination Settings ======
$limit = 8;
?>

<!-- == Search Box Area == -->
<div class="body-popup-modal-area">
    <span class="modal-close"><img src="assets/img/cancel.png" alt="Close" class="img-fluid"/></span>
    <div class="modal-container d-flex">
        <div class="search-box-area">
            <div class="search-box-form">
                <form action="search.php" method="get">
                    <input type="search" name="q" placeholder="type keyword and hit enter"/>
                    <button class="btn" type="submit"><i class="fa fa-search"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// == Banner ==
$banner_query = "SELECT * FROM banners WHERE show_on_home=1 AND status='active' ORDER BY id DESC LIMIT 1";
$banner = mysqli_fetch_assoc(mysqli_query($coni, $banner_query));
if ($banner):
    $slides = mysqli_query($coni, "SELECT * FROM banner_slides WHERE banner_id=" . intval($banner['id']) . " ORDER BY slide_no ASC");
?>
<section id="banner-area" class="banner__3">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <div id="banner-carousel" class="owl-carousel">
          <?php while ($slide = mysqli_fetch_assoc($slides)): ?>
          <div class="single-carousel-wrap home_4_slide_<?php echo intval($slide['slide_no']); ?>">
            <div class="banner-caption">
              <?php if (!empty($slide['subtitle'])): ?><h4><?php echo htmlspecialchars($slide['subtitle']); ?></h4><?php endif;?>
              <?php if (!empty($slide['title'])): ?><h2><?php echo htmlspecialchars($slide['title']); ?></h2><?php endif;?>
              <?php if (!empty($slide['description'])): ?><p><?php echo htmlspecialchars($slide['description']); ?></p><?php endif;?>
              <?php if (!empty($slide['cta_text'])): ?>
                <a href="shop.php" class="btn-long-arrow"><?php echo htmlspecialchars($slide['cta_text']); ?></a>
              <?php endif;?>
            </div>
          </div>
          <?php endwhile;?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>


<!-- == Section B: Categories == -->
<div id="exclusive-categories-wrapper" class="p-9">
  <div class="ruby-container">
    <div class="row">
      <div class="col-lg-12 text-center">
        <div class="section-title">
          <h2>Explore Elleishka by Categories</h2>
          <p>Each category unveils a unique story • Curated designs that define your style.</p>
        </div>
      </div>
    </div>
    <div class="products-wrapper products-gird" id="categories-section" data-offset="0" data-limit="<?php echo $limit; ?>">
      <div class="row custom-padding" id="categories-list"></div>
      <div class="row"><div class="col-12 text-center"><div class="loader small" id="categories-loader" style="display:none">Loading...</div></div></div>
    </div>
  </div>
</div>


<!-- == Section C: Classifications == -->
<div id="exclusive-classifications-wrapper" class="p-9">
  <div class="ruby-container">
    <div class="row"><div class="col-lg-12 text-center">
      <div class="section-title">
        <h2>Elleishka – By Type • By Occasion • By Style</h2>
        <p>Explore thoughtfully designed pieces • Timeless fashion for every moment.</p>
      </div>
    </div></div>

    <div class="products-wrapper products-gird" id="classes-section" data-offset="0" data-limit="<?php echo $limit; ?>">
      <div class="row custom-padding" id="classes-list"></div>
      <div class="row"><div class="col-12 text-center"><div class="loader small" id="classes-loader" style="display:none">Loading...</div></div></div>
    </div>
  </div>
</div>


<!-- == Section A: Featured Products (Show on Home) == -->
<div id="featured-products-wrapper" class="p-9">
  <div class="ruby-container">
    <div class="row">
      <div class="col-lg-12 text-center">
        <div class="section-title">
          <h2>Elleishka Signature Collections</h2>
          <p>Curated Luxury • Modern Silhouettes • Timeless Appeal • Iconic Charm</p>
        </div>
      </div>
    </div>

    <div class="products-wrapper products-gird">
      <div class="row custom-padding">
        <?php
        $q = "SELECT id, name, description, price, strike_price, image_path, category_id
              FROM products
              WHERE show_on_home = 1 AND stock_status='in-stock'
              ORDER BY created_at DESC LIMIT 12";
        $res = mysqli_query($coni, $q);

        if ($res && mysqli_num_rows($res) > 0) {
          while ($p = mysqli_fetch_assoc($res)) {
              $catId = intval($p['category_id']);
              $imgName = basename($p['image_path']);
              $imgAbs = __DIR__ . '/backoffice/uploads/products/' . $catId . '/' . $imgName;
              $thumbAbs = __DIR__ . '/backoffice/thumbs/home_' . pathinfo($imgName, PATHINFO_FILENAME) . '.webp';

              $imgWeb = 'backoffice/uploads/products/' . $catId . '/' . $imgName;
              $thumbWeb = 'backoffice/thumbs/home_' . pathinfo($imgName, PATHINFO_FILENAME) . '.webp';
              $defaultImg = 'assets/img/default-product.jpg';
              $displayImg = $defaultImg;

              // Debug comment in HTML source
              echo "<!-- Debug: Checking $imgAbs -->\n";

              if (!empty($imgName) && file_exists($imgAbs)) {
                  if (!file_exists($thumbAbs) && extension_loaded('gd')) {
                      $src = @imagecreatefromstring(@file_get_contents($imgAbs));
                      if ($src) {
                          $w = imagesx($src); $h = imagesy($src);
                          $nw = 360; $nh = 360;
                          $tmp = imagecreatetruecolor($nw, $nh);
                          imagecopyresampled($tmp, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
                          if (!is_dir(dirname($thumbAbs))) @mkdir(dirname($thumbAbs), 0755, true);
                          @imagewebp($tmp, $thumbAbs, 80);
                          imagedestroy($tmp);
                          imagedestroy($src);
                      }
                  }
                  $displayImg = file_exists($thumbAbs) ? $thumbWeb : $imgWeb;
              } else {
                  logError("Missing image for Product ID {$p['id']}: $imgAbs");
              }
        ?>
              <div class="col-sm-6 col-lg-3 product-item">
                <div class="single-product-item">
                  <figure class="product-thumb">
                    <a href="product-detail.php?id=<?php echo $p['id']; ?>">
                      <img loading="lazy"
                           src="<?php echo htmlspecialchars($displayImg); ?>"
                           alt="<?php echo htmlspecialchars($p['name']); ?>"
                           class="img-fluid"
                           width="360" height="360">
                    </a>
                  </figure>
                  <div class="product-details text-center">
                    <h2>
                      <a href="product-detail.php?id=<?php echo $p['id']; ?>">
                        <?php echo htmlspecialchars($p['name']); ?>
                      </a>
                    </h2>
                    <p class="short-desc">
                      <?php
                      $desc = strip_tags($p['description']);
                      $words = explode(' ', $desc);
                      $short = implode(' ', array_slice($words, 0, 10));
                      echo htmlspecialchars($short);
                      if (count($words) > 10) echo '...';
                      ?>
                    </p>
                    <div class="price-container">
                      <span class="price">₹<?php echo number_format($p['price'], 2); ?></span>
                      <?php if (!empty($p['strike_price']) && $p['strike_price'] > $p['price']) { ?>
                        <span class="strike-price"><s>₹<?php echo number_format($p['strike_price'], 2); ?></s></span>
                      <?php } ?>
                    </div>
                    <a href="product-detail.php?id=<?php echo $p['id']; ?>" class="btn btn-primary mt-2">
                      View Product
                    </a>
                  </div>
                </div>
              </div>
        <?php
          }
        } else {
          echo '<div class="col-12 text-center text-muted py-5">
                  No featured products selected for homepage display.
                </div>';
        }
        ?>
      </div>
    </div>
  </div>
</div>

<?php include_once('footer.php'); ?>

<style>
.lazy-card { opacity: 0; transform: translateY(8px); transition: opacity .35s ease, transform .35s ease; }
.lazy-card.show { opacity: 1; transform: translateY(0); }
.loader.small { padding: 10px 0; color: #666; }
</style>
